<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Models\Enrollment;
use App\Models\Examination;
use App\Models\ExamResult;
use App\Models\User;
use App\Notifications\ExamResultsPublishedNotification;
use DomainException;
use Illuminate\Support\Facades\DB;

class ExamGradingService
{
    public function __construct(private readonly GradeScaleService $gradeScales) {}

    public function recordResult(Examination $examination, int $studentId, ?float $obtainedMarks, bool $isAbsent, User $actor, ?string $remarks = null): ExamResult
    {
        $this->assertMarksEditable($examination);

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
            $scale = $this->gradeScales->resolve($percentage);

            $grade = $scale?->grade_letter;
            // Pass/fail is determined by the examination's own passing marks,
            // independently of a grade scale's advisory is_passing flag.
            $resultStatus = $obtainedMarks >= $this->passingMarks($examination) ? 'pass' : 'fail';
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

    public function submitForReview(Examination $examination, User $actor): Examination
    {
        if ($examination->status === ExamStatus::Submitted) {
            return $examination;
        }

        if ($examination->status !== ExamStatus::Draft) {
            throw new DomainException('Only draft examinations can be submitted for review.');
        }

        $old = ['status' => $examination->status->value];
        $examination->update(['status' => ExamStatus::Submitted]);

        AuditLogger::log('examination_submitted', $examination, $old, ['status' => ExamStatus::Submitted->value]);

        return $examination;
    }

    /**
     * Publishing is only valid from the Submitted state and is idempotent: a
     * repeated publish request produces no extra audit rows or notifications.
     */
    public function publish(Examination $examination, User $admin): Examination
    {
        $examination->refresh();

        if ($examination->status === ExamStatus::Published) {
            return $examination;
        }

        if ($examination->status !== ExamStatus::Submitted) {
            throw new DomainException('Only submitted examinations can be published.');
        }

        $old = ['status' => $examination->status->value];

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

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateExamination(Examination $examination, array $data, User $actor, bool $recalculateResults = false): Examination
    {
        $effectiveMax = array_key_exists('max_marks', $data) ? (float) $data['max_marks'] : (float) $examination->max_marks;
        $effectivePassing = array_key_exists('passing_marks', $data)
            ? ($data['passing_marks'] !== null ? (float) $data['passing_marks'] : null)
            : ($examination->passing_marks !== null ? (float) $examination->passing_marks : null);

        if ($effectivePassing !== null && $effectivePassing > $effectiveMax) {
            throw new DomainException('Passing marks cannot exceed maximum marks.');
        }

        $marksChanged = $this->marksChanged($examination, $data);

        if ($marksChanged) {
            $this->assertMarksEditable($examination);
        }

        if ($marksChanged && $examination->results()->exists() && ! $recalculateResults) {
            throw new DomainException('Maximum or passing marks cannot change while results exist unless results are recalculated through the explicit recalculation workflow.');
        }

        $old = $examination->only(['title', 'exam_type', 'exam_date', 'max_marks', 'passing_marks']);

        DB::transaction(function () use ($examination, $data, $actor, $marksChanged, $recalculateResults, $old): void {
            $examination->update($data);

            if ($marksChanged && $recalculateResults) {
                $this->recalculateResults($examination, $actor);
            }

            AuditLogger::log('examination_updated', $examination, $old, $examination->only(array_keys($old)));
        });

        return $examination->refresh();
    }

    public function assertBatchMatchesSection(int $classSectionId, int $batchId): void
    {
        $offeringBatchId = DB::table('class_sections')
            ->join('course_offerings', 'course_offerings.id', '=', 'class_sections.course_offering_id')
            ->where('class_sections.id', $classSectionId)
            ->value('course_offerings.batch_id');

        if ($offeringBatchId === null || (int) $offeringBatchId !== $batchId) {
            throw new DomainException('The examination batch must match the class section course offering batch.');
        }
    }

    private function assertMarksEditable(Examination $examination): void
    {
        if ($examination->status === ExamStatus::Published) {
            throw new DomainException('Published examination results are immutable.');
        }

        if (! in_array($examination->status, [ExamStatus::Draft, ExamStatus::Submitted], true)) {
            throw new DomainException('Marks can only be edited while an examination is draft or submitted.');
        }
    }

    private function passingMarks(Examination $examination): float
    {
        // Documented fallback: when passing_marks is not configured, 40% of the
        // examination's maximum marks is required to pass.
        return (float) ($examination->passing_marks ?? ($examination->max_marks * 0.4));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function marksChanged(Examination $examination, array $data): bool
    {
        foreach (['max_marks', 'passing_marks'] as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            $current = $examination->{$field};
            $new = $data[$field];

            if ($current === null && $new === null) {
                continue;
            }

            if ($current === null || $new === null || (float) $current !== (float) $new) {
                return true;
            }
        }

        return false;
    }

    private function recalculateResults(Examination $examination, User $actor): void
    {
        $examination->results()->each(function (ExamResult $result) use ($examination, $actor): void {
            if ($result->result_status === 'absent') {
                return;
            }

            if ($result->obtained_marks === null) {
                return;
            }

            $obtained = min((float) $result->obtained_marks, (float) $examination->max_marks);
            $percentage = $examination->max_marks > 0 ? ($obtained / $examination->max_marks) * 100 : 0;
            $scale = $this->gradeScales->resolve($percentage);

            $result->update([
                'obtained_marks' => $obtained,
                'grade' => $scale?->grade_letter,
                'result_status' => $obtained >= $this->passingMarks($examination) ? 'pass' : 'fail',
                'verified_by' => $actor->id,
            ]);
        });
    }
}
