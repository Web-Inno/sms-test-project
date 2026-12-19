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
        $user = User::firstOrNew(['school_id' => 'TCH001']);

        $user->fill([
            'name' => 'Test Teacher',
            'email' => 'teacher@school.local',
            'role' => UserRole::Teacher,
            'status' => UserStatus::Active,
            'must_change_password' => false,
        ]);

        if (! $user->exists) {
            $user->password = 'password';
            $user->two_factor_enabled = false;
        }

        $user->save();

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
