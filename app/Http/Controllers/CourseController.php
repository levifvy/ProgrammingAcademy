<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourse;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\CourseAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request, CourseAccessService $accessService)
    {
        $query = Course::with('category');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();
            $query->where(function ($q) use ($search) {
                $q->whereLike('name', "%{$search}%")
                    ->orWhereLike('description', "%{$search}%")
                    ->orWhereLike('tech_stack', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->string('level')->toString());
        }

        $courses = $query->orderByDesc('is_featured')->orderBy('name')->paginate(12)->withQueryString();
        $categories = Category::withCount('courses')->orderBy('name')->get();
        $user = $request->user();
        $unlockedCourseIds = $accessService->unlockedCourseIds($user);
        $hasGlobalPaidPlan = $accessService->hasGlobalPaidPlan($user) || (bool) $user?->isAdmin();

        return view('courses.index', compact('courses', 'categories', 'unlockedCourseIds', 'hasGlobalPaidPlan'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('courses.create', compact('categories'));
    }

    public function store(StoreCourse $request)
    {
        $data = $request->validated();
        unset($data['image_file']);
        $data['slug'] = Course::uniqueSlug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('courses', 'public');
        }

        $course = Course::create($data);

        return redirect()->route('courses.show', $course)
            ->with('success', __('Curso de Machine Learning creado correctamente.'));
    }

    public function show(Request $request, Course $course, CourseAccessService $accessService)
    {
        $course->load(['category', 'enrollments']);
        $relatedCourses = Course::with('category')
            ->where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->take(3)
            ->get();

        $user = $request->user();
        $hasCourseAccess = $accessService->canViewContent($user, $course);
        $activePlanLabel = $accessService->activePlanLabel($user, $course);

        return view('courses.show', compact('course', 'relatedCourses', 'hasCourseAccess', 'activePlanLabel'));
    }

    public function content(Request $request, Course $course, CourseAccessService $accessService)
    {
        $user = $request->user();
        abort_unless(
            $accessService->canViewContent($user, $course),
            403,
            __('Acceso exclusivo para estudiantes con un plan de pago activo.')
        );

        $course->load('category');
        $activePlanLabel = $accessService->activePlanLabel($user, $course);

        return view('courses.content', compact('course', 'activePlanLabel'));
    }

    public function edit(Course $course)
    {
        $categories = Category::orderBy('name')->get();

        return view('courses.edit', compact('course', 'categories'));
    }

    public function update(StoreCourse $request, Course $course)
    {
        $data = $request->validated();
        unset($data['image_file']);
        $data['slug'] = Course::uniqueSlug($data['name'], $course->id);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image_file')) {
            if (! empty($course->image) && ! str_starts_with($course->image, 'img/') && ! str_starts_with($course->image, 'http')) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image_file')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.show', $course)
            ->with('success', __('Curso actualizado correctamente.'));
    }

    public function destroy(Course $course)
    {
        if (! empty($course->image) && ! str_starts_with($course->image, 'img/') && ! str_starts_with($course->image, 'http')) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', __('Curso eliminado correctamente.'));
    }

    public function enroll(Request $request, Course $course)
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'student_email' => ['required', 'email', 'max:255'],
            'plan' => ['required', 'in:monthly,annual,single'],
        ]);

        // Only a confirmed payment activates an enrollment and counts as a student
        Enrollment::firstOrCreate([
            'user_id' => $request->user()?->id,
            'course_id' => $course->id,
            'student_email' => $validated['student_email'],
            'plan' => $validated['plan'],
            'status' => 'pending',
        ], [
            'student_name' => $validated['student_name'],
        ]);

        return redirect()->route('courses.show', $course)
            ->with('success', __('Solicitud de inscripción registrada en :course. Completa el pago para activarla.', ['course' => $course->name]));
    }
}
