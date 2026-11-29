<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $enrollments = Enrollment::with('course.category')
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('student_email', $user->email);
            })
            ->latest()
            ->get();

        $recommendedCourses = Course::with('category')
            ->where('is_featured', true)
            ->take(3)
            ->get();

        $payments = Payment::with('course')
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('customer_email', $user->email);
            })
            ->latest()
            ->take(5)
            ->get();

        $googleEnabled = filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
        $githubEnabled = filled(config('services.github.client_id')) && filled(config('services.github.client_secret'));

        return view('dashboard', compact('user', 'enrollments', 'recommendedCourses', 'payments', 'googleEnabled', 'githubEnabled'));
    }
}
