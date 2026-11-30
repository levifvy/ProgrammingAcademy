<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Game;
use App\Models\Payment;
use App\Models\Result;
use App\Models\Team;
use App\Models\User;
use App\Services\CourseAccessService;
use App\Services\StripeWebhookService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RemainingFixesTest extends TestCase
{
    use RefreshDatabase;

    private const CARD = [
        'customer_name' => 'Ada',
        'customer_email' => 'ada@example.com',
        'card_number' => '4242424242424242',
        'exp_month' => '12',
        'exp_year' => '2099',
        'cvc' => '424',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.stripe.mode' => 'simulator', 'services.stripe.api_base' => 'http://127.0.0.1:1']);
        $this->seed(DatabaseSeeder::class);
    }

    private function payment(array $overrides = []): Payment
    {
        return Payment::create($overrides + [
            'customer_name' => 'Ada',
            'customer_email' => 'ada@example.com',
            'plan' => 'monthly',
            'item_name' => 'Plan',
            'amount_cents' => 3500,
            'currency' => 'eur',
            'status' => 'succeeded',
            'stripe_mode' => 'simulator',
            'paid_at' => now(),
        ]);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@tensoracademy.ai')->firstOrFail();
    }

    public function test_authenticated_users_are_sent_from_login_and_register_to_an_existing_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/login')->assertRedirect('/dashboard');
        $this->get('/register')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();
    }

    public function test_emails_are_case_insensitive_everywhere(): void
    {
        $new = ['name' => 'Otra', 'password' => 'Secret1234', 'password_confirmation' => 'Secret1234'];

        $this->post('/register', $new + ['email' => 'ADMIN@TensorAcademy.ai'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => ['x'], 'password' => 'x'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'Admin@TensorAcademy.ai', 'password' => 'tensor2026'])
            ->assertRedirect(route('dashboard'));
        $this->post(route('admin.users.store'), $new + ['email' => 'PRO@tensoracademy.ai', 'role' => 'student'])
            ->assertSessionHasErrors('email');

        $buyer = User::factory()->create(['email' => 'ada@example.com']);
        $this->payment(['customer_email' => 'Ada@Example.com']);
        $this->assertTrue(app(CourseAccessService::class)->hasGlobalPaidPlan($buyer));
    }

    public function test_plans_expire_even_when_bought_from_a_course_page(): void
    {
        $access = app(CourseAccessService::class);
        $course = Course::firstOrFail();

        foreach (['monthly' => [27, 32], 'annual' => [364, 367]] as $plan => [$activeDays, $expiredDays]) {
            $user = User::factory()->create();
            $payment = $this->payment([
                'user_id' => $user->id,
                'customer_email' => $user->email,
                'course_id' => $course->id,
                'plan' => $plan,
                'paid_at' => now()->subDays($activeDays),
            ]);
            $this->assertTrue($access->canViewContent($user, $course));
            $this->assertNull($access->unlockedCourseIds($user));

            $payment->update(['paid_at' => now()->subDays($expiredDays)]);
            $this->assertFalse($access->canViewContent($user, $course));
            $this->assertSame([], $access->unlockedCourseIds($user));
            $this->assertNull($access->activePlanLabel($user, $course));
        }

        // Individual courses are bought for good
        $owner = User::factory()->create();
        $this->payment([
            'user_id' => $owner->id,
            'course_id' => $course->id,
            'plan' => 'single',
            'paid_at' => now()->subYears(5),
        ]);
        $this->assertTrue($access->canViewContent($owner, $course));
        $this->assertSame([$course->id], $access->unlockedCourseIds($owner));
    }

    public function test_payment_totals_cover_every_page(): void
    {
        $user = User::factory()->create();
        for ($i = 0; $i < 20; $i++) {
            $this->payment(['user_id' => $user->id]);
        }

        foreach ([1, 2] as $page) {
            $kpis = $this->actingAs($user)->get("/payments?page={$page}")->assertOk()->viewData('kpis');
            $this->assertSame(20, $kpis['total_count']);
            $this->assertSame(70000, (int) $kpis['paid_cents']);
        }
    }

    public function test_canceled_payments_cannot_be_confirmed(): void
    {
        $payment = $this->payment(['status' => 'canceled', 'paid_at' => null]);

        $this->get(route('checkout.show', $payment))->assertRedirect(route('plans'));
        $this->post(route('checkout.confirm', $payment), self::CARD)->assertSessionHasErrors('payment');

        $this->assertSame('canceled', $payment->fresh()->status);
    }

    public function test_late_success_events_do_not_reactivate_refunds(): void
    {
        $payment = $this->payment(['status' => 'refunded']);

        app(StripeWebhookService::class)->dispatchSimulatedEvent('checkout.session.completed', $payment);

        $this->assertSame('refunded', $payment->fresh()->status);
    }

    public function test_refund_button_and_errors_match_what_the_server_allows(): void
    {
        $payment = $this->payment();
        $unverified = User::factory()->unverified()->create(['email' => 'ada@example.com']);

        $this->actingAs($unverified)->get(route('payments.receipt', $payment))
            ->assertOk()
            ->assertDontSee(route('payments.refund', $payment));

        $payment->update(['status' => 'failed']);
        $this->actingAs($this->admin())->from(route('payments.index'))->followingRedirects()
            ->post(route('payments.refund', $payment))
            ->assertSee('Este pago no está disponible para reembolso.');
    }

    public function test_paying_activates_the_pending_enrollment_instead_of_duplicating_it(): void
    {
        $course = Course::firstOrFail();
        $students = $course->students_count;
        $request = ['student_name' => 'Ada', 'student_email' => 'ada@example.com', 'plan' => 'single'];

        $this->post(route('courses.enroll', $course), $request);
        $this->post(route('courses.enroll', $course), $request);
        $this->assertSame(1, Enrollment::where('student_email', 'ada@example.com')->count());
        $this->assertSame($students, $course->fresh()->students_count);

        $this->post(route('checkout.course', $course), $request);
        $payment = Payment::where('customer_email', 'ada@example.com')->firstOrFail();
        $this->post(route('checkout.confirm', $payment), self::CARD)
            ->assertRedirect(route('payments.receipt', $payment));

        $enrollment = Enrollment::where('student_email', 'ada@example.com')->sole();
        $this->assertSame('active', $enrollment->status);
        $this->assertSame($enrollment->id, $payment->fresh()->enrollment_id);
        $this->assertSame($students + 1, $course->fresh()->students_count);
    }

    public function test_names_with_the_same_empty_or_reserved_slug_do_not_fail(): void
    {
        $this->actingAs($this->admin());
        $category = Category::firstOrFail();
        $team = ['category_id' => $category->id, 'description' => 'Texto'];

        foreach (['Equipo A' => 'equipo-a', 'Equipo A!' => 'equipo-a-2', '+++' => 'team', 'Create' => 'create-2'] as $name => $slug) {
            $this->post(route('teams.store'), $team + ['name' => $name])->assertRedirect(route('teams.show', $slug));
            $this->get(route('teams.show', $slug))->assertOk()->assertSee($name);
        }

        // Saving without renaming keeps the URL
        $this->put(route('teams.update', 'equipo-a-2'), $team + ['name' => 'Equipo A!'])
            ->assertRedirect(route('teams.show', 'equipo-a-2'));
        $this->assertSame(1, Team::where('slug', 'equipo-a-2')->count());

        foreach (['C' => 'c', 'C++' => 'c-2'] as $name => $slug) {
            $this->post(route('categories.store'), ['name' => $name])->assertRedirect(route('categories.index'));
            $this->assertDatabaseHas('categories', ['name' => $name, 'slug' => $slug]);

            $this->post(route('courses.store'), [
                'category_id' => $category->id,
                'name' => $name,
                'description' => 'Texto',
                'level' => 'Beginner',
                'duration_weeks' => 4,
                'hours' => 10,
                'instructor' => 'Ada',
                'price' => 49,
            ])->assertRedirect(route('courses.show', $slug));
        }
    }

    public function test_empty_game_winner_is_saved_as_pending(): void
    {
        $game = Game::firstOrFail();

        $this->actingAs($this->admin())->put(route('games.update', $game), [
            'title' => 'Reto',
            'category_id' => $game->category_id,
            'team1_id' => $game->team1_id,
            'team2_id' => $game->team2_id,
            'metric' => 'F1',
            'game_date' => '2026-12-01',
            'game_winner' => '',
        ])->assertRedirect(route('games.index'));

        $this->assertSame('Pending', $game->fresh()->game_winner);
    }

    public function test_editing_a_result_updates_the_ranking_and_starts_from_current_values(): void
    {
        $this->actingAs($this->admin());
        $result = Result::firstOrFail();

        // A benchmark changed the team after the result row was stored
        $result->team->update(['score' => 4321, 'accuracy_avg' => 77.5]);
        $this->get(route('results.edit', $result))->assertOk()->assertSee('value="4321"', false)->assertSee('value="77.50"', false);
        $this->get(route('results.show', $result))->assertOk()->assertSee('4321');

        $this->put(route('results.update', $result), [
            'accuracy' => 99,
            'f1_score' => 98,
            'latency_ms' => 5,
            'score' => 98765,
        ])->assertRedirect(route('results.index'));

        $this->get(route('results.index'))->assertSee('98765');
        $this->assertSame('99.00', $result->team->fresh()->accuracy_avg);
    }

    public function test_accented_names_are_capitalized(): void
    {
        $this->assertSame('Ángel Élite', User::factory()->create(['name' => 'ÁNGEL ÉLITE'])->name);
    }
}
