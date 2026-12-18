<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Models\CourseOffering;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassSectionController extends Controller
{
    public function index(): View
    {
        $sections = ClassSection::with(['courseOffering.course', 'teachers.user'])->latest()->paginate(20);

        return view('pages.admin.features.sections.index', compact('sections'));
    }

    public function create(): View
    {
        $offerings = CourseOffering::with(['course', 'batch'])->latest()->get();

        return view('pages.admin.features.sections.create', compact('offerings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_offering_id' => ['required', 'exists:course_offerings,id'],
            'name' => ['required', 'string', 'max:50'],
            'delivery_mode' => ['required', 'in:in_campus,online,video'],
            'capacity' => ['required', 'integer', 'min:1'],
            'room_name' => ['nullable', 'string', 'max:100'],
            'meeting_url' => ['nullable', 'url'],
            'is_active' => ['boolean'],
        ]);

        $section = ClassSection::create($validated);

        return redirect()->route('admin.sections.show', $section)->with('status', 'section-created');
    }

    public function show(ClassSection $section): View
    {
        $section->load(['courseOffering.course', 'teachers.user', 'enrollments.student.user']);

        return view('pages.admin.features.sections.show', compact('section'));
    }

    public function edit(ClassSection $section): View
    {
        return view('pages.admin.features.sections.edit', compact('section'));
    }

    public function update(Request $request, ClassSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'delivery_mode' => ['required', 'in:in_campus,online,video'],
            'capacity' => ['required', 'integer', 'min:1'],
            'room_name' => ['nullable', 'string', 'max:100'],
            'meeting_url' => ['nullable', 'url'],
            'is_active' => ['boolean'],
        ]);

        $section->update($validated);

        return redirect()->route('admin.sections.show', $section)->with('status', 'section-updated');
    }

    public function destroy(ClassSection $section): RedirectResponse
    {
        $section->delete();

        return redirect()->route('admin.sections.index')->with('status', 'section-deleted');
    }
}
