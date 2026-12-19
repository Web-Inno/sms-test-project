<?php

namespace App\Http\Controllers\Student;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassMaterial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        $sectionIds = $student
            ? $student->enrollments()->where('status', EnrollmentStatus::Confirmed)->pluck('class_section_id')
            : collect();

        $materials = ClassMaterial::whereIn('class_section_id', $sectionIds)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->with('classSection.courseOffering.course')
            ->latest()
            ->paginate(20);

        return view('clients.students.materials.index', compact('materials'));
    }

    public function show(ClassMaterial $material): View
    {
        $this->authorize('view', $material->classSection);
        abort_if($material->published_at !== null && $material->published_at->isFuture(), 404);

        $material->load('classSection.courseOffering.course');

        return view('clients.students.materials.show', compact('material'));
    }
}
