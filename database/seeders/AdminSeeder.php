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
        $user = User::firstOrNew(['school_id' => 'ADM001']);

        $user->fill([
            'name' => 'Test Admin',
            'email' => 'admin@school.local',
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
            'must_change_password' => false,
        ]);

        if (! $user->exists) {
            $user->password = 'password';
            $user->two_factor_enabled = false;
        }

        $user->save();
    }
}
