<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['school_id' => 'ADM001'],
            [
                'name' => 'Test Admin',
                'email' => 'admin@school.local',
                'password' => 'password',
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'must_change_password' => false,
                'two_factor_enabled' => false,
            ]
        );
    }
}
