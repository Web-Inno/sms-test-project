<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\DeliveryMode;
use App\Enums\SessionStatus;
use App\Enums\VideoProgressStatus;
use App\Models\AttendancePolicy;
use App\Models\AttendanceRecord;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Student;
use App\Models\VideoLesson;
use App\Models\VideoLessonProgress;

class AttendanceCalculatorService
{
    public function calculateLiveAttendancePercentage(Student $student, ClassSection $section): float
    {
        $batchId = $section->courseOffering->batch_id;
        $policy = AttendancePolicy::query()
            ->where('batch_id', $batchId)
            ->first()
            ?? AttendancePolicy::query()->whereNull('batch_id')->first();

        $lateWeight = $policy?->late_weight ?? 0.50;
        $excusedRule = $policy?->excused_counts_as ?? 'exclude';

        $eligibleSessionIds = ClassSession::query()
            ->where('class_section_id', $section->id)
            ->whereIn('delivery_mode', [DeliveryMode::InCampus, DeliveryMode::Online])
            ->where('status', '!=', SessionStatus::Cancelled)
            ->whereDate('session_date', '<=', now()->toDateString())
            ->pluck('id');

        if ($eligibleSessionIds->isEmpty()) {
            return 0.0;
        }

        $records = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->whereIn('class_session_id', $eligibleSessionIds)
            ->get();

        $denominator = $eligibleSessionIds->count();
        $attendedScore = 0.0;

        foreach ($records as $record) {
            match ($record->status) {
                AttendanceStatus::Present => $attendedScore += 1.0,
                AttendanceStatus::Late => $attendedScore += $lateWeight,
                AttendanceStatus::Excused => match ($excusedRule) {
                    'present' => $attendedScore += 1.0,
                    'exclude' => $denominator--,
                    default => null,
                },
                default => null,
            };
        }

        if ($denominator <= 0) {
            return 0.0;
        }

        return round(($attendedScore / $denominator) * 100, 2);
    }

    public function calculateVideoCompletionPercentage(Student $student, ClassSection $section): float
    {
        $requiredLessonIds = VideoLesson::query()
            ->where('class_section_id', $section->id)
            ->where('is_required', true)
            ->pluck('id');

        if ($requiredLessonIds->isEmpty()) {
            return 0.0;
        }

        $completedCount = VideoLessonProgress::query()
            ->where('student_id', $student->id)
            ->whereIn('video_lesson_id', $requiredLessonIds)
            ->where('status', VideoProgressStatus::Completed)
            ->count();

        return round(($completedCount / $requiredLessonIds->count()) * 100, 2);
    }
}
