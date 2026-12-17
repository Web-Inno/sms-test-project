<?php

namespace App\Services;

use App\Enums\ExamStatus;
use App\Models\AttendancePolicy;
use App\Models\ClassSection;
use App\Models\ExamResult;
use App\Models\Student;

class AcademicProgressService
{
    public function __construct(private readonly AttendanceCalculatorService $attendanceCalculator) {}

    /**
     * Advisory summary combining attendance, video completion, and exam performance.
     *
     * @return array{live_attendance_percentage: float, video_completion_percentage: float, average_exam_percentage: float|null, is_at_risk: bool}
     */
    public function evaluate(Student $student, ClassSection $section): array
    {
        $livePct = $this->attendanceCalculator->calculateLiveAttendancePercentage($student, $section);
        $videoPct = $this->attendanceCalculator->calculateVideoCompletionPercentage($student, $section);

        $results = ExamResult::query()
            ->where('student_id', $student->id)
            ->whereHas('examination', fn ($q) => $q->where('class_section_id', $section->id)->where('status', ExamStatus::Published))
            ->with('examination')
            ->get();

        $avgExamPct = null;
        if ($results->isNotEmpty()) {
            $percentages = $results
                ->filter(fn (ExamResult $r) => $r->obtained_marks !== null && $r->examination->max_marks > 0)
                ->map(fn (ExamResult $r) => ($r->obtained_marks / $r->examination->max_marks) * 100);

            if ($percentages->isNotEmpty()) {
                $avgExamPct = round($percentages->avg(), 2);
            }
        }

        $policy = AttendancePolicy::where('batch_id', $section->courseOffering->batch_id)->first()
            ?? AttendancePolicy::whereNull('batch_id')->first();
        $minAttendance = $policy?->min_attendance_percentage ?? 75.0;

        $hasSessions = $section->classSessions()->exists();
        $isAtRisk = ($hasSessions && $livePct < $minAttendance) || ($avgExamPct !== null && $avgExamPct < 50.0);

        return [
            'live_attendance_percentage' => $livePct,
            'video_completion_percentage' => $videoPct,
            'average_exam_percentage' => $avgExamPct,
            'is_at_risk' => $isAtRisk,
        ];
    }
}
