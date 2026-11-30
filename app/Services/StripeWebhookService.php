<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\StripeWebhookEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stripe\Event;
use Stripe\Webhook;

class StripeWebhookService
{
    public function __construct(
        private readonly StripeGatewayService $gateway
    ) {}

    public function processSignedPayload(string $payload, string $sigHeader): StripeWebhookEvent
    {
        $secret = $this->gateway->webhookSecret();
        $event = Webhook::constructEvent($payload, $sigHeader, $secret);

        $existing = StripeWebhookEvent::where('stripe_event_id', $event->id)->first();
        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($event, $payload) {
            $object = $event->data->object->toArray();
            $payment = $this->resolvePayment($object);

            // Stripe may deliver several success events at once: enroll only once
            $payment = $payment ? Payment::whereKey($payment->id)->lockForUpdate()->first() : null;

            if ($payment) {
                $this->applyEventToPayment($event, $payment, $object);
            }

            return StripeWebhookEvent::create([
                'stripe_event_id' => $event->id,
                'type' => $event->type,
                'payment_id' => $payment?->id,
                'signature_verified' => true,
                'payload' => json_decode($payload, true) ?? [],
                'processed_at' => now(),
            ]);
        });
    }

    public function dispatchSimulatedEvent(string $type, Payment $payment, array $objectOverrides = []): StripeWebhookEvent
    {
        $object = array_merge([
            'id' => $payment->stripe_payment_intent_id ?: 'pi_sim_'.Str::random(16),
            'object' => $type === 'charge.refunded' ? 'charge' : 'payment_intent',
            'amount' => $payment->amount_cents,
            'currency' => $payment->currency,
            'customer' => $payment->stripe_customer_id,
            'latest_charge' => $payment->stripe_charge_id,
            'metadata' => [
                'payment_uuid' => $payment->uuid,
                'plan' => $payment->plan,
            ],
        ], $objectOverrides);

        $eventPayload = json_encode([
            'id' => 'evt_sim_'.Str::random(20),
            'object' => 'event',
            'api_version' => '2025-01-27.acacia',
            'created' => time(),
            'livemode' => false,
            'type' => $type,
            'data' => [
                'object' => $object,
            ],
        ], JSON_THROW_ON_ERROR);

        $sigHeader = $this->gateway->signWebhookPayload($eventPayload);

        return $this->processSignedPayload($eventPayload, $sigHeader);
    }

    private function resolvePayment(array $object): ?Payment
    {
        $uuid = $object['metadata']['payment_uuid'] ?? null;
        if (is_string($uuid) && $uuid !== '') {
            $byUuid = Payment::where('uuid', $uuid)->first();
            if ($byUuid) {
                return $byUuid;
            }
        }

        $objectId = $object['id'] ?? null;
        if (! is_string($objectId) || $objectId === '') {
            return null;
        }

        $paymentIntentId = is_string($object['payment_intent'] ?? null) ? $object['payment_intent'] : $objectId;

        return Payment::where('stripe_payment_intent_id', $paymentIntentId)
            ->orWhere('stripe_checkout_session_id', $objectId)
            ->latest()
            ->first();
    }

    private function applyEventToPayment(Event $event, Payment $payment, array $object): void
    {
        match ($event->type) {
            'payment_intent.succeeded',
            'checkout.session.completed',
            'checkout.session.async_payment_succeeded' => $this->markPaymentSucceeded($payment, $object),
            'payment_intent.payment_failed',
            'checkout.session.async_payment_failed' => $this->markPaymentFailed($payment, $object),
            'charge.refunded' => $this->markPaymentRefunded($payment, $object),
            default => null,
        };
    }

    private function markPaymentSucceeded(Payment $payment, array $object): void
    {
        // Late or out-of-order events must not reactivate a refund, and delayed
        // payment methods complete the session before the money arrives
        if ($payment->status === 'refunded' || ($object['payment_status'] ?? null) === 'unpaid') {
            return;
        }

        $alreadyPaid = $payment->status === 'succeeded';
        $simulated = $payment->isSimulated();

        if (! $simulated) {
            $this->fillFromStripe($payment, $object);
        }

        $payment->fill([
            'status' => 'succeeded',
            'stripe_charge_id' => $object['latest_charge'] ?? $payment->stripe_charge_id ?? ($simulated ? 'ch_sim_'.Str::random(16) : null),
            'card_brand' => $object['card_brand'] ?? $payment->card_brand ?? ($simulated ? 'visa' : null),
            'card_last4' => $object['card_last4'] ?? $payment->card_last4 ?? ($simulated ? '4242' : null),
            'failure_code' => null,
            'failure_message' => null,
            'paid_at' => $payment->paid_at ?? now(),
        ]);

        if (! empty($object['snapshot']) && is_array($object['snapshot'])) {
            $payment->stripe_response_snapshot = $object['snapshot'];
        }

        if ($payment->course_id && ! $payment->enrollment_id && ! $alreadyPaid) {
            // Activates a previous enrollment request instead of duplicating it
            $enrollment = Enrollment::updateOrCreate([
                'user_id' => $payment->user_id,
                'course_id' => $payment->course_id,
                'student_email' => $payment->customer_email,
                'plan' => $payment->plan,
                'status' => 'pending',
            ], [
                'student_name' => $payment->customer_name,
                'status' => 'active',
            ]);

            $payment->enrollment_id = $enrollment->id;

            Course::where('id', $payment->course_id)->increment('students_count');
        }

        $payment->save();
    }

    /**
     * The intent is created by Stripe during hosted checkout, and guests
     * may only give their name and email on that page.
     */
    private function fillFromStripe(Payment $payment, array $object): void
    {
        if (($object['object'] ?? null) === 'payment_intent') {
            $payment->stripe_payment_intent_id = $object['id'];
        } elseif (is_string($object['payment_intent'] ?? null)) {
            $payment->stripe_payment_intent_id = $object['payment_intent'];
        }

        if (blank($payment->customer_email) && filled($object['customer_details']['email'] ?? null)) {
            $payment->customer_email = $object['customer_details']['email'];
            $payment->customer_name = Str::limit($object['customer_details']['name'] ?? $payment->customer_name, 120, '');
        }
    }

    private function markPaymentFailed(Payment $payment, array $object): void
    {
        if (in_array($payment->status, ['succeeded', 'refunded'], true)) {
            return;
        }

        $lastError = $object['last_payment_error'] ?? [];

        $payment->update([
            'status' => 'failed',
            'card_brand' => $object['card_brand'] ?? $payment->card_brand,
            'card_last4' => $object['card_last4'] ?? $payment->card_last4,
            'failure_code' => $lastError['code'] ?? 'card_declined',
            'failure_message' => $lastError['message'] ?? __('El pago fue rechazado por el emisor.'),
        ]);
    }

    private function markPaymentRefunded(Payment $payment, array $object): void
    {
        // charge.refunded is also sent for partial refunds, which keep access
        if (($object['refunded'] ?? true) === false) {
            return;
        }

        $refundId = $object['refund_id'] ?? $payment->stripe_refund_id ?? ($payment->isSimulated() ? 're_sim_'.Str::random(16) : null);

        $payment->update([
            'status' => 'refunded',
            'stripe_refund_id' => $refundId,
            'refunded_at' => $payment->refunded_at ?? now(),
            'stripe_response_snapshot' => ! empty($object['snapshot']) && is_array($object['snapshot'])
                ? $object['snapshot']
                : $payment->stripe_response_snapshot,
        ]);

        if ($payment->enrollment_id) {
            Enrollment::where('id', $payment->enrollment_id)->update([
                'status' => 'refunded',
            ]);
        }
    }
}
