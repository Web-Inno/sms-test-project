<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Teacher = 'teacher';
    case Student = 'student';

    public function dashboardRouteName(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Teacher => 'teacher.dashboard',
            self::Student => 'student.dashboard',
        };
    }

    public function portalPrefix(): string
    {
        return match ($this) {
            self::Admin => 'admin',
            self::Teacher => 'teacher',
            self::Student => 'student',
        };
    }
}
