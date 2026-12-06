<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = $request->user()->isAdmin()
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string'],
        ]);
        $search = trim($validated['search'] ?? '');
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $query = Course::query()
            ->select('id', 'user_id', 'name', 'duration', 'fee', 'difficulty', 'is_active')
            ->where('name', 'like', "%{$search}%");

        if ($isAdmin) {
            $query->with('user:id,name');
        } else {
            $query->where('user_id', $user->id);
        }

        $courses = $query->latest()->get();

        $results = $courses->map(function (Course $course) use ($isAdmin): array {
            $result = [
                'id' => $course->id,
                'name' => $course->name,
                'duration' => $course->duration,
                'fee' => $course->fee,
                'difficulty' => $course->difficulty,
                'is_active' => $course->is_active,
            ];

            if ($isAdmin) {
                $result['owner'] = $course->user?->name ?? 'N/A';
            }

            return $result;
        });

        return response()->json(['courses' => $results]);
    }

    public function create(): View
    {
        return view('course.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}
