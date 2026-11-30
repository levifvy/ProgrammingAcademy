<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Game;
use App\Models\Player;
use App\Models\Result;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_single_view_and_route_renders_without_errors(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@tensoracademy.ai')->firstOrFail();
        $course = Course::firstOrFail();
        $category = Category::firstOrFail();
        $team = Team::firstOrFail();
        $game = Game::firstOrFail();
        $player = Player::firstOrFail();
        $result = Result::firstOrFail();

        $publicUrls = [
            route('home'),
            route('login'),
            route('register'),
            route('courses.index'),
            route('courses.index', ['level' => 'Beginner']),
            route('courses.index', ['level' => 'Intermediate']),
            route('courses.index', ['level' => 'Advanced']),
            route('courses.index', ['category' => $category->id]),
            route('courses.index', ['search' => 'PyTorch']),
            route('courses.all'),
            route('courses.show', $course),
            route('categories.index'),
            route('categories.show', $category),
            route('teams.index'),
            route('teams.show', $team),
            route('games.index'),
            route('games.show', $game),
            route('players.index'),
            route('players.show', $player),
            route('results.index'),
            route('results.show', $result),
            route('contactUs.index'),
            route('about'),
            route('plans'),
            route('sites'),
        ];

        foreach ($publicUrls as $url) {
            $this->get($url)
                ->assertOk()
                ->assertDontSee('Pau Loor')
                ->assertDontSee('Puig');
        }

        $this->get('/ourteam')->assertNotFound();
        $this->get('/levi')->assertNotFound();

        $protectedUrls = [
            route('dashboard'),
            route('courses.create'),
            route('courses.edit', $course),
            route('categories.create'),
            route('categories.edit', $category),
            route('teams.create'),
            route('teams.edit', $team),
            route('games.create'),
            route('games.edit', $game),
            route('players.create'),
            route('players.edit', $player),
            route('results.edit', $result),
        ];

        foreach ($protectedUrls as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk()
                ->assertDontSee('Pau Loor')
                ->assertDontSee('Puig');
        }
    }

    public function test_seeder_has_at_least_four_courses_per_level_and_two_plus_per_specialization(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['Beginner', 'Intermediate', 'Advanced'] as $level) {
            $this->assertGreaterThanOrEqual(
                4,
                Course::where('level', $level)->count(),
                "Expected at least 4 courses for level {$level}"
            );
        }

        $categories = Category::withCount(['courses', 'teams', 'games', 'results'])->get();
        $this->assertGreaterThanOrEqual(6, $categories->count());

        foreach ($categories as $category) {
            $this->assertGreaterThanOrEqual(2, $category->courses_count, "Category {$category->name} needs >= 2 courses");
            $this->assertGreaterThanOrEqual(2, $category->teams_count, "Category {$category->name} needs >= 2 teams");
            $this->assertGreaterThanOrEqual(2, $category->games_count, "Category {$category->name} needs >= 2 competitions");
            $this->assertGreaterThanOrEqual(2, $category->results_count, "Category {$category->name} needs >= 2 results");
        }
    }

    public function test_student_can_enroll_in_ml_course(): void
    {
        $this->seed(DatabaseSeeder::class);
        $course = Course::firstOrFail();
        $initialCount = $course->students_count;

        $this->post(route('courses.enroll', $course), [
            'student_name' => 'Ana Turing',
            'student_email' => 'ana@tensoracademy.ai',
            'plan' => 'annual',
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('enrollments', [
            'course_id' => $course->id,
            'student_email' => 'ana@tensoracademy.ai',
            'plan' => 'annual',
            'status' => 'pending',
        ]);

        // Without a payment it is only a request: it must not count as a student
        $this->assertSame($initialCount, $course->fresh()->students_count);
    }

    public function test_contact_message_is_persisted_in_database(): void
    {
        $this->post(route('contactUs.store'), [
            'name' => 'Carlos IA',
            'email' => 'carlos@example.com',
            'subject' => 'Consulta LLMs',
            'message' => 'Me interesa el curso de LLMs y RAG.',
        ])->assertRedirect(route('contactUs.index'));

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'carlos@example.com',
            'subject' => 'Consulta LLMs',
        ]);
    }

    public function test_health_endpoint_returns_ok_json(): void
    {
        $this->getJson(route('health'))
            ->assertOk()
            ->assertJsonStructure(['status', 'app', 'php', 'database'])
            ->assertJson([
                'status' => 'ok',
                'database' => 'connected',
            ]);
    }
}
