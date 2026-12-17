<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Examination;
use App\Models\User;

class ExaminationPolicy
{
    public function submitMarks(User $user, Examination $examination): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return $user->role === UserRole::Teacher
            && $user->teacher
            && $examination->classSection->teachingAssignments()
                ->where('teacher_id', $user->teacher->id)
                ->exists();
    }

    public function verifyOrPublish(User $user): bool
    {
        return $user->role === UserRole::Admin;
    }
}
