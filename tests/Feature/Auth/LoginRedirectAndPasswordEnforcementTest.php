<?php

use App\Enums\UserRole;
use App\Models\User;
use App\Notifications\LoginOtpNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

it('redirects password logins to the dashboard for their role', function (UserRole $role, string $dashboardRoute) {
    $user = User::factory()->create([
        'role' => $role,
        'must_change_password' => false,
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route($dashboardRoute, absolute: false));
})->with([
    'admin' => [UserRole::Admin, 'admin.dashboard'],
    'teacher' => [UserRole::Teacher, 'teacher.dashboard'],
    'student' => [UserRole::Student, 'student.dashboard'],
]);

it('redirects two-factor logins to the dashboard for their role', function (UserRole $role, string $dashboardRoute) {
    Notification::fake();

    $user = User::factory()->create([
        'role' => $role,
        'two_factor_enabled' => true,
        'must_change_password' => false,
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('two-factor.login', absolute: false));

    $this->assertGuest();

    $issuedCode = null;
    Notification::assertSentTo(
        $user,
        LoginOtpNotification::class,
        function ($notification) use (&$issuedCode) {
            $issuedCode = $notification->code;

            return true;
        }
    );

    $this->post('/two-factor-challenge', ['code' => $issuedCode])
        ->assertRedirect(route($dashboardRoute, absolute: false));

    $this->assertAuthenticatedAs($user);
})->with([
    'admin' => [UserRole::Admin, 'admin.dashboard'],
    'teacher' => [UserRole::Teacher, 'teacher.dashboard'],
    'student' => [UserRole::Student, 'student.dashboard'],
]);

it('falls back to the role dashboard when the intended destination belongs to another role', function () {
    $student = User::factory()->create([
        'role' => UserRole::Student,
        'must_change_password' => false,
    ]);

    $this->get('/admin/dashboard')->assertRedirect(route('login', absolute: false));

    $this->post('/login', [
        'email' => $student->email,
        'password' => 'password',
    ])->assertRedirect(route('student.dashboard', absolute: false));

    $this->assertAuthenticatedAs($student);
    $this->get('/student/dashboard')->assertOk();
});

it('preserves a safe same-role intended destination after login', function () {
    $student = User::factory()->create([
        'role' => UserRole::Student,
        'must_change_password' => false,
    ]);

    $this->get('/student/courses')->assertRedirect(route('login', absolute: false));

    $this->post('/login', [
        'email' => $student->email,
        'password' => 'password',
    ])->assertRedirect('/student/courses');

    $this->assertAuthenticatedAs($student);
});

it('redirects first-login users to profile before shared pages and intended destinations', function () {
    $user = User::factory()->create([
        'role' => UserRole::Student,
        'must_change_password' => true,
    ]);

    $this->get('/notifications')->assertRedirect(route('login', absolute: false));

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertRedirect(route('profile.edit', absolute: false))
        ->assertSessionHas('status', 'must-change-password');

    $this->assertAuthenticatedAs($user);

    $this->get('/notifications')->assertRedirect(route('profile.edit', absolute: false));
    $this->get('/dashboard')->assertRedirect(route('profile.edit', absolute: false));
    $this->patch('/preferences/theme', ['theme' => 'dark'])
        ->assertRedirect(route('profile.edit', absolute: false));

    $this->get('/profile')->assertOk();
    expect($user->fresh()->theme_preference)->toBe('system');

    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

it('clears the mandatory password change flag and restores portal access after updating the password', function () {
    $user = User::factory()->create([
        'role' => UserRole::Student,
        'must_change_password' => true,
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('profile.edit', absolute: false));

    $this->get('/profile')->assertOk();

    $this->put('/password', [
        'current_password' => 'password',
        'password' => 'NewSecurePass123!',
        'password_confirmation' => 'NewSecurePass123!',
    ])->assertRedirect(route('profile.edit', absolute: false));

    $user->refresh();

    expect($user->must_change_password)->toBeFalse();
    expect(Hash::check('NewSecurePass123!', $user->password))->toBeTrue();

    $this->get('/student/dashboard')->assertOk();
});
