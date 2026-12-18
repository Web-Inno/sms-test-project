<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\ClassSection;
use App\Models\Examination;
use App\Services\AuditLogger;
use App\Services\ExamGradingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExaminationController extends Controller
{
    public function __construct(private readonly ExamGradingService $gradingService) {}

    public function index(): View
    {
        $examinations = Examination::with(['classSection.courseOffering.course', 'batch'])
            ->latest('exam_date')
            ->paginate(20);

        return view('pages.admin.features.examinations.index', compact('examinations'));
    }

    public function create(): View
    {
        $sections = ClassSection::with('courseOffering.course')->get();
        $batches = Batch::latest('start_date')->get();

        return view('pages.admin.features.examinations.create', compact('sections', 'batches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_section_id' => ['required', 'exists:class_sections,id'],
            'batch_id' => ['required', 'exists:batches,id'],
            'title' => ['required', 'string', 'max:255'],
            'exam_type' => ['required', 'in:quiz,midterm,final,assignment,practical'],
            'exam_date' => ['required', 'date', 'after_or_equal:today'],
            'max_marks' => ['required', 'numeric', 'between:1,9999.99'],
            'passing_marks' => ['nullable', 'numeric', 'min:0', 'lte:max_marks'],
        ]);

        try {
            $this->gradingService->assertBatchMatchesSection((int) $validated['class_section_id'], (int) $validated['batch_id']);
        } catch (DomainException $e) {
            return back()->withErrors(['batch_id' => $e->getMessage()])->withInput();
        }

        $examination = Examination::create($validated);
        AuditLogger::log('examination_created', $examination);

        return redirect()->route('admin.examinations.show', $examination)->with('status', 'examination-created');
    }

    public function show(Examination $examination): View
    {
        $examination->load(['classSection', 'batch', 'results.student.user']);

        return view('pages.admin.features.examinations.show', compact('examination'));
    }

    public function edit(Examination $examination): View
    {
        return view('pages.admin.features.examinations.edit', compact('examination'));
    }

    public function update(Request $request, Examination $examination): RedirectResponse
    {
        if ($request->input('action') === 'publish') {
            try {
                $this->gradingService->publish($examination, $request->user());
            } catch (DomainException $e) {
                return back()->withErrors(['status' => $e->getMessage()]);
            }

            return redirect()->route('admin.examinations.show', $examination)->with('status', 'examination-published');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'exam_type' => ['required', 'in:quiz,midterm,final,assignment,practical'],
            'exam_date' => ['required', 'date'],
            'max_marks' => ['required', 'numeric', 'between:1,9999.99'],
            'passing_marks' => ['nullable', 'numeric', 'min:0', 'lte:max_marks'],
        ]);

        try {
            $this->gradingService->updateExamination(
                $examination,
                $validated,
                $request->user(),
                $request->boolean('recalculate_results')
            );
        } catch (DomainException $e) {
            return back()->withErrors(['examination' => $e->getMessage()])->withInput();
        }

        return redirect()->route('admin.examinations.show', $examination)->with('status', 'examination-updated');
    }

    public function destroy(Examination $examination): RedirectResponse
    {
        $examination->delete();

        return redirect()->route('admin.examinations.index')->with('status', 'examination-deleted');
    }
}
