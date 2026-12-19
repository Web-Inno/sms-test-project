<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DurationUnit;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Level;
use App\Services\CoursePrerequisiteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(private readonly CoursePrerequisiteService $prerequisites) {}

    public function index(Request $request): View
    {
        $courses = $this->applySort(Course::with('level'), $request, 'title')
            ->paginate(20)
            ->withQueryString();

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
            'duration_value' => ['nullable', 'required_with:duration_unit', 'integer', 'between:1,65535'],
            'duration_unit' => ['nullable', 'required_with:duration_value', Rule::enum(DurationUnit::class)],
            'is_published' => ['boolean'],
            'is_featured' => ['boolean'],
            'showcase_order' => ['nullable', 'integer', 'between:1,65535', Rule::requiredIf(fn () => $request->boolean('is_featured'))],
            'prerequisite_ids' => ['sometimes', 'array'],
            'prerequisite_ids.*' => ['integer', 'exists:courses,id'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['showcase_order'] = $validated['showcase_order'] ?? null;
        $validated['slug'] = Str::slug($validated['title'].'-'.$validated['code']);

        $course = DB::transaction(function () use ($request, $validated): Course {
            $course = Course::create($validated);

            if ($request->exists('prerequisite_ids')) {
                $this->prerequisites->sync($course, $request->input('prerequisite_ids', []));
            }

            return $course;
        });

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
            'duration_value' => ['nullable', 'required_with:duration_unit', 'integer', 'between:1,65535'],
            'duration_unit' => ['nullable', 'required_with:duration_value', Rule::enum(DurationUnit::class)],
            'is_published' => ['boolean'],
            'is_featured' => ['boolean'],
            'showcase_order' => ['nullable', 'integer', 'between:1,65535', Rule::requiredIf(fn () => $request->boolean('is_featured'))],
            'prerequisite_ids' => ['sometimes', 'array'],
            'prerequisite_ids.*' => ['integer', 'exists:courses,id'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['showcase_order'] = $validated['showcase_order'] ?? null;

        DB::transaction(function () use ($request, $course, $validated): void {
            $course->update($validated);

            if ($request->exists('prerequisite_ids')) {
                $this->prerequisites->sync($course, $request->input('prerequisite_ids', []));
            }
        });

        return redirect()->route('admin.courses.show', $course)->with('status', 'course-updated');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.courses.index')->with('status', 'course-deleted');
    }
}
