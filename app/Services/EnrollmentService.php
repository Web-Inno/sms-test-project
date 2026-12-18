<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Jobs\GrantDriveVideoAccessJob;
use App\Jobs\RevokeDriveVideoAccessJob;
use App\Jobs\SyncClassroomRosterJob;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use App\Notifications\EnrollmentConfirmedNotification;
use DomainException;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    private const ACTIVE_STATUSES = [
        EnrollmentStatus::Pending,
        EnrollmentStatus::Confirmed,
        EnrollmentStatus::Waitlisted,
        EnrollmentStatus::Completed,
    ];

    private const APPROVABLE_STATUSES = [
        EnrollmentStatus::Pending,
        EnrollmentStatus::Waitlisted,
    ];

    private const REJECTABLE_STATUSES = [
        EnrollmentStatus::Pending,
        EnrollmentStatus::Waitlisted,
    ];

    private const WITHDRAWABLE_STATUSES = [
        EnrollmentStatus::Pending,
        EnrollmentStatus::Confirmed,
        EnrollmentStatus::Waitlisted,
    ];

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

            $student = Student::query()->with('user')->lockForUpdate()->findOrFail($student->id);
            $this->assertStudentEligible($student);

            $existing = Enrollment::query()
                ->where('student_id', $student->id)
                ->where('class_section_id', $section->id)
                ->lockForUpdate()
                ->first();

            if ($existing && in_array($existing->status, self::ACTIVE_STATUSES, true)) {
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
                    'approved_by' => null,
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
            $enrollment = Enrollment::query()->with('student.user')->lockForUpdate()->findOrFail($enrollment->id);

            $this->assertStatusIn($enrollment, self::APPROVABLE_STATUSES, 'Only pending or waitlisted enrollments can be approved.');
            $this->assertCanConfirm($enrollment, $section, enforceWindow: true, checkCapacity: true);

            $old = ['status' => $enrollment->status->value];
            $enrollment->update([
                'status' => EnrollmentStatus::Confirmed,
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ]);

            AuditLogger::log('enrollment_approved', $enrollment, $old, ['status' => EnrollmentStatus::Confirmed->value]);
            $this->dispatchActivationJobs($enrollment);

            return $enrollment;
        });
    }

    public function reject(Enrollment $enrollment, User $admin, ?string $reason = null): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $admin, $reason): Enrollment {
            $section = ClassSection::query()->lockForUpdate()->findOrFail($enrollment->class_section_id);
            $enrollment = Enrollment::query()->with('student.user')->lockForUpdate()->findOrFail($enrollment->id);

            $this->assertStatusIn($enrollment, self::REJECTABLE_STATUSES, 'Only pending or waitlisted enrollments can be rejected.');

            $old = ['status' => $enrollment->status->value];
            $enrollment->update([
                'status' => EnrollmentStatus::Rejected,
                'approved_by' => $admin->id,
                'approved_at' => null,
                'rejection_reason' => $reason,
            ]);

            AuditLogger::log('enrollment_rejected', $enrollment, $old, ['status' => EnrollmentStatus::Rejected->value], $reason);
            $this->revokeAccess($enrollment);

            if ($old['status'] === EnrollmentStatus::Confirmed->value) {
                $this->promoteWaitlisted($section, $admin);
            }

            return $enrollment;
        });
    }

    public function withdraw(Enrollment $enrollment, ?string $reason = null, ?User $actor = null): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $reason, $actor): Enrollment {
            $section = ClassSection::query()->lockForUpdate()->findOrFail($enrollment->class_section_id);
            $enrollment = Enrollment::query()->with('student.user')->lockForUpdate()->findOrFail($enrollment->id);

            $this->assertStatusIn($enrollment, self::WITHDRAWABLE_STATUSES, 'This enrollment cannot be withdrawn in its current state.');

            $old = ['status' => $enrollment->status->value];
            $enrollment->update([
                'status' => EnrollmentStatus::Withdrawn,
                'rejection_reason' => $reason,
            ]);

            AuditLogger::log('enrollment_withdrawn', $enrollment, $old, ['status' => EnrollmentStatus::Withdrawn->value], $reason);
            $this->revokeAccess($enrollment);

            if ($old['status'] === EnrollmentStatus::Confirmed->value) {
                $this->promoteWaitlisted($section, $actor);
            }

            return $enrollment;
        });
    }

    public function complete(Enrollment $enrollment, ?User $actor = null): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $actor): Enrollment {
            $enrollment = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);

            $this->assertStatusIn($enrollment, [EnrollmentStatus::Confirmed], 'Only confirmed enrollments can be marked completed.');

            $old = ['status' => $enrollment->status->value];
            $enrollment->update(['status' => EnrollmentStatus::Completed]);

            AuditLogger::log('enrollment_completed', $enrollment, $old, ['status' => EnrollmentStatus::Completed->value], null);

            return $enrollment;
        });
    }

    /**
     * Mark confirmed enrollments whose batch has ended as completed.
     */
    public function completeEligible(?User $actor = null): int
    {
        $completed = 0;

        Enrollment::query()
            ->where('status', EnrollmentStatus::Confirmed)
            ->whereHas('classSection.courseOffering.batch', function ($query): void {
                $query->whereNotNull('end_date')->whereDate('end_date', '<', today());
            })
            ->each(function (Enrollment $enrollment) use ($actor, &$completed): void {
                try {
                    $this->complete($enrollment, $actor);
                    $completed++;
                } catch (DomainException) {
                    // The enrollment changed state concurrently; skip it.
                }
            });

        return $completed;
    }

    public function promoteWaitlisted(ClassSection $section, ?User $actor = null): ?Enrollment
    {
        return DB::transaction(function () use ($section, $actor): ?Enrollment {
            $section = ClassSection::query()->lockForUpdate()->findOrFail($section->id);

            $confirmedCount = Enrollment::query()
                ->where('class_section_id', $section->id)
                ->where('status', EnrollmentStatus::Confirmed)
                ->count();

            if ($confirmedCount >= $section->capacity) {
                return null;
            }

            $candidates = Enrollment::query()
                ->where('class_section_id', $section->id)
                ->where('status', EnrollmentStatus::Waitlisted)
                ->orderBy('created_at')
                ->orderBy('id')
                ->with('student.user')
                ->lockForUpdate()
                ->get();

            foreach ($candidates as $candidate) {
                try {
                    // The enrollment window only applies to fresh requests; an
                    // existing waitlisted student is promoted on capacity opening.
                    $this->assertCanConfirm($candidate, $section, enforceWindow: false, checkCapacity: true);
                } catch (DomainException) {
                    continue;
                }

                $old = ['status' => $candidate->status->value];
                $candidate->update([
                    'status' => EnrollmentStatus::Confirmed,
                    'approved_by' => $actor?->id,
                    'approved_at' => now(),
                    'rejection_reason' => null,
                ]);

                AuditLogger::log('enrollment_promoted_from_waitlist', $candidate, $old, ['status' => EnrollmentStatus::Confirmed->value]);
                $this->dispatchActivationJobs($candidate);

                return $candidate;
            }

            return null;
        });
    }

    /**
     * @param  array<int, int>  $prerequisiteCourseIds
     */
    public function ensurePrerequisitesCompleted(Student $student, array $prerequisiteCourseIds): void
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

    /**
     * @param  array<int, EnrollmentStatus>  $allowed
     */
    private function assertStatusIn(Enrollment $enrollment, array $allowed, string $message): void
    {
        if (! in_array($enrollment->status, $allowed, true)) {
            throw new DomainException($message);
        }
    }

    private function assertStudentEligible(Student $student): void
    {
        $student->loadMissing('user');

        if ($student->academic_status !== 'active' || ! $student->user?->isActive()) {
            throw new DomainException('Only active students can enroll in classes.');
        }
    }

    private function assertCanConfirm(Enrollment $enrollment, ClassSection $section, bool $enforceWindow, bool $checkCapacity): void
    {
        $enrollment->loadMissing('student.user');
        $student = $enrollment->student;

        if (! $section->is_active) {
            throw new DomainException('This class section is no longer active.');
        }

        $section->loadMissing('courseOffering.course.prerequisites', 'timetableEntries');

        if ($enforceWindow && ! $section->courseOffering->isEnrollmentOpen()) {
            throw new DomainException('Enrollment is currently closed for this class section.');
        }

        if (! $student) {
            throw new DomainException('Enrollment is missing a student profile.');
        }

        $this->assertStudentEligible($student);
        $this->ensurePrerequisitesCompleted($student, $section->courseOffering->course->prerequisites->pluck('id')->all());

        $duplicate = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('class_section_id', $section->id)
            ->whereKeyNot($enrollment->id)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->exists();

        if ($duplicate) {
            throw new DomainException('The student already has an active enrollment for this section.');
        }

        $this->ensureNoTimetableConflict($student, $section);

        if ($checkCapacity) {
            $confirmedCount = Enrollment::query()
                ->where('class_section_id', $section->id)
                ->where('status', EnrollmentStatus::Confirmed)
                ->whereKeyNot($enrollment->id)
                ->count();

            if ($confirmedCount >= $section->capacity) {
                throw new DomainException('Section capacity is already full.');
            }
        }
    }

    private function ensureNoTimetableConflict(Student $student, ClassSection $targetSection): void
    {
        $targetSection->loadMissing('timetableEntries');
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
                ->whereDate('effective_from', '<=', $entry->effective_until)
                ->whereDate('effective_until', '>=', $entry->effective_from)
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

    private function revokeAccess(Enrollment $enrollment): void
    {
        SyncClassroomRosterJob::dispatch($enrollment->class_section_id);
        RevokeDriveVideoAccessJob::dispatch($enrollment->student_id, $enrollment->class_section_id);
    }
}
