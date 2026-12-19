<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\StudentSeeder;
use Database\Seeders\TeacherSeeder;
use Illuminate\Support\Facades\Hash;

function seedDemoAccounts(object $test): void
{
    $test->seed(AdminSeeder::class);
    $test->seed(TeacherSeeder::class);
    $test->seed(StudentSeeder::class);
}

function demoAccountDefinitions(): array
{
    return [
        'ADM001' => ['role' => UserRole::Admin, 'email' => 'admin@school.local', 'name' => 'Test Admin'],
        'TCH001' => ['role' => UserRole::Teacher, 'email' => 'teacher@school.local', 'name' => 'Test Teacher'],
        'STU001' => ['role' => UserRole::Student, 'email' => 'student@school.local', 'name' => 'Test Student'],
    ];
}

it('creates the expected demo accounts and profiles', function () {
    seedDemoAccounts($this);

    foreach (demoAccountDefinitions() as $schoolId => $definition) {
        $user = User::where('school_id', $schoolId)->first();

        expect($user)->not->toBeNull()
            ->and($user->email)->toBe($definition['email'])
            ->and($user->name)->toBe($definition['name'])
            ->and($user->role)->toBe($definition['role'])
            ->and($user->status)->toBe(UserStatus::Active)
            ->and($user->must_change_password)->toBeFalse();

        expect(Hash::check('password', $user->password))->toBeTrue();
    }

    expect(Teacher::where('teacher_code', 'TCH001')->whereHas('user', fn ($query) => $query->where('school_id', 'TCH001'))->exists())->toBeTrue();
    expect(Student::where('student_code', 'STU001')->whereHas('user', fn ($query) => $query->where('school_id', 'STU001'))->exists())->toBeTrue();
});

it('repairs existing demo accounts when rerun without resetting passwords or touching unrelated accounts', function () {
    seedDemoAccounts($this);

    $customPasswords = [];

    foreach (demoAccountDefinitions() as $schoolId => $definition) {
        $user = User::where('school_id', $schoolId)->firstOrFail();
        $customPasswords[$schoolId] = 'custom-'.$definition['role']->value.'-password';

        $user->forceFill([
            'name' => 'Broken '.$definition['role']->value,
            'email' => 'broken-'.$definition['role']->value.'@example.test',
            'role' => $definition['role'] === UserRole::Admin ? UserRole::Student : UserRole::Admin,
            'status' => UserStatus::Inactive,
            'must_change_password' => true,
            'password' => $customPasswords[$schoolId],
        ])->save();
    }

    $unrelated = User::factory()->create([
        'school_id' => 'EXT999',
        'name' => 'Unrelated Account',
        'email' => 'unrelated@example.test',
        'role' => UserRole::Teacher,
        'status' => UserStatus::Inactive,
        'must_change_password' => true,
        'password' => 'unrelated-password',
    ]);
    $unrelatedPasswordHash = $unrelated->fresh()->password;

    seedDemoAccounts($this);

    foreach (demoAccountDefinitions() as $schoolId => $definition) {
        $user = User::where('school_id', $schoolId)->firstOrFail();

        expect($user->email)->toBe($definition['email'])
            ->and($user->name)->toBe($definition['name'])
            ->and($user->role)->toBe($definition['role'])
            ->and($user->status)->toBe(UserStatus::Active)
            ->and($user->must_change_password)->toBeFalse();

        expect(Hash::check($customPasswords[$schoolId], $user->password))->toBeTrue();
        expect(Hash::check('password', $user->password))->toBeFalse();
    }

    $unrelated->refresh();

    expect($unrelated->email)->toBe('unrelated@example.test')
        ->and($unrelated->name)->toBe('Unrelated Account')
        ->and($unrelated->role)->toBe(UserRole::Teacher)
        ->and($unrelated->status)->toBe(UserStatus::Inactive)
        ->and($unrelated->must_change_password)->toBeTrue()
        ->and($unrelated->password)->toBe($unrelatedPasswordHash);
});
