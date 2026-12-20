<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseOfferingController extends Controller
{
    public function index(): View
    {
        $offerings = CourseOffering::with(['course', 'batch', 'level'])->latest()->paginate(20);

        return view('pages.admin.features.offerings.index', compact('offerings'));
    }

    public function create(): View
    {
        $courses = Course::orderBy('title')->get();
        $batches = Batch::latest('start_date')->get();
        $levels = Level::orderBy('sort_order')->get();

        return view('pages.admin.features.offerings.create', compact('courses', 'batches', 'levels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'batch_id' => ['required', 'exists:batches,id'],
            'level_id' => ['nullable', 'exists:levels,id'],
            'title' => ['required', 'string', 'max:120'],
            'approval_mode' => ['required', 'in:auto,admin'],
            'enrollment_opens_at' => ['nullable', 'date', 'after_or_equal:today'],
            'enrollment_closes_at' => array_filter([
                'nullable',
                'date',
                $request->filled('enrollment_opens_at') ? 'after_or_equal:enrollment_opens_at' : null,
            ]),
            'starts_at' => ['nullable', 'date'],
            'ends_at' => array_filter([
                'nullable',
                'date',
                $request->filled('starts_at') ? 'after_or_equal:starts_at' : null,
            ]),
            'is_published' => ['boolean'],
        ]);

        $offering = CourseOffering::create($validated);

        return redirect()->route('admin.offerings.show', $offering)->with('status', 'offering-created');
    }

    public function show(CourseOffering $offering): View
    {
        $offering->load(['course', 'batch', 'level', 'sections.teachers.user']);

        return view('pages.admin.features.offerings.show', compact('offering'));
    }

    public function edit(CourseOffering $offering): View
    {
        return view('pages.admin.features.offerings.edit', compact('offering'));
    }

    public function update(Request $request, CourseOffering $offering): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'approval_mode' => ['required', 'in:auto,admin'],
            'enrollment_opens_at' => ['nullable', 'date'],
            'enrollment_closes_at' => array_filter([
                'nullable',
                'date',
                $request->filled('enrollment_opens_at') ? 'after_or_equal:enrollment_opens_at' : null,
            ]),
            'starts_at' => ['nullable', 'date'],
            'ends_at' => array_filter([
                'nullable',
                'date',
                $request->filled('starts_at') ? 'after_or_equal:starts_at' : null,
            ]),
            'is_published' => ['boolean'],
        ]);

        $offering->update($validated);

        return redirect()->route('admin.offerings.show', $offering)->with('status', 'offering-updated');
    }

    public function destroy(CourseOffering $offering): RedirectResponse
    {
        $offering->delete();

        return redirect()->route('admin.offerings.index')->with('status', 'offering-deleted');
    }
}
