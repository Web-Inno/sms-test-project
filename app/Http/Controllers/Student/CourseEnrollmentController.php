<?php

namespace App\Http\Controllers\Student;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseEnrollmentController extends Controller
{
    public function __construct(private readonly EnrollmentService $enrollmentService) {}

    public function index(Request $request): View
    {
        $offerings = $this->applySort(
            CourseOffering::where('is_published', true)->with(['course', 'batch', 'sections.teachers.user']),
            $request,
            'title'
        )->paginate(12)->withQueryString();

        return view('clients.students.courses.index', compact('offerings'));
    }

    public function show(Request $request, CourseOffering $offering): View
    {
        $offering->load(['course.prerequisites', 'batch', 'sections.teachers.user']);

        $student = $request->user()->student;
        $sectionIds = $offering->sections->pluck('id');

        $enrollments = $student
            ? $student->enrollments()
                ->whereIn('class_section_id', $sectionIds)
                ->get()
                ->keyBy('class_section_id')
            : collect();

        $confirmedCounts = $sectionIds->isEmpty()
            ? collect()
            : Enrollment::query()
                ->whereIn('class_section_id', $sectionIds)
                ->where('status', EnrollmentStatus::Confirmed)
                ->selectRaw('class_section_id, count(*) as total')
                ->groupBy('class_section_id')
                ->pluck('total', 'class_section_id');

        return view('clients.students.courses.show', compact('offering', 'enrollments', 'confirmedCounts'));
    }

    public function store(Request $request, ClassSection $section): RedirectResponse
    {
        $student = $request->user()->student;
        if (! $student) {
            abort(403, 'Student profile required.');
        }

        try {
            $this->enrollmentService->enroll($student, $section);
        } catch (DomainException $e) {
            return back()->withErrors(['enrollment' => $e->getMessage()]);
        }

        return redirect()->route('student.dashboard')->with('status', 'enrollment-submitted');
    }

    public function destroy(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $student = $request->user()->student;
        if (! $student || $enrollment->student_id !== $student->id) {
            abort(403);
        }

        try {
            $this->enrollmentService->withdraw($enrollment, 'Withdrawn by student', $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['enrollment' => $e->getMessage()]);
        }

        return redirect()->route('student.dashboard')->with('status', 'enrollment-withdrawn');
    }
}
