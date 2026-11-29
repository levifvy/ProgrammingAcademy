<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Game;
use App\Models\Player;
use App\Models\Team;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featuredCourses = Course::with('category')
            ->where('is_featured', true)
            ->orderByDesc('students_count')
            ->take(6)
            ->get();

        $categories = Category::withCount('courses')->orderBy('name')->get();

        $stats = [
            'courses' => Course::count(),
            'categories' => Category::count(),
            'students' => Player::count() + (int) Course::sum('students_count'),
            'teams' => Team::count(),
            'competitions' => Game::count(),
        ];

        $topTeams = Team::with('category')->orderByDesc('score')->take(3)->get();

        return view('home', compact('featuredCourses', 'categories', 'stats', 'topTeams'));
    }
}
