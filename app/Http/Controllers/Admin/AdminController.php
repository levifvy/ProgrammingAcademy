<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Game;
use App\Models\Payment;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use App\Services\UserViewConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(UserViewConfigService $viewConfig): View
    {
        $viewSettings = $viewConfig->allSettings();

        $kpis = [
            'users_total' => User::count(),
            'admins_total' => User::where('role', User::ROLE_ADMIN)->count(),
            'students_total' => User::where('role', '!=', User::ROLE_ADMIN)->count(),
            'courses_total' => Course::count(),
            'categories_total' => Category::count(),
            'teams_total' => Team::count(),
            'games_total' => Game::count(),
            'players_total' => Player::count(),
            'enrollments_total' => Enrollment::count(),
            'messages_total' => ContactMessage::count(),
            'revenue_cents' => Payment::where('status', 'succeeded')->sum('amount_cents'),
            'views_enabled_users' => $viewSettings->where('accessible_to_users', true)->count(),
            'views_total' => $viewSettings->count(),
        ];

        $recentUsers = User::withCount(['enrollments', 'payments'])
            ->latest()
            ->take(6)
            ->get();

        $recentEnrollments = Enrollment::with('course')
            ->latest()
            ->take(5)
            ->get();

        $recentMessages = ContactMessage::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'kpis',
            'recentUsers',
            'recentEnrollments',
            'recentMessages',
            'viewSettings'
        ));
    }

    public function content(): View
    {
        $courses = Course::with('category')->orderBy('name')->get();
        $categories = Category::withCount(['courses', 'teams'])->orderBy('name')->get();
        $teams = Team::with('category')->withCount('players')->orderByDesc('score')->get();
        $games = Game::with(['category', 'team1', 'team2'])->orderByDesc('game_date')->get();
        $players = Player::with(['team', 'course'])->orderBy('name')->get();
        $messages = ContactMessage::latest()->take(20)->get();

        return view('admin.content.index', compact(
            'courses',
            'categories',
            'teams',
            'games',
            'players',
            'messages'
        ));
    }

    public function destroyMessage(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return back()->with('success', __('Mensaje de contacto eliminado correctamente.'));
    }
}
