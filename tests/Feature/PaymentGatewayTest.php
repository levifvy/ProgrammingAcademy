<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\StripeWebhookEvent;
use App\Models\User;
use App\Services\StripeGatewayService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.stripe.mode' => 'simulator',
            'services.stripe.api_base' => 'http://127.0.0.1:59999',
            'services.stripe.webhook_secret' => 'whsec_test_payment_gateway_secret',
        ]);
    }

    public function test_course_checkout_uses_server_side_pricing_and_renders_simulator_page(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();

        $response = $this->post(route('checkout.course', $course), [
            'student_name' => 'Ada Lovelace',
            'student_email' => 'ada@tensoracademy.ai',
            'plan' => 'single',
        ]);

        $payment = Payment::where('customer_email', 'ada@tensoracademy.ai')->firstOrFail();

        $response->assertRedirect(route('checkout.show', $payment));
        $this->assertSame((int) round($course->price * 100), $payment->amount_cents);
        $this->assertSame('pending', $payment->status);
        $this->assertNotEmpty($payment->stripe_payment_intent_id);
        $this->assertNotEmpty($payment->stripe_checkout_session_id);

        $this->get(route('checkout.show', $payment))
            ->assertOk()
            ->assertSee('Stripe Simulator')
            ->assertSee('4242 4242 4242 4242');
    }

    public function test_plan_checkout_initializes_monthly_and_annual_plans(): void
    {
        $monthlyResponse = $this->get(route('checkout.plan', 'monthly'));
        $monthlyPayment = Payment::where('plan', 'monthly')->firstOrFail();
        $monthlyResponse->assertRedirect(route('checkout.show', $monthlyPayment));
        $this->assertSame(3500, $monthlyPayment->amount_cents);

        $annualResponse = $this->get(route('checkout.plan', 'annual'));
        $annualPayment = Payment::where('plan', 'annual')->firstOrFail();
        $annualResponse->assertRedirect(route('checkout.show', $annualPayment));
        $this->assertSame(35000, $annualPayment->amount_cents);

        $this->get(route('checkout.plan', 'invalid-plan'))->assertNotFound();
    }

    public function test_successful_card_payment_creates_enrollment_webhook_and_receipt(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();
        $initialStudents = $course->students_count;

        $this->post(route('checkout.course', $course), [
            'student_name' => 'Alan Turing',
            'student_email' => 'alan@tensoracademy.ai',
            'plan' => 'single',
        ]);

        $payment = Payment::where('customer_email', 'alan@tensoracademy.ai')->firstOrFail();

        $confirmResponse = $this->post(route('checkout.confirm', $payment), [
            'customer_name' => 'Alan Turing',
            'customer_email' => 'alan@tensoracademy.ai',
            'card_number' => '4242 4242 4242 4242',
            'exp_month' => '12',
            'exp_year' => '2029',
            'cvc' => '424',
        ]);

        $payment->refresh();

        $confirmResponse->assertRedirect(route('payments.receipt', $payment));
        $this->assertSame('succeeded', $payment->status);
        $this->assertSame('visa', $payment->card_brand);
        $this->assertSame('4242', $payment->card_last4);
        $this->assertNotNull($payment->paid_at);
        $this->assertNotNull($payment->enrollment_id);

        $this->assertDatabaseHas('enrollments', [
            'id' => $payment->enrollment_id,
            'course_id' => $course->id,
            'student_email' => 'alan@tensoracademy.ai',
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('stripe_webhook_events', [
            'payment_id' => $payment->id,
            'type' => 'payment_intent.succeeded',
            'signature_verified' => true,
        ]);

        $this->assertSame($initialStudents + 1, $course->fresh()->students_count);

        $this->get(route('payments.receipt', $payment))
            ->assertOk()
            ->assertSee($payment->invoiceNumber())
            ->assertSee('Alan Turing')
            ->assertSee('payment_intent.succeeded');
    }

    public function test_declined_and_insufficient_funds_cards_fail_without_enrolling(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();
        $initialStudents = $course->students_count;

        $this->post(route('checkout.course', $course), [
            'student_name' => 'Grace Hopper',
            'student_email' => 'grace@tensoracademy.ai',
            'plan' => 'single',
        ]);

        $payment = Payment::where('customer_email', 'grace@tensoracademy.ai')->firstOrFail();

        $this->post(route('checkout.confirm', $payment), [
            'customer_name' => 'Grace Hopper',
            'customer_email' => 'grace@tensoracademy.ai',
            'card_number' => '4000 0000 0000 0002',
            'exp_month' => '12',
            'exp_year' => '2029',
            'cvc' => '002',
        ])->assertRedirect(route('checkout.show', $payment));

        $payment->refresh();
        $this->assertSame('failed', $payment->status);
        $this->assertSame('card_declined', $payment->failure_code);
        $this->assertNull($payment->enrollment_id);

        // Retry same payment with insufficient_funds card
        $this->post(route('checkout.confirm', $payment), [
            'customer_name' => 'Grace Hopper',
            'customer_email' => 'grace@tensoracademy.ai',
            'card_number' => '4000 0000 0000 9995',
            'exp_month' => '12',
            'exp_year' => '2029',
            'cvc' => '995',
        ])->assertRedirect(route('checkout.show', $payment));

        $payment->refresh();
        $this->assertSame('failed', $payment->status);
        $this->assertSame('insufficient_funds', $payment->failure_code);
        $this->assertSame($initialStudents, $course->fresh()->students_count);

        // Retry with valid Visa card succeeds
        $this->post(route('checkout.confirm', $payment), [
            'customer_name' => 'Grace Hopper',
            'customer_email' => 'grace@tensoracademy.ai',
            'card_number' => '4242 4242 4242 4242',
            'exp_month' => '12',
            'exp_year' => '2029',
            'cvc' => '424',
        ])->assertRedirect(route('payments.receipt', $payment));

        $this->assertSame('succeeded', $payment->fresh()->status);
        $this->assertSame($initialStudents + 1, $course->fresh()->students_count);
    }

    public function test_three_d_secure_challenge_can_be_failed_and_approved(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();

        $this->post(route('checkout.course', $course), [
            'student_name' => 'Geoffrey Hinton',
            'student_email' => 'geoffrey@tensoracademy.ai',
            'plan' => 'single',
        ]);

        $payment = Payment::where('customer_email', 'geoffrey@tensoracademy.ai')->firstOrFail();

        $this->post(route('checkout.confirm', $payment), [
            'customer_name' => 'Geoffrey Hinton',
            'customer_email' => 'geoffrey@tensoracademy.ai',
            'card_number' => '4000 0000 0000 3220',
            'exp_month' => '11',
            'exp_year' => '2029',
            'cvc' => '322',
        ])->assertRedirect(route('checkout.show', $payment));

        $this->assertSame('requires_action', $payment->fresh()->status);

        $this->get(route('checkout.show', $payment))
            ->assertOk()
            ->assertSee('Verificación 3D Secure 2.0');

        // Reject 3DS
        $this->post(route('checkout.3ds', $payment), [
            'decision' => 'fail',
        ])->assertRedirect(route('checkout.show', $payment));

        $this->assertSame('failed', $payment->fresh()->status);
        $this->assertSame('3ds_authentication_failed', $payment->fresh()->failure_code);

        // Re-trigger 3DS and approve
        $this->post(route('checkout.confirm', $payment), [
            'customer_name' => 'Geoffrey Hinton',
            'customer_email' => 'geoffrey@tensoracademy.ai',
            'card_number' => '4000 0000 0000 3220',
            'exp_month' => '11',
            'exp_year' => '2029',
            'cvc' => '322',
        ])->assertRedirect(route('checkout.show', $payment));

        $this->post(route('checkout.3ds', $payment), [
            'decision' => 'approve',
        ])->assertRedirect(route('payments.receipt', $payment));

        $payment->refresh();
        $this->assertSame('succeeded', $payment->status);
        $this->assertNotNull($payment->enrollment_id);
    }

    public function test_stripe_webhook_endpoint_verifies_hmac_signature_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();

        $payment = Payment::create([
            'course_id' => $course->id,
            'customer_name' => 'Yann LeCun',
            'customer_email' => 'yann@tensoracademy.ai',
            'plan' => 'single',
            'item_name' => $course->name,
            'amount_cents' => (int) round($course->price * 100),
            'currency' => 'eur',
            'status' => 'pending',
            'stripe_mode' => 'simulator',
            'stripe_payment_intent_id' => 'pi_webhook_test_001',
        ]);

        $payload = json_encode([
            'id' => 'evt_direct_webhook_001',
            'object' => 'event',
            'type' => 'payment_intent.succeeded',
            'created' => time(),
            'livemode' => false,
            'data' => [
                'object' => [
                    'id' => 'pi_webhook_test_001',
                    'object' => 'payment_intent',
                    'latest_charge' => 'ch_webhook_001',
                    'metadata' => [
                        'payment_uuid' => $payment->uuid,
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        // Missing / invalid signature is rejected with 400
        $this->postJson(route('webhooks.stripe'), json_decode($payload, true))
            ->assertStatus(400);

        $this->call('POST', route('webhooks.stripe'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => 't=' . time() . ',v1=invalid_signature',
        ], $payload)->assertStatus(400);

        // Valid HMAC-SHA256 signature succeeds
        $sigHeader = app(StripeGatewayService::class)->signWebhookPayload($payload);

        $this->call('POST', route('webhooks.stripe'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => $sigHeader,
        ], $payload)->assertOk()->assertJson([
            'received' => true,
            'event_id' => 'evt_direct_webhook_001',
            'type' => 'payment_intent.succeeded',
        ]);

        // Duplicate delivery is idempotent (still 1 event and 1 enrollment)
        $this->call('POST', route('webhooks.stripe'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => $sigHeader,
        ], $payload)->assertOk();

        $this->assertSame(1, StripeWebhookEvent::where('stripe_event_id', 'evt_direct_webhook_001')->count());
        $this->assertSame('succeeded', $payment->fresh()->status);
        $this->assertSame(1, Enrollment::where('student_email', 'yann@tensoracademy.ai')->count());
    }

    public function test_authenticated_owner_can_refund_and_other_user_gets_forbidden(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();

        $owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner@tensoracademy.ai',
            'password' => Hash::make('Secret1234'),
            'role' => 'student',
        ]);

        $stranger = User::create([
            'name' => 'Other User',
            'email' => 'other@tensoracademy.ai',
            'password' => Hash::make('Secret1234'),
            'role' => 'student',
        ]);

        $this->actingAs($owner)->post(route('checkout.course', $course), [
            'student_name' => 'Owner User',
            'student_email' => 'owner@tensoracademy.ai',
            'plan' => 'single',
        ]);

        $payment = Payment::where('customer_email', 'owner@tensoracademy.ai')->firstOrFail();

        $this->actingAs($owner)->post(route('checkout.confirm', $payment), [
            'customer_name' => 'Owner User',
            'customer_email' => 'owner@tensoracademy.ai',
            'card_number' => '5555 5555 5555 4444',
            'exp_month' => '08',
            'exp_year' => '2029',
            'cvc' => '888',
        ])->assertRedirect(route('payments.receipt', $payment));

        // Stranger cannot refund
        $this->actingAs($stranger)
            ->post(route('payments.refund', $payment))
            ->assertForbidden();

        // Owner can refund
        $this->actingAs($owner)
            ->post(route('payments.refund', $payment))
            ->assertRedirect();

        $payment->refresh();
        $this->assertSame('refunded', $payment->status);
        $this->assertNotNull($payment->stripe_refund_id);
        $this->assertSame('refunded', $payment->enrollment->fresh()->status);

        // Billing history page loads cleanly for authenticated user
        $this->actingAs($owner)
            ->get(route('payments.index'))
            ->assertOk()
            ->assertSee($payment->invoiceNumber());
    }
}
