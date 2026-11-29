<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use App\Services\StripeGatewayService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CriticalFixesTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_SECRET = 'whsec_tensor_simulator_secret_2026';

    protected function setUp(): void
    {
        parent::setUp();

        // Unreachable on purpose: use the built-in fallback, never a running stripe-mock
        config(['services.stripe.mode' => 'simulator', 'services.stripe.api_base' => 'http://127.0.0.1:1']);
    }

    private function guestPayment(array $overrides = []): Payment
    {
        return Payment::create($overrides + [
            'customer_name' => 'Guest Buyer',
            'customer_email' => 'victim@example.com',
            'plan' => 'monthly',
            'item_name' => 'Plan Pro Mensual',
            'amount_cents' => 3500,
            'currency' => 'eur',
            'status' => 'succeeded',
            'paid_at' => now(),
        ]);
    }

    private function fakeOAuth(string $driver, string $id, string $email): void
    {
        $oauthUser = Mockery::mock(SocialiteUser::class);
        $oauthUser->token = 'token';
        $oauthUser->refreshToken = null;
        $oauthUser->shouldReceive('getId')->andReturn($id);
        $oauthUser->shouldReceive('getName')->andReturn('OAuth User');
        $oauthUser->shouldReceive('getEmail')->andReturn($email);
        $oauthUser->shouldReceive('getAvatar')->andReturn(null);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($oauthUser);
        Socialite::shouldReceive('driver')->with($driver)->andReturn($provider);
    }

    public function test_admin_can_create_and_edit_categories_with_the_fields_in_the_form(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('categories.store'), ['name' => 'IA Generativa', 'description' => 'Texto'])
            ->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'IA Generativa')->firstOrFail();
        $this->assertSame('indigo', $category->color);

        $category->update(['color' => 'rose']);
        $this->put(route('categories.update', $category), ['name' => 'IA Generativa 2', 'color' => ''])
            ->assertRedirect(route('categories.index'));

        $this->assertSame('rose', $category->fresh()->color);
        $this->assertSame('IA Generativa 2', $category->fresh()->name);
    }

    public function test_unverified_email_cannot_claim_guest_purchases(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();
        $payment = $this->guestPayment();
        Enrollment::create([
            'course_id' => $course->id,
            'student_name' => 'Guest Buyer',
            'student_email' => 'victim@example.com',
            'plan' => 'single',
            'status' => 'active',
        ]);

        $this->post(route('register.store'), [
            'name' => 'Impostor',
            'email' => 'victim@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('courses.content', $course))->assertForbidden();
        $this->post(route('payments.refund', $payment))->assertForbidden();
        $this->assertSame('succeeded', $payment->fresh()->status);

        $this->get(route('payments.index'))->assertOk()
            ->assertViewHas('payments', fn ($payments) => $payments->total() === 0);
        $this->get(route('dashboard'))->assertOk()
            ->assertViewHas('payments', fn ($payments) => $payments->isEmpty())
            ->assertViewHas('enrollments', fn ($enrollments) => $enrollments->isEmpty());
    }

    public function test_verified_email_and_direct_owner_keep_access_and_refunds(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();

        $verified = User::factory()->create(['email' => 'victim@example.com']);
        $guestPayment = $this->guestPayment();
        $this->actingAs($verified)->get(route('courses.content', $course))->assertOk();
        $this->actingAs($verified)->post(route('payments.refund', $guestPayment))->assertRedirect();
        $this->assertSame('refunded', $guestPayment->fresh()->status);

        $owner = User::factory()->unverified()->create();
        $this->guestPayment(['user_id' => $owner->id, 'customer_email' => $owner->email]);
        $this->actingAs($owner)->get(route('courses.content', $course))->assertOk();
    }

    public function test_oauth_login_never_merges_into_an_unverified_account(): void
    {
        $squatted = User::factory()->unverified()->create(['email' => 'victim@example.com']);
        $this->fakeOAuth('google', 'victim-google', 'victim@example.com');

        $this->get(route('oauth.callback', 'google'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('oauth');

        $this->assertGuest();
        $this->assertNull($squatted->fresh()->oauth_provider);
        $this->assertNull($squatted->fresh()->email_verified_at);
    }

    public function test_linking_or_logging_in_with_a_different_email_does_not_verify_the_account(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'victim@example.com']);
        $this->fakeOAuth('google', 'impostor-google', 'impostor@example.com');

        $this->actingAs($user)->get(route('oauth.callback', 'google'))->assertRedirect(route('dashboard'));
        $this->assertSame('impostor-google', $user->fresh()->oauth_provider_id);
        $this->assertNull($user->fresh()->email_verified_at);

        $this->post(route('logout'));
        $this->get(route('oauth.callback', 'google'))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_linking_with_the_same_email_verifies_the_account(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'owner@example.com']);
        $this->fakeOAuth('google', 'owner-google', 'Owner@Example.com');

        $this->actingAs($user)->get(route('oauth.callback', 'google'))->assertRedirect(route('dashboard'));

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_reseeding_never_overwrites_existing_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@tensoracademy.ai')->firstOrFail();
        $admin->update(['password' => 'NuevaClave99']);
        User::where('email', 'estudiante@tensoracademy.ai')->firstOrFail()->delete();
        $payment = Payment::firstOrFail();
        $payment->update(['status' => 'refunded', 'stripe_refund_id' => 're_1']);
        $course = Course::firstOrFail();
        $course->update(['price' => 777]);

        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(Hash::check('NuevaClave99', $admin->fresh()->password));
        $this->assertDatabaseMissing('users', ['email' => 'estudiante@tensoracademy.ai']);
        $this->assertSame('refunded', $payment->fresh()->status);
        $this->assertSame($payment->uuid, $payment->fresh()->uuid);
        $this->assertSame('777.00', $course->fresh()->price);
    }

    public static function insecureSecrets(): array
    {
        return [
            'missing' => [null, ''],
            'empty' => ['', ''],
            'old public value' => [self::PUBLIC_SECRET, self::PUBLIC_SECRET],
            'public value when none is set' => [null, self::PUBLIC_SECRET],
        ];
    }

    #[DataProvider('insecureSecrets')]
    public function test_webhooks_cannot_be_forged_with_public_or_empty_secrets(?string $configured, string $forgedWith): void
    {
        config(['services.stripe.webhook_secret' => $configured]);
        $payment = $this->guestPayment(['status' => 'pending', 'paid_at' => null]);

        $payload = json_encode([
            'id' => 'evt_forged',
            'object' => 'event',
            'type' => 'payment_intent.succeeded',
            'data' => ['object' => [
                'id' => 'pi_forged',
                'object' => 'payment_intent',
                'metadata' => ['payment_uuid' => $payment->uuid],
            ]],
        ], JSON_THROW_ON_ERROR);
        $send = fn (string $signature) => $this->call('POST', route('webhooks.stripe'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => $signature,
        ], $payload);

        $time = time();
        $send("t={$time},v1=".hash_hmac('sha256', "{$time}.{$payload}", $forgedWith))->assertStatus(400);
        $this->assertSame('pending', $payment->fresh()->status);

        // The simulator itself must keep working with the derived secret
        $send(app(StripeGatewayService::class)->signWebhookPayload($payload))->assertOk();
        $this->assertSame('succeeded', $payment->fresh()->status);
    }

    public function test_a_private_configured_webhook_secret_is_used_as_is(): void
    {
        config(['services.stripe.webhook_secret' => 'whsec_private']);

        $this->assertSame('whsec_private', app(StripeGatewayService::class)->webhookSecret());
    }
}
