<?php

namespace App\Services;

use App\Enums\SessionStatus;
use App\Enums\UserStatus;
use App\Models\ClassSession;
use App\Models\Teacher;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class TeacherOffboardingService
{
    /**
     * A teacher with future sessions or active teaching assignments must be
     * reassigned before offboarding so they cannot remain an active instructor.
     */
    public function assertCanDeactivate(Teacher $teacher): void
    {
        $hasAssignments = $teacher->teachingAssignments()->exists();

        $hasFutureSessions = ClassSession::query()
            ->where('teacher_id', $teacher->id)
            ->whereDate('session_date', '>=', today())
            ->where('status', '!=', SessionStatus::Cancelled)
            ->exists();

        if ($hasAssignments || $hasFutureSessions) {
            throw new DomainException('Reassign this teacher\'s teaching assignments and future sessions before deactivating the account.');
        }
    }

    public function deactivate(Teacher $teacher, ?User $actor = null, string $employmentStatus = 'terminated', ?string $reason = null): Teacher
    {
        return DB::transaction(function () use ($teacher, $actor, $employmentStatus, $reason): Teacher {
            $teacher = Teacher::query()->with('user')->lockForUpdate()->findOrFail($teacher->id);

            $this->assertCanDeactivate($teacher);

            $teacher->user?->update(['status' => UserStatus::Inactive]);
            $teacher->update(['employment_status' => $employmentStatus]);

            AuditLogger::log('teacher_offboarded', $teacher, null, [
                'employment_status' => $employmentStatus,
            ], $reason);

            return $teacher;
        });
    }
}
