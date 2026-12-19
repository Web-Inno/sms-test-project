<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassMaterial;
use App\Models\ClassSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $sectionIds = $teacher ? $teacher->classSections()->pluck('class_sections.id') : collect();

        $materials = ClassMaterial::whereIn('class_section_id', $sectionIds)
            ->with('classSection.courseOffering.course')
            ->latest()
            ->paginate(20);

        return view('clients.teachers.materials.index', compact('materials'));
    }

    public function create(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $sections = $teacher
            ? $teacher->classSections()->with('courseOffering.course')->orderBy('name')->get()
            : collect();

        return view('clients.teachers.materials.create', compact('sections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_section_id' => ['required', 'exists:class_sections,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'material_type' => ['required', 'in:pdf,document,link,classroom_post'],
            'external_url' => ['nullable', 'url'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ]);

        $section = ClassSection::findOrFail($validated['class_section_id']);
        $this->authorize('manageAttendance', $section);

        ClassMaterial::create($validated);

        return redirect()->route('teacher.materials.index')->with('status', 'material-created');
    }

    public function destroy(ClassMaterial $material): RedirectResponse
    {
        $this->authorize('manageAttendance', $material->classSection);
        $material->delete();

        return redirect()->route('teacher.materials.index')->with('status', 'material-deleted');
    }
}
