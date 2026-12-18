<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\Student;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function __construct(private readonly EnrollmentService $enrollmentService) {}

    public function index(): View
    {
        $enrollments = Enrollment::with(['student.user', 'classSection.courseOffering.course'])
            ->latest()
            ->paginate(20);

        return view('pages.admin.features.enrollments.index', compact('enrollments'));
    }

    public function create(): View
    {
        $students = Student::with('user')->get();
        $sections = ClassSection::with('courseOffering.course')->where('is_active', true)->get();

        return view('pages.admin.features.enrollments.create', compact('students', 'sections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'class_section_id' => ['required', 'exists:class_sections,id'],
        ]);

        try {
            $enrollment = $this->enrollmentService->enroll(
                Student::findOrFail($validated['student_id']),
                ClassSection::findOrFail($validated['class_section_id'])
            );
        } catch (DomainException $e) {
            return back()->withErrors(['enrollment' => $e->getMessage()]);
        }

        return redirect()->route('admin.enrollments.show', $enrollment)->with('status', 'enrollment-created');
    }

    public function show(Enrollment $enrollment): View
    {
        $enrollment->load(['student.user', 'classSection.courseOffering.course', 'approver']);

        return view('pages.admin.features.enrollments.show', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment): View
    {
        return view('pages.admin.features.enrollments.edit', compact('enrollment'));
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject,withdraw,complete'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            match ($validated['action']) {
                'approve' => $this->enrollmentService->approve($enrollment, $request->user()),
                'reject' => $this->enrollmentService->reject($enrollment, $request->user(), $validated['reason'] ?? null),
                'withdraw' => $this->enrollmentService->withdraw($enrollment, $validated['reason'] ?? null, $request->user()),
                'complete' => $this->enrollmentService->complete($enrollment, $request->user()),
            };
        } catch (DomainException $e) {
            return back()->withErrors(['enrollment' => $e->getMessage()]);
        }

        return redirect()->route('admin.enrollments.show', $enrollment)->with('status', 'enrollment-updated');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        try {
            $this->enrollmentService->withdraw($enrollment, 'Removed by admin', request()->user());
        } catch (DomainException $e) {
            return back()->withErrors(['enrollment' => $e->getMessage()]);
        }

        return redirect()->route('admin.enrollments.index')->with('status', 'enrollment-withdrawn');
    }
}
