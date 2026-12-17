<?php

namespace App\Http\Controllers\Student;

use App\Enums\ExamStatus;
use App\Http\Controllers\Controller;
use App\Models\ExamResult;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResultController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;

        $results = $student
            ? ExamResult::where('student_id', $student->id)
                ->whereHas('examination', fn ($q) => $q->where('status', ExamStatus::Published))
                ->with(['examination.classSection.courseOffering.course', 'examination.batch'])
                ->latest()
                ->paginate(20)
            : collect();

        return view('pages.client.features.student.results.index', compact('results'));
    }

    public function show(ExamResult $result): View
    {
        $this->authorize('view', $result);
        $result->load(['examination.classSection.courseOffering.course', 'examination.batch']);

        return view('pages.client.features.student.results.show', compact('result'));
    }

    public function download(ExamResult $result): StreamedResponse
    {
        $this->authorize('view', $result);
        $result->load(['student.user', 'examination.classSection.courseOffering.course', 'examination.batch']);

        $filename = "report-card-{$result->student->student_code}-{$result->examination_id}.csv";

        return response()->streamDownload(function () use ($result): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Student ID', 'Student Name', 'Course', 'Examination', 'Batch', 'Max Marks', 'Obtained Marks', 'Grade', 'Status']);
            fputcsv($out, [
                $result->student->student_code,
                $result->student->user->name,
                $result->examination->classSection->courseOffering->course->title,
                $result->examination->title,
                $result->examination->batch->name,
                $result->examination->max_marks,
                $result->obtained_marks ?? 'N/A',
                $result->grade ?? 'N/A',
                $result->result_status,
            ]);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
