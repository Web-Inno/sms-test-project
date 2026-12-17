<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['school_id' => 'TCH001'],
            [
                'name' => 'Test Teacher',
                'email' => 'teacher@school.local',
                'password' => 'password',
                'role' => UserRole::Teacher,
                'status' => UserStatus::Active,
                'must_change_password' => false,
                'two_factor_enabled' => false,
            ]
        );

        Teacher::firstOrCreate(
            ['teacher_code' => 'TCH001'],
            [
                'user_id' => $user->id,
                'google_email' => 'teacher001@school.local',
                'qualifications' => 'M.Sc. in Computer Science',
                'specialization' => 'Web Development',
                'bio' => 'Senior instructor for full-stack web engineering.',
                'hire_date' => now()->subYears(2)->toDateString(),
                'employment_status' => 'active',
                'is_public' => true,
            ]
        );
    }
}
