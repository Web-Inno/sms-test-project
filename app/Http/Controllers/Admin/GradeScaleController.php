<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GradeScale;
use App\Services\GradeScaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeScaleController extends Controller
{
    public function __construct(private readonly GradeScaleService $gradeScales) {}

    public function index(): View
    {
        $scales = GradeScale::orderByDesc('min_percentage')->paginate(20);

        return view('pages.admin.features.grade_scales.index', compact('scales'));
    }

    public function create(): View
    {
        return view('pages.admin.features.grade_scales.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'min_percentage' => ['required', 'numeric', 'between:0,100'],
            'max_percentage' => ['required', 'numeric', 'between:0,100', 'gte:min_percentage'],
            'grade_letter' => ['required', 'string', 'max:5'],
            'gpa_point' => ['nullable', 'numeric', 'between:0,5'],
            'is_passing' => ['boolean'],
        ]);

        $this->gradeScales->assertNoOverlap((float) $validated['min_percentage'], (float) $validated['max_percentage']);

        $scale = GradeScale::create($validated);

        return redirect()->route('admin.grade-scales.show', $scale)->with('status', 'grade-scale-created');
    }

    public function show(GradeScale $gradeScale): View
    {
        return view('pages.admin.features.grade_scales.show', compact('gradeScale'));
    }

    public function edit(GradeScale $gradeScale): View
    {
        return view('pages.admin.features.grade_scales.edit', compact('gradeScale'));
    }

    public function update(Request $request, GradeScale $gradeScale): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'min_percentage' => ['required', 'numeric', 'between:0,100'],
            'max_percentage' => ['required', 'numeric', 'between:0,100', 'gte:min_percentage'],
            'grade_letter' => ['required', 'string', 'max:5'],
            'gpa_point' => ['nullable', 'numeric', 'between:0,5'],
            'is_passing' => ['boolean'],
        ]);

        $this->gradeScales->assertNoOverlap(
            (float) $validated['min_percentage'],
            (float) $validated['max_percentage'],
            $gradeScale->id
        );

        $gradeScale->update($validated);

        return redirect()->route('admin.grade-scales.show', $gradeScale)->with('status', 'grade-scale-updated');
    }

    public function destroy(GradeScale $gradeScale): RedirectResponse
    {
        $gradeScale->delete();

        return redirect()->route('admin.grade-scales.index')->with('status', 'grade-scale-deleted');
    }
}
