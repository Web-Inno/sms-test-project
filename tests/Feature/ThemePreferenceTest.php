<?php

use App\Enums\UserRole;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;

function themeTestPortalUser(UserRole $role, array $userAttributes = []): User
{
    $user = User::factory()->create(array_merge([
        'role' => $role,
        'must_change_password' => false,
        'status' => 'active',
    ], $userAttributes));

    if ($role === UserRole::Student) {
        Student::create([
            'user_id' => $user->id,
            'student_code' => $user->school_id,
            'google_email' => $user->email,
            'admission_date' => today()->toDateString(),
        ]);
    }

    if ($role === UserRole::Teacher) {
        Teacher::create([
            'user_id' => $user->id,
            'teacher_code' => $user->school_id,
            'hire_date' => today()->toDateString(),
            'employment_status' => 'active',
        ]);
    }

    return $user;
}

function themeTestStudent(array $userAttributes = []): User
{
    return themeTestPortalUser(UserRole::Student, $userAttributes);
}

it('requires authentication to update a theme preference', function () {
    $this->patchJson(route('preferences.theme.update'), ['theme' => 'dark'])
        ->assertUnauthorized();
});

it('validates theme preferences', function () {
    $user = themeTestStudent();

    $this->actingAs($user)
        ->patchJson(route('preferences.theme.update'), ['theme' => 'neon'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('theme');

    $this->actingAs($user)
        ->patchJson(route('preferences.theme.update'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('theme');

    expect($user->fresh()->theme_preference)->toBe('system');
});

it('updates only the authenticated user theme preference', function () {
    $user = themeTestStudent();
    $otherUser = themeTestStudent();

    $this->actingAs($user)
        ->patchJson(route('preferences.theme.update'), ['theme' => 'dark'])
        ->assertOk()
        ->assertJson(['theme' => 'dark']);

    expect($user->fresh()->theme_preference)->toBe('dark')
        ->and($otherUser->fresh()->theme_preference)->toBe('system');
});

it('persists and renders the latest theme after navigation for each role portal', function (string $role, string $routeName) {
    $user = themeTestPortalUser(UserRole::from($role));

    $this->actingAs($user)
        ->patchJson(route('preferences.theme.update'), ['theme' => 'dark'])
        ->assertOk()
        ->assertJson(['theme' => 'dark']);

    $this->actingAs($user->fresh())
        ->get(route($routeName))
        ->assertOk()
        ->assertSee('data-theme-preference="dark"', false)
        ->assertSee('class="dark"', false);

    $this->actingAs($user->fresh())
        ->patchJson(route('preferences.theme.update'), ['theme' => 'light'])
        ->assertOk()
        ->assertJson(['theme' => 'light']);

    $this->actingAs($user->fresh())
        ->get(route($routeName))
        ->assertOk()
        ->assertSee('data-theme-preference="light"', false)
        ->assertDontSee('class="dark"', false);
})->with([
    'admin' => ['admin', 'admin.dashboard'],
    'student' => ['student', 'student.dashboard'],
    'teacher' => ['teacher', 'teacher.dashboard'],
]);

it('redirects back after a browser theme preference update', function () {
    $user = themeTestStudent();

    $this->actingAs($user)
        ->from(route('student.dashboard'))
        ->patch(route('preferences.theme.update'), ['theme' => 'light'])
        ->assertRedirect(route('student.dashboard'));

    expect($user->fresh()->theme_preference)->toBe('light');
});

it('blocks inactive users from updating a theme preference', function () {
    $user = themeTestStudent(['status' => 'inactive']);

    $this->actingAs($user)
        ->patch(route('preferences.theme.update'), ['theme' => 'dark'])
        ->assertRedirect(route('login'));

    expect($user->fresh()->theme_preference)->toBe('system');
});

it('renders the authenticated portal theme state and toggle', function () {
    $user = themeTestStudent(['theme_preference' => 'dark']);

    $this->actingAs($user)
        ->get(route('student.dashboard'))
        ->assertOk()
        ->assertSee('data-theme-portal="student"', false)
        ->assertSee('data-theme-preference="dark"', false)
        ->assertSee('class="dark"', false)
        ->assertSee('root.dataset.themeUpdateUrl', false)
        ->assertSee(json_encode(route('preferences.theme.update')), false)
        ->assertSee('role="group"', false)
        ->assertSee('aria-label="Color theme"', false)
        ->assertSee('aria-pressed="true"', false)
        ->assertSee('data-theme-status', false)
        ->assertSee('role="status"', false)
        ->assertSee('aria-live="polite"', false)
        ->assertSee('data-theme-choice="light"', false)
        ->assertSee('data-theme-choice="dark"', false)
        ->assertSee('data-theme-choice="system"', false);
});

it('renders the admin layout theme state and toggle', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Admin,
        'must_change_password' => false,
        'theme_preference' => 'light',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('data-theme-portal="admin"', false)
        ->assertSee('data-theme-preference="light"', false)
        ->assertDontSee('class="dark"', false)
        ->assertSee('root.dataset.themeUpdateUrl', false)
        ->assertSee('data-theme-choice="light"', false)
        ->assertSee('data-theme-choice="dark"', false)
        ->assertSee('data-theme-choice="system"', false);
});

it('renders the teacher portal theme state and toggle', function () {
    $teacherUser = User::factory()->create([
        'role' => UserRole::Teacher,
        'must_change_password' => false,
        'theme_preference' => 'dark',
    ]);

    Teacher::create([
        'user_id' => $teacherUser->id,
        'teacher_code' => $teacherUser->school_id,
        'hire_date' => today()->toDateString(),
        'employment_status' => 'active',
    ]);

    $this->actingAs($teacherUser)
        ->get(route('teacher.dashboard'))
        ->assertOk()
        ->assertSee('data-theme-portal="teacher"', false)
        ->assertSee('data-theme-preference="dark"', false)
        ->assertSee('class="dark"', false)
        ->assertSee('root.dataset.themeUpdateUrl', false)
        ->assertSee(json_encode(route('preferences.theme.update')), false)
        ->assertSee('data-theme-choice="light"', false)
        ->assertSee('data-theme-choice="dark"', false)
        ->assertSee('data-theme-choice="system"', false);
});

it('inherits the portal theme on shared authenticated pages without adding theme controls', function () {
    $user = themeTestStudent(['theme_preference' => 'dark']);

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('data-theme-portal="student"', false)
        ->assertSee('data-theme-preference="dark"', false)
        ->assertSee('class="dark"', false)
        ->assertDontSee('data-theme-choice', false);
});

it('renders public pages light without theme controls or public theme initialization', function () {
    $this->get(route('public.home'))
        ->assertOk()
        ->assertSee('public-canvas', false)
        ->assertDontSee('data-theme-choice', false)
        ->assertDontSee('data-theme-portal', false)
        ->assertDontSee('data-theme-preference', false)
        ->assertDontSee('sms.public.theme', false)
        ->assertDontSee('root.dataset.themePreference', false)
        ->assertDontSee('root.dataset.themeUpdateUrl', false)
        ->assertDontSee('class="dark"', false);
});

it('keeps public pages light for an authenticated user with a dark portal preference', function () {
    $user = themeTestStudent(['theme_preference' => 'dark']);

    $this->actingAs($user)
        ->get(route('public.home'))
        ->assertOk()
        ->assertSee('public-canvas', false)
        ->assertDontSee('data-theme-choice', false)
        ->assertDontSee('data-theme-portal', false)
        ->assertDontSee('data-theme-preference="dark"', false)
        ->assertDontSee('class="dark"', false);
});

it('keeps guest authentication pages light without theme controls', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertDontSee('data-theme-choice', false)
        ->assertDontSee('data-theme-portal', false)
        ->assertDontSee('data-theme-preference', false)
        ->assertDontSee('root.dataset.themePreference', false)
        ->assertDontSee('class="dark"', false);
})->with(['login', 'password.request']);
