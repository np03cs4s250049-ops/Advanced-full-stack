<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index()
    {
        $courses = $this->visibleCourses()->latest()->get();
        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $term = $request->string('q')->toString();

        $courses = $this->visibleCourses()
            ->where('name', 'like', "%{$term}%")
            ->latest()
            ->get();

        return response()->json($courses->map(fn (Course $course) => [
            'id' => $course->id,
            'name' => $course->name,
            'duration' => $course->duration,
            'fee' => number_format((float) $course->fee, 2),
            'difficulty' => $course->difficulty,
            'is_active' => $course->is_active,
            'show_url' => route('courses.show', $course),
            'edit_url' => route('courses.edit', $course),
            'delete_url' => route('courses.destroy', $course),
        ]));
    }

    private function visibleCourses()
    {
        return auth()->user()->role === 'admin'
            ? Course::query()
            : auth()->user()->courses();
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $course = auth()->user()->courses()->create($request->validate($this->rules()));

        return redirect()->route('courses.index')->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);
        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);
        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->update($request->validate($this->rules()));
        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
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