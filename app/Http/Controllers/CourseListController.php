<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;

class CourseListController extends Controller
{
    public function all()
    {
        $courses = Course::with('category')->orderBy('name')->get();
        $categories = Category::withCount('courses')->orderBy('name')->get();

        return view('courses.all', compact('courses', 'categories'));
    }
}
