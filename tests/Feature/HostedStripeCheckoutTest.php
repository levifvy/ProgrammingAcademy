<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use App\Services\CourseAccessService;
use App\Services\StripeGatewayService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Stripe\ApiRequestor;
use Stripe\HttpClient\ClientInterface;
use Stripe\HttpClient\CurlClient;
use Tests\TestCase;

/**
 * Real Stripe modes, with a fake HTTP client: nothing leaves the machine.
 */
class HostedStripeCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private const STRIPE_URL = 'https://checkout.stripe.com/c/pay/cs_test_1';

    /** @var object{calls: array, session: array, refund: array, code: int} */
    private object $stripe;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.stripe.mode' => 'test',
            'services.stripe.secret' => 'sk_test_fake',
            'services.stripe.webhook_secret' => 'whsec_private_test',
        ]);
        $this->seed(DatabaseSeeder::class);

        $this->stripe = new class implements ClientInterface
        {
            public array $calls = [];

            public array $session = [
                'id' => 'cs_test_1',
                'object' => 'checkout.session',
                'status' => 'open',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_1',
            ];

            public array $refund = ['id' => 're_1', 'object' => 'refund', 'status' => 'succeeded'];

            public int $code = 200;

            public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1', $maxNetworkRetries = null)
            {
                $this->calls[] = [$method, $absUrl, $params];
                $body = match (true) {
                    $this->code !== 200 => ['error' => ['type' => 'api_error', 'message' => 'down']],
                    str_contains($absUrl, '/refunds') => $this->refund,
                    default => $this->session,
                };

                return [json_encode($body), $this->code, []];
            }
        };
        ApiRequestor::setHttpClient($this->stripe);
    }

    protected function tearDown(): void
    {
        ApiRequestor::setHttpClient(CurlClient::instance());

        parent::tearDown();
    }

    private function startCheckout(string $plan = 'single'): Payment
    {
        $this->post(route('checkout.course', Course::firstOrFail()), [
            'student_name' => 'Ada',
            'student_email' => 'ada@example.com',
            'plan' => $plan,
        ]);

        return Payment::where('customer_email', 'ada@example.com')->latest('id')->firstOrFail();
    }

    private function webhook(string $type, Payment $payment, array $object): TestResponse
    {
        $payload = json_encode([
            'id' => 'evt_'.uniqid(),
            'object' => 'event',
            'type' => $type,
            'data' => ['object' => $object + ['metadata' => ['payment_uuid' => $payment->uuid]]],
        ], JSON_THROW_ON_ERROR);

        return $this->call('POST', route('webhooks.stripe'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => app(StripeGatewayService::class)->signWebhookPayload($payload),
        ], $payload)->assertOk();
    }

    private function completeSession(Payment $payment, array $overrides = []): void
    {
        $this->webhook('checkout.session.completed', $payment, $overrides + [
            'id' => 'cs_test_1',
            'object' => 'checkout.session',
            'payment_intent' => 'pi_real_1',
            'payment_status' => 'paid',
        ]);
    }

    public function test_customers_pay_on_stripes_page_and_card_data_is_never_accepted(): void
    {
        $payment = $this->startCheckout();

        [$method, $url, $params] = $this->stripe->calls[0];
        $this->assertCount(1, $this->stripe->calls);
        $this->assertSame(['post', 'https://api.stripe.com/v1/checkout/sessions'], [$method, $url]);
        $this->assertSame($payment->amount_cents, $params['line_items'][0]['price_data']['unit_amount']);
        $this->assertSame($payment->uuid, $params['payment_intent_data']['metadata']['payment_uuid']);
        $this->assertSame('ada@example.com', $params['customer_email']);

        $this->get(route('checkout.show', $payment))->assertRedirect(self::STRIPE_URL);
        $this->post(route('checkout.confirm', $payment), ['card_number' => '4242424242424242'])
            ->assertRedirect(self::STRIPE_URL);
        $payment->update(['status' => 'requires_action']);
        $this->post(route('checkout.3ds', $payment), ['decision' => 'approve'])->assertRedirect(self::STRIPE_URL);

        $this->assertStringNotContainsString('4242', json_encode($this->stripe->calls));
        $this->assertNull($payment->fresh()->paid_at);
    }

    public function test_only_the_paid_webhook_grants_access_and_only_once(): void
    {
        $payment = $this->startCheckout();
        $this->stripe->session['status'] = 'complete';
        $this->get(route('checkout.show', $payment))->assertRedirect(route('payments.receipt', $payment));
        $this->assertSame('pending', $payment->fresh()->status);

        $this->completeSession($payment, ['payment_status' => 'unpaid']);
        $this->assertSame('pending', $payment->fresh()->status);

        $this->completeSession($payment);
        $this->webhook('payment_intent.succeeded', $payment, [
            'id' => 'pi_real_1', 'object' => 'payment_intent', 'latest_charge' => 'ch_real_1',
        ]);

        $payment->refresh();
        $this->assertSame('succeeded', $payment->status);
        $this->assertSame('pi_real_1', $payment->stripe_payment_intent_id);
        $this->assertSame('ch_real_1', $payment->stripe_charge_id);
        $this->assertNull($payment->card_last4);
        $this->assertSame(1, Enrollment::where('student_email', 'ada@example.com')->count());
        $this->get(route('payments.receipt', $payment))->assertOk()
            ->assertDontSee('Factura Simulada')->assertDontSee('4242')->assertDontSee('Inspector Técnico');
    }

    public function test_guest_plan_purchase_takes_the_email_given_to_stripe(): void
    {
        $this->get(route('checkout.plan', 'monthly'));
        $payment = Payment::latest('id')->firstOrFail();
        $this->assertArrayNotHasKey('customer_email', $this->stripe->calls[0][2]);

        $this->completeSession($payment, ['customer_details' => ['email' => 'Guest@Example.com', 'name' => 'Guest']]);

        $user = User::factory()->create(['email' => 'guest@example.com']);
        $this->assertTrue(app(CourseAccessService::class)->hasGlobalPaidPlan($user));
    }

    public function test_real_checkout_is_refused_without_a_private_webhook_secret(): void
    {
        foreach ([null, 'whsec_tensor_simulator_secret_2026'] as $secret) {
            config(['services.stripe.webhook_secret' => $secret]);
            $this->get(route('checkout.plan', 'monthly'))
                ->assertRedirect(route('plans'))->assertSessionHasErrors('payment');
        }

        $this->assertSame([], $this->stripe->calls);
    }

    public function test_stripe_failures_show_an_error_instead_of_a_500(): void
    {
        $payment = $this->startCheckout();
        $this->completeSession($payment);
        $this->stripe->code = 500;

        $this->get(route('checkout.plan', 'annual'))
            ->assertRedirect(route('plans'))->assertSessionHasErrors('payment');

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->post(route('payments.refund', $payment))->assertSessionHasErrors('payment');
        $this->assertSame('succeeded', $payment->fresh()->status);
    }

    public function test_full_refunds_revoke_access_but_failed_and_partial_ones_do_not(): void
    {
        $payment = $this->startCheckout();
        $this->completeSession($payment);
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->webhook('charge.refunded', $payment, ['id' => 'ch_real_1', 'object' => 'charge', 'refunded' => false]);
        $this->assertSame('succeeded', $payment->fresh()->status);

        $this->stripe->refund['status'] = 'failed';
        $this->actingAs($admin)->post(route('payments.refund', $payment))->assertSessionHasErrors('payment');
        $this->assertSame('succeeded', $payment->fresh()->status);

        $this->stripe->refund['status'] = 'succeeded';
        $this->actingAs($admin)->post(route('payments.refund', $payment))->assertSessionHasNoErrors();
        $this->assertSame('pi_real_1', end($this->stripe->calls)[2]['payment_intent']);
        $this->assertSame('refunded', $payment->fresh()->status);
        $this->assertSame('re_1', $payment->fresh()->stripe_refund_id);
    }

    public function test_expired_sessions_and_simulated_payments_are_not_usable(): void
    {
        $payment = $this->startCheckout();
        $this->stripe->session['status'] = 'expired';
        $this->get(route('checkout.show', $payment))->assertSessionHasErrors('payment');

        $calls = count($this->stripe->calls);
        $payment->update(['stripe_mode' => 'simulator']);
        $this->post(route('checkout.confirm', $payment), [])->assertSessionHasErrors('payment');
        $this->assertCount($calls, $this->stripe->calls);

        // The seeded Pro student only has a simulated purchase
        $pro = User::where('email', 'pro@tensoracademy.ai')->firstOrFail();
        $access = app(CourseAccessService::class);
        $this->assertFalse($access->hasGlobalPaidPlan($pro));
        config(['services.stripe.mode' => 'simulator']);
        $this->assertTrue($access->hasGlobalPaidPlan($pro));
    }
}
