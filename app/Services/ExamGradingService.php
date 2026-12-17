<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Models\Enrollment;
use App\Models\Examination;
use App\Models\ExamResult;
use App\Models\GradeScale;
use App\Models\User;
use App\Notifications\ExamResultsPublishedNotification;
use DomainException;

class ExamGradingService
{
    public function recordResult(Examination $examination, int $studentId, ?float $obtainedMarks, bool $isAbsent, User $actor, ?string $remarks = null): ExamResult
    {
        $enrolled = Enrollment::query()
            ->where('class_section_id', $examination->class_section_id)
            ->where('student_id', $studentId)
            ->whereIn('status', [EnrollmentStatus::Confirmed, EnrollmentStatus::Completed])
            ->exists();

        if (! $enrolled) {
            throw new DomainException('Student is not enrolled in this class section.');
        }

        if ($isAbsent) {
            $grade = 'AB';
            $resultStatus = 'absent';
            $obtainedMarks = null;
        } else {
            if ($obtainedMarks === null || $obtainedMarks < 0 || $obtainedMarks > $examination->max_marks) {
                throw new DomainException('Obtained marks must be between 0 and maximum marks.');
            }

            $percentage = $examination->max_marks > 0 ? ($obtainedMarks / $examination->max_marks) * 100 : 0;
            $scale = GradeScale::query()
                ->where('min_percentage', '<=', $percentage)
                ->where('max_percentage', '>=', $percentage)
                ->first();

            $grade = $scale?->grade_letter;
            $passingMarks = $examination->passing_marks ?? ($examination->max_marks * 0.4);
            $resultStatus = $scale ? ($scale->is_passing ? 'pass' : 'fail') : ($obtainedMarks >= $passingMarks ? 'pass' : 'fail');
        }

        return ExamResult::updateOrCreate(
            ['examination_id' => $examination->id, 'student_id' => $studentId],
            [
                'obtained_marks' => $obtainedMarks,
                'grade' => $grade,
                'result_status' => $resultStatus,
                'remarks' => $remarks,
                'entered_by' => $actor->id,
            ]
        );
    }

    public function publish(Examination $examination, User $admin): Examination
    {
        $old = ['status' => $examination->status?->value];

        $examination->update([
            'status' => ExamStatus::Published,
            'verified_by' => $examination->verified_by ?? $admin->id,
            'published_by' => $admin->id,
            'published_at' => now(),
        ]);

        AuditLogger::log('examination_published', $examination, $old, ['status' => ExamStatus::Published->value]);

        $examination->results()->with('student.user')->each(function (ExamResult $result) use ($examination): void {
            $result->student?->user?->notify(new ExamResultsPublishedNotification($examination));
        });

        return $examination;
    }
}
