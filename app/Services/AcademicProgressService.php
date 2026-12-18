<?php

namespace App\Services;

use App\Enums\ExamStatus;
use App\Models\AttendancePolicy;
use App\Models\ClassSection;
use App\Models\Examination;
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

        $examinations = Examination::query()
            ->where('class_section_id', $section->id)
            ->where('status', ExamStatus::Published)
            ->where('max_marks', '>', 0)
            ->get();

        $results = ExamResult::query()
            ->where('student_id', $student->id)
            ->whereIn('examination_id', $examinations->pluck('id'))
            ->get()
            ->keyBy('examination_id');

        $avgExamPct = null;
        if ($examinations->isNotEmpty()) {
            $percentages = $examinations->map(function (Examination $exam) use ($results): float {
                $result = $results->get($exam->id);

                if (! $result || $result->obtained_marks === null || $result->result_status === 'absent') {
                    return 0.0;
                }

                return ((float) $result->obtained_marks / (float) $exam->max_marks) * 100;
            });

            $avgExamPct = round($percentages->avg(), 2);
        }

        $policy = AttendancePolicy::query()
            ->where('batch_id', $section->courseOffering->batch_id)
            ->first()
            ?? AttendancePolicy::query()->whereNull('batch_id')->first();
        $minAttendance = (float) ($policy?->min_attendance_percentage ?? 75.0);

        $hasEligibleSessions = $this->attendanceCalculator->hasEligibleLiveSessions($section);
        $isAtRisk = ($hasEligibleSessions && $livePct < $minAttendance)
            || ($avgExamPct !== null && $avgExamPct < 50.0);

        return [
            'live_attendance_percentage' => $livePct,
            'video_completion_percentage' => $videoPct,
            'average_exam_percentage' => $avgExamPct,
            'is_at_risk' => $isAtRisk,
        ];
    }
}
