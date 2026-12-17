<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::with('level')->latest()->paginate(20);

        return view('pages.admin.features.courses.index', compact('courses'));
    }

    public function create(): View
    {
        $levels = Level::orderBy('sort_order')->get();

        return view('pages.admin.features.courses.create', compact('levels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'level_id' => ['nullable', 'exists:levels,id'],
            'code' => ['required', 'string', 'max:32', 'unique:courses,code'],
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'syllabus' => ['nullable', 'string'],
            'learning_outcomes' => ['nullable', 'string'],
            'duration_weeks' => ['nullable', 'integer', 'min:1'],
            'is_published' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title'].'-'.$validated['code']);
        $course = Course::create($validated);

        return redirect()->route('admin.courses.show', $course)->with('status', 'course-created');
    }

    public function show(Course $course): View
    {
        $course->load(['level', 'offerings.batch', 'prerequisites']);

        return view('pages.admin.features.courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        $levels = Level::orderBy('sort_order')->get();

        return view('pages.admin.features.courses.edit', compact('course', 'levels'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'level_id' => ['nullable', 'exists:levels,id'],
            'code' => ['required', 'string', 'max:32', 'unique:courses,code,'.$course->id],
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'syllabus' => ['nullable', 'string'],
            'learning_outcomes' => ['nullable', 'string'],
            'duration_weeks' => ['nullable', 'integer', 'min:1'],
            'is_published' => ['boolean'],
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses.show', $course)->with('status', 'course-updated');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.courses.index')->with('status', 'course-deleted');
    }
}
