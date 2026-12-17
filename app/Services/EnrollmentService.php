<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Jobs\GrantDriveVideoAccessJob;
use App\Jobs\RevokeDriveVideoAccessJob;
use App\Jobs\SyncClassroomRosterJob;
use App\Notifications\EnrollmentConfirmedNotification;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function enroll(Student $student, ClassSection $section): Enrollment
    {
        return DB::transaction(function () use ($student, $section): Enrollment {
            $section = ClassSection::query()
                ->with(['courseOffering.course.prerequisites', 'timetableEntries'])
                ->lockForUpdate()
                ->findOrFail($section->id);

            $offering = $section->courseOffering;

            if (! $section->is_active || ! $offering->isEnrollmentOpen()) {
                throw new DomainException('Enrollment is currently closed for this class section.');
            }

            if ($student->academic_status !== 'active' || ! $student->user->isActive()) {
                throw new DomainException('Only active students can enroll in classes.');
            }

            $existing = Enrollment::query()
                ->where('student_id', $student->id)
                ->where('class_section_id', $section->id)
                ->first();

            if ($existing && in_array($existing->status, [
                EnrollmentStatus::Pending,
                EnrollmentStatus::Confirmed,
                EnrollmentStatus::Waitlisted,
                EnrollmentStatus::Completed,
            ], true)) {
                throw new DomainException('You are already enrolled or have an active request for this section.');
            }

            $this->ensurePrerequisitesCompleted($student, $offering->course->prerequisites->pluck('id')->all());
            $this->ensureNoTimetableConflict($student, $section);

            $confirmedCount = Enrollment::query()
                ->where('class_section_id', $section->id)
                ->where('status', EnrollmentStatus::Confirmed)
                ->count();

            if ($confirmedCount >= $section->capacity) {
                $status = EnrollmentStatus::Waitlisted;
            } else {
                $status = $offering->approval_mode === 'admin'
                    ? EnrollmentStatus::Pending
                    : EnrollmentStatus::Confirmed;
            }

            $enrollment = Enrollment::updateOrCreate(
                ['student_id' => $student->id, 'class_section_id' => $section->id],
                [
                    'status' => $status,
                    'enrolled_at' => now(),
                    'approved_at' => $status === EnrollmentStatus::Confirmed ? now() : null,
                    'rejection_reason' => null,
                ]
            );

            AuditLogger::log('enrollment_requested', $enrollment, null, ['status' => $status->value]);

            if ($status === EnrollmentStatus::Confirmed) {
                $this->dispatchActivationJobs($enrollment);
            }

            return $enrollment;
        });
    }

    public function approve(Enrollment $enrollment, User $admin): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $admin): Enrollment {
            $section = ClassSection::query()->lockForUpdate()->findOrFail($enrollment->class_section_id);
            $confirmedCount = $section->enrollments()->where('status', EnrollmentStatus::Confirmed)->count();

            if ($confirmedCount >= $section->capacity) {
                throw new DomainException('Section capacity is already full.');
            }

            $old = ['status' => $enrollment->status->value];
            $enrollment->update([
                'status' => EnrollmentStatus::Confirmed,
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            AuditLogger::log('enrollment_approved', $enrollment, $old, ['status' => EnrollmentStatus::Confirmed->value]);
            $this->dispatchActivationJobs($enrollment);

            return $enrollment;
        });
    }

    public function withdraw(Enrollment $enrollment, ?string $reason = null): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $reason): Enrollment {
            $old = ['status' => $enrollment->status->value];

            $enrollment->update([
                'status' => EnrollmentStatus::Withdrawn,
                'rejection_reason' => $reason,
            ]);

            AuditLogger::log('enrollment_withdrawn', $enrollment, $old, ['status' => EnrollmentStatus::Withdrawn->value], $reason);

            SyncClassroomRosterJob::dispatch($enrollment->class_section_id);
            RevokeDriveVideoAccessJob::dispatch($enrollment->student_id, $enrollment->class_section_id);

            if ($old['status'] === EnrollmentStatus::Confirmed->value) {
                $section = ClassSection::with('courseOffering')->lockForUpdate()->find($enrollment->class_section_id);
                if ($section && $section->courseOffering->approval_mode === 'auto') {
                    $confirmedCount = $section->enrollments()->where('status', EnrollmentStatus::Confirmed)->count();
                    if ($confirmedCount < $section->capacity) {
                        $nextWaitlisted = Enrollment::where('class_section_id', $section->id)
                            ->where('status', EnrollmentStatus::Waitlisted)
                            ->orderBy('created_at')
                            ->lockForUpdate()
                            ->first();

                        if ($nextWaitlisted) {
                            $nextWaitlisted->update([
                                'status' => EnrollmentStatus::Confirmed,
                                'approved_at' => now(),
                            ]);
                            AuditLogger::log('enrollment_promoted_from_waitlist', $nextWaitlisted);
                            $this->dispatchActivationJobs($nextWaitlisted);
                        }
                    }
                }
            }

            return $enrollment;
        });
    }

    private function ensurePrerequisitesCompleted(Student $student, array $prerequisiteCourseIds): void
    {
        if ($prerequisiteCourseIds === []) {
            return;
        }

        $completedCourseIds = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('status', EnrollmentStatus::Completed)
            ->join('class_sections', 'class_sections.id', '=', 'enrollments.class_section_id')
            ->join('course_offerings', 'course_offerings.id', '=', 'class_sections.course_offering_id')
            ->pluck('course_offerings.course_id')
            ->all();

        $missing = array_diff($prerequisiteCourseIds, $completedCourseIds);
        if ($missing !== []) {
            throw new DomainException('Required prerequisite courses have not been completed.');
        }
    }

    private function ensureNoTimetableConflict(Student $student, ClassSection $targetSection): void
    {
        $targetEntries = $targetSection->timetableEntries;
        if ($targetEntries->isEmpty()) {
            return;
        }

        $enrolledSectionIds = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('status', EnrollmentStatus::Confirmed)
            ->pluck('class_section_id');

        if ($enrolledSectionIds->isEmpty()) {
            return;
        }

        foreach ($targetEntries as $entry) {
            $conflict = \App\Models\TimetableEntry::query()
                ->whereIn('class_section_id', $enrolledSectionIds)
                ->where('day_of_week', $entry->day_of_week)
                ->where('effective_from', '<=', $entry->effective_until)
                ->where('effective_until', '>=', $entry->effective_from)
                ->where('start_time', '<', $entry->end_time)
                ->where('end_time', '>', $entry->start_time)
                ->exists();

            if ($conflict) {
                throw new DomainException('This section conflicts with your existing timetable.');
            }
        }
    }

    private function dispatchActivationJobs(Enrollment $enrollment): void
    {
        SyncClassroomRosterJob::dispatch($enrollment->class_section_id);
        GrantDriveVideoAccessJob::dispatch($enrollment->student_id, $enrollment->class_section_id);
        $enrollment->student?->user?->notify(new EnrollmentConfirmedNotification($enrollment));
    }
}
