<?php

namespace App\Policies;

use App\Enums\EnrollmentStatus;
use App\Enums\UserRole;
use App\Models\ClassSection;
use App\Models\User;

class ClassSectionPolicy
{
    public function view(User $user, ClassSection $section): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        if ($user->role === UserRole::Teacher && $user->teacher) {
            return $section->teachingAssignments()
                ->where('teacher_id', $user->teacher->id)
                ->exists();
        }

        if ($user->role === UserRole::Student && $user->student) {
            return $section->enrollments()
                ->where('student_id', $user->student->id)
                ->where('status', EnrollmentStatus::Confirmed)
                ->exists();
        }

        return false;
    }

    public function manageAttendance(User $user, ClassSection $section): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return $user->role === UserRole::Teacher
            && $user->teacher
            && $section->teachingAssignments()->where('teacher_id', $user->teacher->id)->exists();
    }
}
