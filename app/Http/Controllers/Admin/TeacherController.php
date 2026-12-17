<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(): View
    {
        $teachers = Teacher::with('user')->latest()->paginate(20);

        return view('pages.admin.features.teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        return view('pages.admin.features.teachers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_id' => ['required', 'string', 'max:32', 'unique:users,school_id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'google_email' => array_filter([
                'required',
                'email',
                'unique:teachers,google_email',
                $request->filled('email') ? null : 'unique:users,email',
            ]),
            'hire_date' => ['required', 'date'],
            'qualifications' => ['nullable', 'string'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'is_public' => ['boolean'],
            'temporary_password' => ['nullable', 'string', 'min:6'],
        ]);

        $initialPassword = $validated['temporary_password'] ?? $validated['school_id'];

        $teacher = DB::transaction(function () use ($validated, $initialPassword): Teacher {
            $user = User::create([
                'school_id' => $validated['school_id'],
                'name' => $validated['name'],
                'email' => $validated['email'] ?? $validated['google_email'],
                'password' => $initialPassword,
                'role' => UserRole::Teacher,
                'status' => UserStatus::Active,
                'must_change_password' => true,
            ]);

            return Teacher::create([
                'user_id' => $user->id,
                'teacher_code' => $validated['school_id'],
                'google_email' => $validated['google_email'],
                'hire_date' => $validated['hire_date'],
                'qualifications' => $validated['qualifications'] ?? null,
                'specialization' => $validated['specialization'] ?? null,
                'is_public' => $validated['is_public'] ?? true,
                'employment_status' => 'active',
            ]);
        });

        AuditLogger::log('teacher_created', $teacher);

        return redirect()->route('admin.teachers.show', $teacher)->with('status', 'teacher-created');
    }

    public function show(Teacher $teacher): View
    {
        $teacher->load(['user', 'classSections.courseOffering.course']);

        return view('pages.admin.features.teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher): View
    {
        $teacher->load('user');

        return view('pages.admin.features.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:users,email,'.$teacher->user_id],
            'google_email' => ['nullable', 'email', 'unique:teachers,google_email,'.$teacher->id],
            'qualifications' => ['nullable', 'string'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'is_public' => ['boolean'],
            'employment_status' => ['required', 'in:active,on_leave,resigned,terminated'],
            'account_status' => ['required', 'in:active,inactive'],
        ]);

        DB::transaction(function () use ($teacher, $validated): void {
            $teacher->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'status' => UserStatus::from($validated['account_status']),
            ]);

            $teacher->update([
                'google_email' => $validated['google_email'] ?? null,
                'qualifications' => $validated['qualifications'] ?? null,
                'specialization' => $validated['specialization'] ?? null,
                'is_public' => $validated['is_public'] ?? $teacher->is_public,
                'employment_status' => $validated['employment_status'],
            ]);
        });

        return redirect()->route('admin.teachers.show', $teacher)->with('status', 'teacher-updated');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $teacher->user->update(['status' => UserStatus::Inactive]);
        $teacher->update(['employment_status' => 'terminated']);
        AuditLogger::log('teacher_deactivated', $teacher);

        return redirect()->route('admin.teachers.index')->with('status', 'teacher-deactivated');
    }
}
