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
        $secret = (string) config('services.stripe.webhook_secret', 'whsec_tensor_simulator_secret_2026');
        $event = Webhook::constructEvent($payload, $sigHeader, $secret);

        $existing = StripeWebhookEvent::where('stripe_event_id', $event->id)->first();
        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($event, $payload) {
            $object = $event->data->object->toArray();
            $payment = $this->resolvePayment($object);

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
            'id' => $payment->stripe_payment_intent_id ?: 'pi_sim_' . Str::random(16),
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
            'id' => 'evt_sim_' . Str::random(20),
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
            'payment_intent.succeeded', 'checkout.session.completed' => $this->markPaymentSucceeded($payment, $object),
            'payment_intent.payment_failed' => $this->markPaymentFailed($payment, $object),
            'charge.refunded' => $this->markPaymentRefunded($payment, $object),
            default => null,
        };
    }

    private function markPaymentSucceeded(Payment $payment, array $object): void
    {
        $alreadyPaid = $payment->status === 'succeeded';

        $payment->fill([
            'status' => 'succeeded',
            'stripe_charge_id' => $object['latest_charge'] ?? $payment->stripe_charge_id ?? 'ch_sim_' . Str::random(16),
            'card_brand' => $object['card_brand'] ?? $payment->card_brand ?? 'visa',
            'card_last4' => $object['card_last4'] ?? $payment->card_last4 ?? '4242',
            'failure_code' => null,
            'failure_message' => null,
            'paid_at' => $payment->paid_at ?? now(),
        ]);

        if (! empty($object['snapshot']) && is_array($object['snapshot'])) {
            $payment->stripe_response_snapshot = $object['snapshot'];
        }

        if ($payment->course_id && ! $payment->enrollment_id && ! $alreadyPaid) {
            $enrollment = Enrollment::create([
                'user_id' => $payment->user_id,
                'course_id' => $payment->course_id,
                'student_name' => $payment->customer_name,
                'student_email' => $payment->customer_email,
                'plan' => $payment->plan,
                'status' => 'active',
            ]);

            $payment->enrollment_id = $enrollment->id;

            Course::where('id', $payment->course_id)->increment('students_count');
        }

        $payment->save();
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
        $refundId = $object['refund_id'] ?? $payment->stripe_refund_id ?? 're_sim_' . Str::random(16);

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
