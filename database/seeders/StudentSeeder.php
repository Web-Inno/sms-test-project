<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Batch;
use App\Models\Level;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $level = Level::where('code', 'LVL-1')->first();
        $batch = Batch::where('code', 'B2027')->first();

        $user = User::firstOrCreate(
            ['school_id' => 'STU001'],
            [
                'name' => 'Test Student',
                'email' => 'student@school.local',
                'password' => 'password',
                'role' => UserRole::Student,
                'status' => UserStatus::Active,
                'must_change_password' => false,
                'two_factor_enabled' => false,
            ]
        );

        Student::firstOrCreate(
            ['student_code' => 'STU001'],
            [
                'user_id' => $user->id,
                'level_id' => $level?->id,
                'batch_id' => $batch?->id,
                'google_email' => 'student001@school.local',
                'admission_date' => now()->toDateString(),
                'academic_status' => 'active',
            ]
        );
    }
}
