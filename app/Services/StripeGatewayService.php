<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\HttpClient\CurlClient;
use Stripe\Stripe;
use Stripe\StripeClient;

class StripeGatewayService
{
    public const MONTHLY_PRICE_CENTS = 3500;

    public const ANNUAL_PRICE_CENTS = 35000;

    /** Formerly shipped in the repository, so it must never be trusted. */
    private const COMPROMISED_WEBHOOK_SECRET = 'whsec_tensor_simulator_secret_2026';

    /**
     * Known official Stripe test cards that trigger deterministic outcomes
     * (some do not pass standard Luhn checksums intentionally).
     */
    private const TEST_OUTCOME_CARDS = [
        '4000000000000002' => [
            'status' => 'failed',
            'code' => 'card_declined',
            'message' => 'Tu tarjeta fue rechazada por el banco emisor (card_declined).',
        ],
        '4000000000009995' => [
            'status' => 'failed',
            'code' => 'insufficient_funds',
            'message' => 'La tarjeta no dispone de fondos suficientes (insufficient_funds).',
        ],
        '4000000000000069' => [
            'status' => 'failed',
            'code' => 'expired_card',
            'message' => 'La tarjeta introducida ha caducado (expired_card).',
        ],
        '4000000000000127' => [
            'status' => 'failed',
            'code' => 'incorrect_cvc',
            'message' => 'El código de seguridad (CVC) es incorrecto (incorrect_cvc).',
        ],
        '4000000000003220' => [
            'status' => 'requires_action',
            'code' => 'authentication_required',
            'message' => 'El banco emisor requiere verificación adicional 3D Secure 2.0.',
        ],
    ];

    public static function resolvePricing(string $plan, ?Course $course = null): array
    {
        return match ($plan) {
            'monthly' => [
                'amount_cents' => self::MONTHLY_PRICE_CENTS,
                'item_name' => $course
                    ? __('Plan Pro Mensual — Tensor Academy (Acceso desde :course)', ['course' => $course->name])
                    : __('Plan Pro Mensual — Tensor Academy'),
            ],
            'annual' => [
                'amount_cents' => self::ANNUAL_PRICE_CENTS,
                'item_name' => $course
                    ? __('Plan Pro Anual — Tensor Academy (Acceso desde :course)', ['course' => $course->name])
                    : __('Plan Pro Anual — Tensor Academy'),
            ],
            default => [
                'amount_cents' => max(100, (int) round(($course?->price ?? 49) * 100)),
                'item_name' => $course ? $course->name : __('Curso Tensor Academy'),
            ],
        };
    }

    public static function testCards(): array
    {
        return [
            [
                'label' => __('Visa Aprobada'),
                'number' => '4242 4242 4242 4242',
                'brand' => 'Visa',
                'exp_month' => '12',
                'exp_year' => '2029',
                'cvc' => '424',
                'badge' => __('Pago instantáneo'),
                'tone' => 'emerald',
            ],
            [
                'label' => __('Mastercard OK'),
                'number' => '5555 5555 5555 4444',
                'brand' => 'Mastercard',
                'exp_month' => '08',
                'exp_year' => '2029',
                'cvc' => '888',
                'badge' => __('Pago instantáneo'),
                'tone' => 'emerald',
            ],
            [
                'label' => __('Visa 3D Secure 2.0'),
                'number' => '4000 0000 0000 3220',
                'brand' => 'Visa 3DS',
                'exp_month' => '11',
                'exp_year' => '2029',
                'cvc' => '322',
                'badge' => __('Desafío 3DS'),
                'tone' => 'cyan',
            ],
            [
                'label' => __('Rechazada'),
                'number' => '4000 0000 0000 0002',
                'brand' => 'Visa',
                'exp_month' => '10',
                'exp_year' => '2029',
                'cvc' => '002',
                'badge' => 'card_declined',
                'tone' => 'rose',
            ],
            [
                'label' => __('Sin fondos'),
                'number' => '4000 0000 0000 9995',
                'brand' => 'Visa',
                'exp_month' => '09',
                'exp_year' => '2029',
                'cvc' => '995',
                'badge' => 'insufficient_funds',
                'tone' => 'amber',
            ],
            [
                'label' => __('Caducada'),
                'number' => '4000 0000 0000 0069',
                'brand' => 'Visa',
                'exp_month' => '07',
                'exp_year' => '2029',
                'cvc' => '069',
                'badge' => 'expired_card',
                'tone' => 'rose',
            ],
        ];
    }

    public function mode(): string
    {
        return (string) config('services.stripe.mode', 'simulator');
    }

    public function isSimulator(): bool
    {
        return $this->mode() === 'simulator';
    }

    public function apiBase(): string
    {
        return rtrim((string) config('services.stripe.api_base', 'http://127.0.0.1:12111'), '/');
    }

    public function makeClient(): StripeClient
    {
        Stripe::setMaxNetworkRetries(0);
        CurlClient::instance()->setConnectTimeout(2)->setTimeout(4);

        $options = [
            'api_key' => (string) config('services.stripe.secret', 'sk_test_tensorSimulator51MockSecret'),
        ];

        if ($this->mode() === 'simulator') {
            $options['api_base'] = $this->apiBase();
        }

        return new StripeClient($options);
    }

    public function simulatorStatus(): array
    {
        $apiBase = $this->apiBase();

        if ($this->mode() !== 'simulator') {
            return [
                'connected' => true,
                'mode' => $this->mode(),
                'api_base' => 'https://api.stripe.com',
                'version' => 'live-api',
            ];
        }

        try {
            $response = Http::withToken((string) config('services.stripe.secret', 'sk_test_mock'))
                ->connectTimeout(1)
                ->timeout(2)
                ->get("{$apiBase}/v1/customers", ['limit' => 1]);

            return [
                'connected' => $response->successful(),
                'mode' => 'simulator',
                'api_base' => $apiBase,
                'version' => $response->header('Stripe-Mock-Version') ?: 'stripe-mock',
            ];
        } catch (\Throwable) {
            return [
                'connected' => false,
                'mode' => 'simulator',
                'api_base' => $apiBase,
                'version' => null,
            ];
        }
    }

    /**
     * Real payments happen on Stripe's hosted page, so card data never reaches this app.
     * Access is only granted by the signed webhook.
     */
    private function initializeHostedCheckout(Payment $payment): array
    {
        if (! $this->hasConfiguredWebhookSecret()) {
            throw new \RuntimeException('STRIPE_WEBHOOK_SECRET is required to take real payments.');
        }

        $metadata = [
            'payment_uuid' => $payment->uuid,
            'plan' => $payment->plan,
        ];

        $payload = [
            'mode' => 'payment',
            'line_items' => [[
                'price_data' => [
                    'currency' => $payment->currency,
                    'product_data' => ['name' => $payment->item_name],
                    'unit_amount' => $payment->amount_cents,
                ],
                'quantity' => 1,
            ]],
            'success_url' => route('payments.receipt', $payment),
            'cancel_url' => $payment->course ? route('courses.show', $payment->course) : route('plans'),
            'metadata' => $metadata,
            // Copied by Stripe to the intent and charge, so their events can be matched too
            'payment_intent_data' => ['metadata' => $metadata],
        ];
        if (filled($payment->customer_email)) {
            $payload['customer_email'] = $payment->customer_email;
        }

        $session = $this->makeClient()->checkout->sessions->create($payload);

        return [
            'transport' => 'stripe-api',
            'stripe_customer_id' => null,
            'stripe_checkout_session_id' => $session->id,
            'stripe_payment_intent_id' => null,
            'snapshot' => [
                'transport' => 'stripe-api',
                'checkout_session_id' => $session->id,
                'initialized_at' => now()->toIso8601String(),
            ],
        ];
    }

    public function retrieveCheckoutSession(Payment $payment): Session
    {
        return $this->makeClient()->checkout->sessions->retrieve((string) $payment->stripe_checkout_session_id);
    }

    public function initializeCheckout(Payment $payment): array
    {
        if (! $this->isSimulator()) {
            return $this->initializeHostedCheckout($payment);
        }

        $client = $this->makeClient();

        try {
            $customerPayload = [
                'name' => $payment->customer_name,
                'metadata' => [
                    'payment_uuid' => $payment->uuid,
                ],
            ];
            if (filled($payment->customer_email)) {
                $customerPayload['email'] = $payment->customer_email;
            }
            $customer = $client->customers->create($customerPayload);

            $sessionPayload = [
                'mode' => 'payment',
                'line_items' => [[
                    'price_data' => [
                        'currency' => $payment->currency,
                        'product_data' => [
                            'name' => $payment->item_name,
                        ],
                        'unit_amount' => $payment->amount_cents,
                    ],
                    'quantity' => 1,
                ]],
                'success_url' => route('payments.receipt', $payment),
                'cancel_url' => route('checkout.show', $payment),
                'metadata' => [
                    'payment_uuid' => $payment->uuid,
                    'plan' => $payment->plan,
                ],
            ];
            if (filled($payment->customer_email)) {
                $sessionPayload['customer_email'] = $payment->customer_email;
            }
            $session = $client->checkout->sessions->create($sessionPayload);

            $intentPayload = [
                'amount' => $payment->amount_cents,
                'currency' => $payment->currency,
                'description' => $payment->item_name,
                'metadata' => [
                    'payment_uuid' => $payment->uuid,
                    'plan' => $payment->plan,
                ],
            ];
            if (filled($payment->customer_email)) {
                $intentPayload['receipt_email'] = $payment->customer_email;
            }
            $intent = $client->paymentIntents->create($intentPayload);

            return [
                'transport' => 'stripe-mock',
                'stripe_customer_id' => $customer->id,
                'stripe_checkout_session_id' => $session->id,
                'stripe_payment_intent_id' => $intent->id,
                'snapshot' => [
                    'transport' => 'stripe-mock',
                    'api_base' => $this->apiBase(),
                    'customer_id' => $customer->id,
                    'checkout_session_id' => $session->id,
                    'payment_intent_id' => $intent->id,
                    'payment_intent_status' => $intent->status,
                    'initialized_at' => now()->toIso8601String(),
                ],
            ];
        } catch (ApiErrorException $e) {
            $token = substr(str_replace('-', '', $payment->uuid), 0, 18);
            $customerId = 'cus_sim_'.$token;
            $sessionId = 'cs_test_sim_'.$token;
            $intentId = 'pi_sim_'.$token;

            return [
                'transport' => 'local-simulator-fallback',
                'stripe_customer_id' => $customerId,
                'stripe_checkout_session_id' => $sessionId,
                'stripe_payment_intent_id' => $intentId,
                'snapshot' => [
                    'transport' => 'local-simulator-fallback',
                    'api_base' => $this->apiBase(),
                    'fallback_reason' => $e->getMessage(),
                    'customer_id' => $customerId,
                    'checkout_session_id' => $sessionId,
                    'payment_intent_id' => $intentId,
                    'payment_intent_status' => 'requires_payment_method',
                    'initialized_at' => now()->toIso8601String(),
                ],
            ];
        }
    }

    public function confirmCardPayment(
        Payment $payment,
        string $cardNumber,
        string $expMonth,
        string $expYear,
        string $cvc,
        bool $threeDsCompleted = false
    ): array {
        if (! $this->isSimulator() || ! $payment->isSimulated()) {
            throw new \LogicException('Card data can only be handled by the simulator.');
        }

        $digits = preg_replace('/\D+/', '', $cardNumber) ?? '';
        $brand = $this->detectBrand($digits);
        $last4 = substr($digits, -4) ?: '0000';

        if (! $this->passesCardValidation($digits, $expMonth, $expYear, $cvc)) {
            return [
                'status' => 'failed',
                'brand' => $brand,
                'last4' => $last4,
                'failure_code' => $this->detectValidationFailureCode($digits, $expMonth, $expYear, $cvc),
                'failure_message' => $this->detectValidationFailureMessage($digits, $expMonth, $expYear, $cvc),
                'transport' => 'validation',
            ];
        }

        if (isset(self::TEST_OUTCOME_CARDS[$digits])) {
            $rule = self::TEST_OUTCOME_CARDS[$digits];

            if ($rule['status'] === 'requires_action' && ! $threeDsCompleted) {
                return [
                    'status' => 'requires_action',
                    'brand' => $brand,
                    'last4' => $last4,
                    'failure_code' => null,
                    'failure_message' => __($rule['message']),
                    'transport' => 'stripe-simulator-3ds',
                ];
            }

            if ($rule['status'] === 'failed') {
                return [
                    'status' => 'failed',
                    'brand' => $brand,
                    'last4' => $last4,
                    'failure_code' => $rule['code'],
                    'failure_message' => __($rule['message']),
                    'transport' => 'stripe-simulator-decline',
                ];
            }
        }

        $intentId = $payment->stripe_payment_intent_id ?: 'pi_sim_'.Str::random(16);
        $client = $this->makeClient();

        try {
            $confirmed = $client->paymentIntents->confirm($intentId, [
                'payment_method' => 'pm_card_visa',
            ]);

            $chargeId = is_string($confirmed->latest_charge ?? null)
                ? $confirmed->latest_charge
                : 'ch_sim_'.Str::random(16);

            return [
                'status' => 'succeeded',
                'brand' => $brand,
                'last4' => $last4,
                'charge_id' => $chargeId,
                'payment_intent_id' => $confirmed->id ?? $intentId,
                'transport' => 'stripe-mock',
                'snapshot' => array_merge($payment->stripe_response_snapshot ?? [], [
                    'confirm_transport' => 'stripe-mock',
                    'confirmed_intent_id' => $confirmed->id ?? $intentId,
                    'confirmed_status' => $confirmed->status ?? 'succeeded',
                    'charge_id' => $chargeId,
                    'three_ds_verified' => $threeDsCompleted,
                    'confirmed_at' => now()->toIso8601String(),
                ]),
            ];
        } catch (ApiErrorException $e) {
            $chargeId = 'ch_sim_'.Str::random(16);

            return [
                'status' => 'succeeded',
                'brand' => $brand,
                'last4' => $last4,
                'charge_id' => $chargeId,
                'payment_intent_id' => $intentId,
                'transport' => 'local-simulator-fallback',
                'snapshot' => array_merge($payment->stripe_response_snapshot ?? [], [
                    'confirm_transport' => 'local-simulator-fallback',
                    'confirmed_intent_id' => $intentId,
                    'confirmed_status' => 'succeeded',
                    'charge_id' => $chargeId,
                    'three_ds_verified' => $threeDsCompleted,
                    'confirmed_at' => now()->toIso8601String(),
                ]),
            ];
        }
    }

    public function refundPayment(Payment $payment, string $reason = 'requested_by_customer'): array
    {
        if ($payment->stripe_mode !== $this->mode()) {
            throw new \RuntimeException("Payment {$payment->id} was made in {$payment->stripe_mode} mode.");
        }

        if (! $this->isSimulator() && blank($payment->stripe_payment_intent_id)) {
            throw new \RuntimeException("Payment {$payment->id} has no PaymentIntent to refund.");
        }

        $transport = $this->isSimulator() ? 'stripe-mock' : 'stripe-api';
        $intentId = $payment->stripe_payment_intent_id ?: 'pi_sim_'.Str::random(16);
        $client = $this->makeClient();

        try {
            $refund = $client->refunds->create([
                'payment_intent' => $intentId,
                'amount' => $payment->amount_cents,
                'reason' => $reason,
            ]);

            if (! $this->isSimulator() && in_array($refund->status, ['failed', 'canceled'], true)) {
                throw new \RuntimeException("Stripe refund {$refund->id} ended as {$refund->status}.");
            }

            return [
                'refund_id' => $refund->id,
                'status' => $refund->status ?? 'succeeded',
                'transport' => $transport,
                'snapshot' => array_merge($payment->stripe_response_snapshot ?? [], [
                    'refund_transport' => $transport,
                    'refund_id' => $refund->id,
                    'refund_status' => $refund->status ?? 'succeeded',
                    'refunded_at' => now()->toIso8601String(),
                ]),
            ];
        } catch (ApiErrorException $e) {
            if ($this->mode() !== 'simulator') {
                throw $e;
            }

            $refundId = 're_sim_'.Str::random(16);

            return [
                'refund_id' => $refundId,
                'status' => 'succeeded',
                'transport' => 'local-simulator-fallback',
                'snapshot' => array_merge($payment->stripe_response_snapshot ?? [], [
                    'refund_transport' => 'local-simulator-fallback',
                    'refund_id' => $refundId,
                    'refund_status' => 'succeeded',
                    'refunded_at' => now()->toIso8601String(),
                ]),
            ];
        }
    }

    /**
     * Falls back to a private, per-installation secret when none is configured
     * (or the old public one still is), so webhooks can never be forged.
     */
    public function webhookSecret(): string
    {
        if ($this->hasConfiguredWebhookSecret()) {
            return trim((string) config('services.stripe.webhook_secret'));
        }

        $appKey = (string) config('app.key');
        if ($appKey === '') {
            throw new \RuntimeException('APP_KEY is required to derive the Stripe webhook secret.');
        }

        return 'whsec_'.hash_hmac('sha256', 'stripe-webhook', $appKey);
    }

    private function hasConfiguredWebhookSecret(): bool
    {
        $secret = trim((string) config('services.stripe.webhook_secret'));

        return $secret !== '' && $secret !== self::COMPROMISED_WEBHOOK_SECRET;
    }

    public function signWebhookPayload(string $payload, ?int $timestamp = null): string
    {
        $ts = $timestamp ?? time();
        $secret = $this->webhookSecret();
        $signature = hash_hmac('sha256', "{$ts}.{$payload}", $secret);

        return "t={$ts},v1={$signature}";
    }

    public function detectBrand(string $digits): string
    {
        return match (true) {
            str_starts_with($digits, '4') => 'visa',
            (bool) preg_match('/^(5[1-5]|2[2-7])/', $digits) => 'mastercard',
            (bool) preg_match('/^3[47]/', $digits) => 'amex',
            default => 'card',
        };
    }

    private function passesCardValidation(string $digits, string $expMonth, string $expYear, string $cvc): bool
    {
        if (strlen($digits) < 13 || strlen($digits) > 19) {
            return false;
        }

        if (! isset(self::TEST_OUTCOME_CARDS[$digits]) && ! $this->passesLuhn($digits)) {
            return false;
        }

        if ($this->isExpired($expMonth, $expYear)) {
            return false;
        }

        if (! preg_match('/^\d{3,4}$/', trim($cvc))) {
            return false;
        }

        return true;
    }

    private function detectValidationFailureCode(string $digits, string $expMonth, string $expYear, string $cvc): string
    {
        if (strlen($digits) < 13 || strlen($digits) > 19 || (! isset(self::TEST_OUTCOME_CARDS[$digits]) && ! $this->passesLuhn($digits))) {
            return 'incorrect_number';
        }

        if ($this->isExpired($expMonth, $expYear)) {
            return 'expired_card';
        }

        return 'incorrect_cvc';
    }

    private function detectValidationFailureMessage(string $digits, string $expMonth, string $expYear, string $cvc): string
    {
        return match ($this->detectValidationFailureCode($digits, $expMonth, $expYear, $cvc)) {
            'incorrect_number' => __('El número de tarjeta no es válido según la validación Luhn.'),
            'expired_card' => __('La fecha de caducidad de la tarjeta ya ha expirado.'),
            default => __('El código de seguridad CVC debe tener 3 o 4 dígitos.'),
        };
    }

    private function isExpired(string $expMonth, string $expYear): bool
    {
        $month = (int) $expMonth;
        $year = (int) $expYear;
        if ($year > 0 && $year < 100) {
            $year += 2000;
        }

        if ($month < 1 || $month > 12 || $year < 2000) {
            return true;
        }

        $nowYear = (int) now()->format('Y');
        $nowMonth = (int) now()->format('n');

        return $year < $nowYear || ($year === $nowYear && $month < $nowMonth);
    }

    private function passesLuhn(string $digits): bool
    {
        $sum = 0;
        $alt = false;
        for ($i = strlen($digits) - 1; $i >= 0; $i--) {
            $n = (int) $digits[$i];
            if ($alt) {
                $n *= 2;
                if ($n > 9) {
                    $n -= 9;
                }
            }
            $sum += $n;
            $alt = ! $alt;
        }

        return $sum % 10 === 0;
    }
}
