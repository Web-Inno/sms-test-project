<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassMaterial;
use App\Models\ClassSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassMaterialController extends Controller
{
    public function index(): View
    {
        $materials = ClassMaterial::with('classSection.courseOffering.course')->latest()->paginate(20);

        return view('pages.admin.features.materials.index', compact('materials'));
    }

    public function create(): View
    {
        $sections = ClassSection::with('courseOffering.course')->where('is_active', true)->get();

        return view('pages.admin.features.materials.create', compact('sections'));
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

        $material = ClassMaterial::create($validated);

        return redirect()->route('admin.materials.show', $material)->with('status', 'material-created');
    }

    public function show(ClassMaterial $material): View
    {
        $material->load('classSection.courseOffering.course');

        return view('pages.admin.features.materials.show', compact('material'));
    }

    public function edit(ClassMaterial $material): View
    {
        return view('pages.admin.features.materials.edit', compact('material'));
    }

    public function update(Request $request, ClassMaterial $material): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'material_type' => ['required', 'in:pdf,document,link,classroom_post'],
            'external_url' => ['nullable', 'url'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ]);

        $material->update($validated);

        return redirect()->route('admin.materials.show', $material)->with('status', 'material-updated');
    }

    public function destroy(ClassMaterial $material): RedirectResponse
    {
        $material->delete();

        return redirect()->route('admin.materials.index')->with('status', 'material-deleted');
    }
}
