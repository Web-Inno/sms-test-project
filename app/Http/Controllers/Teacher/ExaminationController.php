<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Http\Controllers\Controller;
use App\Models\Examination;
use App\Services\ExamGradingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExaminationController extends Controller
{
    public function __construct(private readonly ExamGradingService $gradingService) {}

    public function index(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $sectionIds = $teacher ? $teacher->classSections()->pluck('class_sections.id') : collect();

        $examinations = Examination::whereIn('class_section_id', $sectionIds)
            ->with('classSection.courseOffering.course')
            ->latest('exam_date')
            ->paginate(20);

        return view('clients.teachers.examinations.index', compact('examinations'));
    }

    public function show(Examination $examination): View
    {
        $this->authorize('submitMarks', $examination);

        $examination->load([
            'classSection.courseOffering.course',
            'classSection.enrollments' => fn ($query) => $query
                ->whereIn('status', [EnrollmentStatus::Confirmed, EnrollmentStatus::Completed])
                ->with('student.user'),
            'results',
        ]);

        $resultsByStudent = $examination->results->keyBy('student_id');
        $isEditable = in_array($examination->status, [ExamStatus::Draft, ExamStatus::Submitted], true);

        return view('clients.teachers.examinations.show', compact('examination', 'resultsByStudent', 'isEditable'));
    }

    public function store(Request $request, Examination $examination): RedirectResponse
    {
        $this->authorize('submitMarks', $examination);

        $validated = $request->validate([
            'marks' => ['required', 'array'],
            'marks.*.student_id' => ['required', 'exists:students,id'],
            'marks.*.obtained_marks' => ['nullable', 'numeric', 'between:0,9999.99'],
            'marks.*.is_absent' => ['boolean'],
            'marks.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($examination, $validated, $request): void {
                foreach ($validated['marks'] as $entry) {
                    $this->gradingService->recordResult(
                        $examination,
                        (int) $entry['student_id'],
                        isset($entry['obtained_marks']) ? (float) $entry['obtained_marks'] : null,
                        (bool) ($entry['is_absent'] ?? false),
                        $request->user(),
                        $entry['remarks'] ?? null
                    );
                }

                if ($request->boolean('submit_for_review')) {
                    $this->gradingService->submitForReview($examination, $request->user());
                }
            });
        } catch (DomainException $e) {
            return back()->withErrors(['marks' => $e->getMessage()]);
        }

        return redirect()->route('teacher.examinations.show', $examination)->with('status', 'marks-saved');
    }
}
