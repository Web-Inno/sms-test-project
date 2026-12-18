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
use Illuminate\Database\Eloquent\Builder;

class AttendanceCalculatorService
{
    public function calculateLiveAttendancePercentage(Student $student, ClassSection $section): float
    {
        $policy = $this->policyFor($section);
        $lateWeight = (float) ($policy?->late_weight ?? 0.50);
        $excusedRule = $policy?->excused_counts_as ?? 'exclude';

        $eligibleSessionIds = $this->eligibleLiveSessions($section)->pluck('id');

        if ($eligibleSessionIds->isEmpty()) {
            return 0.0;
        }

        $records = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->whereIn('class_session_id', $eligibleSessionIds)
            ->get()
            ->keyBy('class_session_id');

        $denominator = $eligibleSessionIds->count();
        $attendedScore = 0.0;

        foreach ($eligibleSessionIds as $sessionId) {
            $status = $records->get($sessionId)?->status ?? AttendanceStatus::Unmarked;

            match ($status) {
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
            return $attendedScore > 0 || $eligibleSessionIds->isNotEmpty() ? 100.0 : 0.0;
        }

        return round(($attendedScore / $denominator) * 100, 2);
    }

    public function calculateVideoCompletionPercentage(Student $student, ClassSection $section): float
    {
        $requiredLessonIds = $this->availableRequiredVideos($section)->pluck('id');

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

    public function hasEligibleLiveSessions(ClassSection $section): bool
    {
        return $this->eligibleLiveSessions($section)->exists();
    }

    /**
     * @return Builder<ClassSession>
     */
    public function eligibleLiveSessions(ClassSection $section): Builder
    {
        return ClassSession::query()
            ->where('class_section_id', $section->id)
            ->whereIn('delivery_mode', [DeliveryMode::InCampus, DeliveryMode::Online])
            ->where('status', '!=', SessionStatus::Cancelled)
            ->where(function (Builder $query): void {
                $query->whereDate('session_date', '<', today()->toDateString())
                    ->orWhere(function (Builder $todayQuery): void {
                        $todayQuery->whereDate('session_date', today()->toDateString())
                            ->whereTime('end_time', '<=', now()->format('H:i:s'));
                    });
            });
    }

    /**
     * @return Builder<VideoLesson>
     */
    public function availableRequiredVideos(ClassSection $section): Builder
    {
        return VideoLesson::query()
            ->where('class_section_id', $section->id)
            ->where('is_required', true)
            ->where('is_published', true)
            ->where('available_from', '<=', now())
            ->where('available_until', '>=', now());
    }

    private function policyFor(ClassSection $section): ?AttendancePolicy
    {
        $batchId = $section->courseOffering->batch_id;

        return AttendancePolicy::query()
            ->where('batch_id', $batchId)
            ->first()
            ?? AttendancePolicy::query()->whereNull('batch_id')->first();
    }
}
