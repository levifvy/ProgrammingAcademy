<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Game;
use App\Models\Player;
use App\Models\Result;
use App\Models\Team;
use App\Models\User;
use App\Models\UserViewSetting;
use App\Services\UserViewConfigService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelAndRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_admin_panel_and_management_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $course = Course::firstOrFail();
        $category = Category::firstOrFail();
        $team = Team::firstOrFail();
        $game = Game::firstOrFail();
        $player = Player::firstOrFail();
        $result = Result::firstOrFail();

        $routes = [
            route('admin.dashboard'),
            route('admin.views.index'),
            route('admin.users.index'),
            route('admin.content.index'),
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

        foreach ($routes as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_common_users_are_forbidden_from_admin_panel_and_all_creation_edit_delete_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::factory()->create();
        $course = Course::firstOrFail();
        $category = Category::firstOrFail();
        $teams = Team::take(2)->get();
        $team = $teams->first();
        $otherTeam = $teams->last();
        $game = Game::firstOrFail();
        $player = Player::firstOrFail();
        $result = Result::firstOrFail();

        $forbiddenGetRoutes = [
            route('admin.dashboard'),
            route('admin.views.index'),
            route('admin.users.index'),
            route('admin.content.index'),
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

        foreach ($forbiddenGetRoutes as $url) {
            $this->actingAs($student)->get($url)->assertForbidden();
        }

        $this->actingAs($student)->post(route('courses.store'), [
            'category_id' => $category->id,
            'name' => 'Curso No Autorizado',
            'description' => 'Intento de creación por usuario común.',
            'level' => 'Beginner',
            'duration_weeks' => 4,
            'hours' => 20,
            'instructor' => 'Usuario Común',
            'price' => 49.00,
        ])->assertForbidden();

        $this->actingAs($student)->put(route('courses.update', $course), [
            'category_id' => $category->id,
            'name' => 'Cambio No Autorizado',
            'description' => 'Descripción',
            'level' => 'Beginner',
            'duration_weeks' => 4,
            'hours' => 20,
            'instructor' => 'Nadie',
            'price' => 10,
        ])->assertForbidden();

        $this->actingAs($student)->delete(route('courses.destroy', $course))->assertForbidden();

        $this->actingAs($student)->post(route('categories.store'), [
            'name' => 'Especialización No Autorizada',
            'description' => 'No permitido',
        ])->assertForbidden();

        $this->actingAs($student)->put(route('categories.update', $category), [
            'name' => 'Modificada',
        ])->assertForbidden();

        $this->actingAs($student)->delete(route('categories.destroy', $category))->assertForbidden();

        $this->actingAs($student)->post(route('teams.store'), [
            'category_id' => $category->id,
            'name' => 'Equipo No Autorizado',
            'description' => 'No permitido',
        ])->assertForbidden();

        $this->actingAs($student)->put(route('teams.update', $team), [
            'category_id' => $category->id,
            'name' => 'Equipo Modificado',
            'description' => 'No permitido',
        ])->assertForbidden();

        $this->actingAs($student)->delete(route('teams.destroy', $team))->assertForbidden();

        $this->actingAs($student)->post(route('teams.storeResults'), [
            'team_id1' => $team->id,
            'team_id2' => $otherTeam->id,
            'accuracy1' => 95,
            'accuracy2' => 90,
        ])->assertForbidden();

        $this->actingAs($student)->post(route('games.store'), [
            'title' => 'Competición No Autorizada',
            'category_id' => $category->id,
            'team1_id' => $team->id,
            'team2_id' => $otherTeam->id,
            'metric' => 'Accuracy',
        ])->assertForbidden();

        $this->actingAs($student)->put(route('games.update', $game), [
            'title' => 'Competición Editada',
            'category_id' => $category->id,
            'team1_id' => $team->id,
            'team2_id' => $otherTeam->id,
            'metric' => 'Accuracy',
            'game_date' => now()->toDateString(),
        ])->assertForbidden();

        $this->actingAs($student)->delete(route('games.destroy', $game))->assertForbidden();

        $this->actingAs($student)->post(route('players.store'), [
            'name' => 'Intruso',
            'last_name' => 'Test',
            'age' => 25,
            'nif' => 'TA-INTRUSO-1',
        ])->assertForbidden();

        $this->actingAs($student)->put(route('players.update', $player), [
            'name' => 'Editado',
            'last_name' => 'Test',
            'age' => 25,
            'nif' => $player->nif,
        ])->assertForbidden();

        $this->actingAs($student)->delete(route('players.destroy', $player))->assertForbidden();

        $this->actingAs($student)->put(route('results.update', $result), [
            'accuracy' => 99,
            'f1_score' => 99,
            'latency_ms' => 10,
            'score' => 9999,
        ])->assertForbidden();

        $this->assertDatabaseMissing('courses', ['name' => 'Curso No Autorizado']);
        $this->assertDatabaseMissing('categories', ['name' => 'Especialización No Autorizada']);
    }

    public function test_common_user_views_do_not_expose_admin_management_controls(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::factory()->create();
        $course = Course::firstOrFail();
        $category = Category::firstOrFail();
        $team = Team::firstOrFail();
        $game = Game::firstOrFail();
        $player = Player::firstOrFail();
        $result = Result::firstOrFail();

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Usuario común')
            ->assertDontSee('Gestionar')
            ->assertDontSee('Accesos de Gestión')
            ->assertDontSee(route('admin.dashboard'))
            ->assertDontSee(route('courses.create'))
            ->assertDontSee(route('categories.create'))
            ->assertDontSee(route('teams.create'))
            ->assertDontSee(route('games.create'));

        $this->actingAs($student)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertDontSee(route('courses.create'));

        $this->actingAs($student)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertDontSee(route('courses.edit', $course))
            ->assertDontSee('Editar curso');

        $this->actingAs($student)
            ->get(route('categories.index'))
            ->assertOk()
            ->assertDontSee(route('categories.create'))
            ->assertDontSee(route('categories.edit', $category));

        $this->actingAs($student)
            ->get(route('categories.show', $category))
            ->assertOk()
            ->assertDontSee(route('courses.create'));

        $this->actingAs($student)
            ->get(route('teams.index'))
            ->assertOk()
            ->assertDontSee(route('teams.create'));

        $this->actingAs($student)
            ->get(route('teams.show', $team))
            ->assertOk()
            ->assertDontSee(route('teams.edit', $team));

        $this->actingAs($student)
            ->get(route('games.index'))
            ->assertOk()
            ->assertDontSee(route('games.create'))
            ->assertDontSee(route('games.edit', $game));

        $this->actingAs($student)
            ->get(route('games.show', $game))
            ->assertOk()
            ->assertDontSee(route('games.edit', $game))
            ->assertDontSee(route('teams.storeResults'));

        $this->actingAs($student)
            ->get(route('players.index'))
            ->assertOk()
            ->assertDontSee(route('players.create'))
            ->assertDontSee(route('players.edit', $player));

        $this->actingAs($student)
            ->get(route('players.show', $player))
            ->assertOk()
            ->assertDontSee(route('players.edit', $player));

        $this->actingAs($student)
            ->get(route('results.show', $result))
            ->assertOk()
            ->assertDontSee(route('results.edit', $result));
    }

    public function test_common_user_can_still_enroll_and_access_personal_dashboard_and_payments(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::factory()->create();
        $course = Course::firstOrFail();

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk();

        $this->actingAs($student)
            ->get(route('payments.index'))
            ->assertOk();

        $this->actingAs($student)
            ->post(route('courses.enroll', $course), [
                'student_name' => $student->name,
                'student_email' => $student->email,
                'plan' => 'monthly',
            ])
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'student_email' => $student->email,
        ]);
    }

    public function test_admin_can_access_admin_panel_see_controls_and_create_courses_and_specializations(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@tensoracademy.ai')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Panel de Administrador');
        $this->actingAs($admin)->get(route('admin.views.index'))->assertOk()->assertSee('Gestión de Vistas de Usuario');
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee('Gestión de Usuarios y Roles');
        $this->actingAs($admin)->get(route('admin.content.index'))->assertOk()->assertSee('Gestión Centralizada de Contenido ML');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Administrador')
            ->assertSee(route('admin.dashboard'))
            ->assertSee(route('courses.create'));

        $this->actingAs($admin)
            ->post(route('categories.store'), [
                'name' => 'IA Generativa Multimodal',
                'description' => 'Modelos multimodales de visión, audio y texto.',
                'color' => 'cyan',
            ])
            ->assertRedirect(route('categories.index'));

        $createdCategory = Category::where('name', 'IA Generativa Multimodal')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('courses.store'), [
                'category_id' => $createdCategory->id,
                'name' => 'Arquitecturas Multimodales Avanzadas',
                'description' => 'Construye modelos capaces de procesar texto e imagen de extremo a extremo.',
                'level' => 'Advanced',
                'duration_weeks' => 8,
                'hours' => 45,
                'instructor' => 'Levi Flores',
                'price' => 95.00,
                'is_featured' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('courses', [
            'name' => 'Arquitecturas Multimodales Avanzadas',
            'category_id' => $createdCategory->id,
        ]);
    }

    public function test_admin_can_create_users_update_roles_delete_users_and_cannot_demote_or_delete_self_or_last_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@tensoracademy.ai')->firstOrFail();

        // Create a common user via admin panel
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Alan Turing',
                'email' => 'alan.turing@tensoracademy.ai',
                'role' => User::ROLE_STUDENT,
                'password' => 'Tensor2026',
                'password_confirmation' => 'Tensor2026',
            ])
            ->assertRedirect(route('admin.users.index'));

        $createdUser = User::where('email', 'alan.turing@tensoracademy.ai')->firstOrFail();
        $this->assertSame(User::ROLE_STUDENT, $createdUser->role);

        // Promote to admin
        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $createdUser), [
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect();

        $this->assertTrue($createdUser->fresh()->isAdmin());

        // Demote back to student
        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $createdUser), [
                'role' => User::ROLE_STUDENT,
            ])
            ->assertRedirect();

        $this->assertTrue($createdUser->fresh()->isStudent());

        // Self-demotion and self-deletion are blocked
        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $admin), [
                'role' => User::ROLE_STUDENT,
            ])
            ->assertSessionHasErrors('role');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('user');

        $this->assertTrue($admin->fresh()->isAdmin());

        // Delete the created non-admin user
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $createdUser))
            ->assertRedirect();

        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);
    }

    public function test_admin_view_configuration_controls_user_guest_access_and_navigation_visibility(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@tensoracademy.ai')->firstOrFail();
        $student = User::factory()->create();

        $teamsSetting = UserViewSetting::where('key', 'teams')->firstOrFail();
        $plansSetting = UserViewSetting::where('key', 'plans')->firstOrFail();
        $resultsSetting = UserViewSetting::where('key', 'results')->firstOrFail();

        // 1. Restrict "teams" for common users and guests -> common users get 403 and nav hides "Equipos", admin still sees 200 OK
        $this->actingAs($admin)
            ->patch(route('admin.views.update', $teamsSetting), [
                'visible_in_nav' => '1',
                'accessible_to_guests' => '0',
                'accessible_to_users' => '0',
            ])
            ->assertRedirect(route('admin.views.index'));

        $this->actingAs($student)->get(route('teams.index'))->assertForbidden();
        $this->app['auth']->forgetGuards();
        $this->get(route('teams.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('teams.index'))->assertOk();

        $this->assertFalse(app(UserViewConfigService::class)->isVisibleInNav('teams', $student));
        $this->actingAs($student)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('href="'.route('teams.index').'"', false);

        // 2. Restrict "plans" only for guests while keeping accessible_to_users = true -> guests redirect to login, common user gets 200 OK
        $this->actingAs($admin)
            ->patch(route('admin.views.update', $plansSetting), [
                'visible_in_nav' => '1',
                'accessible_to_users' => '1',
            ])
            ->assertRedirect(route('admin.views.index'));

        $this->app['auth']->forgetGuards();
        $this->get(route('plans'))->assertRedirect(route('login'));
        $this->actingAs($student)->get(route('plans'))->assertOk();

        // 3. Hide "results" from navigation while keeping access allowed -> nav hides link, direct route remains 200 OK
        $this->actingAs($admin)
            ->patch(route('admin.views.update', $resultsSetting), [
                'accessible_to_guests' => '1',
                'accessible_to_users' => '1',
            ])
            ->assertRedirect(route('admin.views.index'));

        $this->assertFalse(app(UserViewConfigService::class)->isVisibleInNav('results', $student));
        $this->actingAs($student)->get(route('results.index'))->assertOk();
    }
}
