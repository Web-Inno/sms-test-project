<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeachingAssignmentController extends Controller
{
    public function index(): View
    {
        $assignments = TeachingAssignment::with(['teacher.user', 'classSection.courseOffering.course'])
            ->latest()
            ->paginate(20);

        return view('pages.admin.features.teaching_assignments.index', compact('assignments'));
    }

    public function create(): View
    {
        $teachers = Teacher::with('user')->where('employment_status', 'active')->get();
        $sections = ClassSection::with('courseOffering.course')->where('is_active', true)->get();

        return view('pages.admin.features.teaching_assignments.create', compact('teachers', 'sections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'class_section_id' => ['required', 'exists:class_sections,id'],
            'is_primary' => ['boolean'],
        ]);

        $validated['assigned_at'] = now();
        $assignment = TeachingAssignment::updateOrCreate(
            ['teacher_id' => $validated['teacher_id'], 'class_section_id' => $validated['class_section_id']],
            $validated
        );

        return redirect()->route('admin.teaching-assignments.show', $assignment)->with('status', 'assignment-created');
    }

    public function show(TeachingAssignment $teachingAssignment): View
    {
        $teachingAssignment->load(['teacher.user', 'classSection.courseOffering.course']);

        return view('pages.admin.features.teaching_assignments.show', compact('teachingAssignment'));
    }

    public function edit(TeachingAssignment $teachingAssignment): View
    {
        return view('pages.admin.features.teaching_assignments.edit', compact('teachingAssignment'));
    }

    public function update(Request $request, TeachingAssignment $teachingAssignment): RedirectResponse
    {
        $validated = $request->validate([
            'is_primary' => ['boolean'],
        ]);

        $teachingAssignment->update($validated);

        return redirect()->route('admin.teaching-assignments.show', $teachingAssignment)->with('status', 'assignment-updated');
    }

    public function destroy(TeachingAssignment $teachingAssignment): RedirectResponse
    {
        $teachingAssignment->delete();

        return redirect()->route('admin.teaching-assignments.index')->with('status', 'assignment-deleted');
    }
}
