<?php

namespace App\Policies;

use App\Enums\ExamStatus;
use App\Enums\UserRole;
use App\Models\ExamResult;
use App\Models\User;

class ExamResultPolicy
{
    public function view(User $user, ExamResult $result): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        if ($user->role === UserRole::Teacher && $user->teacher) {
            return $result->examination->classSection->teachingAssignments()
                ->where('teacher_id', $user->teacher->id)
                ->exists();
        }

        return $user->role === UserRole::Student
            && $user->student
            && $result->student_id === $user->student->id
            && $result->examination->status === ExamStatus::Published;
    }
}
