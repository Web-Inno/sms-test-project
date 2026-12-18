<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\Student;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class StudentOffboardingService
{
    public function __construct(private readonly EnrollmentService $enrollments) {}

    /**
     * Safely withdraw all active enrollments and deactivate the account while
     * preserving referential integrity and audit history.
     */
    public function deactivate(Student $student, ?User $actor = null, string $academicStatus = 'withdrawn', ?string $reason = null): Student
    {
        return DB::transaction(function () use ($student, $actor, $academicStatus, $reason): Student {
            $student = Student::query()->with('user')->lockForUpdate()->findOrFail($student->id);

            $activeEnrollments = $student->enrollments()
                ->whereIn('status', [
                    EnrollmentStatus::Pending,
                    EnrollmentStatus::Confirmed,
                    EnrollmentStatus::Waitlisted,
                ])
                ->get();

            foreach ($activeEnrollments as $enrollment) {
                try {
                    $this->enrollments->withdraw($enrollment, $reason ?? 'Student account deactivated', $actor);
                } catch (DomainException) {
                    // The enrollment changed state concurrently; leave it intact.
                }
            }

            $student->user?->update(['status' => \App\Enums\UserStatus::Inactive]);
            $student->update(['academic_status' => $academicStatus]);

            AuditLogger::log('student_offboarded', $student, null, [
                'academic_status' => $academicStatus,
                'withdrawn_enrollments' => $activeEnrollments->count(),
            ], $reason);

            return $student;
        });
    }
}
