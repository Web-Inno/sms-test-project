<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\TeacherOffboardingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function __construct(private readonly TeacherOffboardingService $offboarding) {}

    public function index(): View
    {
        $teachers = Teacher::with('user')->latest()->paginate(20);

        return view('pages.admin.features.teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        $schoolId = User::generateSchoolId(UserRole::Teacher);

        return view('pages.admin.features.teachers.create', compact('schoolId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_id' => ['prohibited'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'google_email' => array_filter([
                'required',
                'email',
                'max:255',
                'unique:teachers,google_email',
                $request->filled('email') ? null : 'unique:users,email',
            ]),
            'hire_date' => ['required', 'date'],
            'qualifications' => ['nullable', 'string'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'is_public' => ['boolean'],
            'is_featured' => ['boolean'],
            'showcase_order' => ['nullable', 'integer', 'between:1,65535', Rule::requiredIf(fn () => $request->boolean('is_featured'))],
            'temporary_password' => ['nullable', 'string', 'min:6'],
        ]);

        $schoolId = User::generateSchoolId(UserRole::Teacher);
        $initialPassword = $validated['temporary_password'] ?? $schoolId;

        $teacher = DB::transaction(function () use ($request, $validated, $initialPassword): Teacher {
        $teacher = DB::transaction(function () use ($validated, $initialPassword, $schoolId): Teacher {
            $user = User::create([
                'school_id' => $schoolId,
                'name' => $validated['name'],
                'email' => $validated['email'] ?? $validated['google_email'],
                'password' => $initialPassword,
                'role' => UserRole::Teacher,
                'status' => UserStatus::Active,
                'must_change_password' => true,
            ]);

            return Teacher::create([
                'user_id' => $user->id,
                'teacher_code' => $user->school_id,
                'google_email' => $validated['google_email'],
                'hire_date' => $validated['hire_date'],
                'qualifications' => $validated['qualifications'] ?? null,
                'specialization' => $validated['specialization'] ?? null,
                'is_public' => $validated['is_public'] ?? true,
                'is_featured' => $request->boolean('is_featured'),
                'showcase_order' => $validated['showcase_order'] ?? null,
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
            'school_id' => ['prohibited'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,'.$teacher->user_id],
            'google_email' => ['nullable', 'email', 'max:255', 'unique:teachers,google_email,'.$teacher->id],
            'qualifications' => ['nullable', 'string'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'is_public' => ['boolean'],
            'is_featured' => ['boolean'],
            'showcase_order' => ['nullable', 'integer', 'between:1,65535', Rule::requiredIf(fn () => $request->boolean('is_featured'))],
            'employment_status' => ['required', 'in:active,on_leave,resigned,terminated'],
            'account_status' => ['required', 'in:active,inactive'],
        ]);

        $shouldOffboard = $validated['account_status'] === 'inactive'
            || in_array($validated['employment_status'], ['resigned', 'terminated'], true);

        try {
            DB::transaction(function () use ($request, $teacher, $validated, $shouldOffboard): void {
                $userData = [
                    'name' => $validated['name'],
                    'status' => UserStatus::from($validated['account_status']),
                ];

                if ($request->exists('email')) {
                    $userData['email'] = $validated['email'] ?? null;
                }

                $teacher->user->update($userData);

                $teacherData = [
                    'qualifications' => $validated['qualifications'] ?? null,
                    'specialization' => $validated['specialization'] ?? null,
                    'is_public' => $validated['is_public'] ?? $teacher->is_public,
                    'is_featured' => $request->boolean('is_featured'),
                    'showcase_order' => $validated['showcase_order'] ?? null,
                    'employment_status' => $validated['employment_status'],
                ];

                if ($request->exists('google_email')) {
                    $teacherData['google_email'] = $validated['google_email'] ?? null;
                }

                $teacher->update($teacherData);

                if ($shouldOffboard) {
                    $this->offboarding->deactivate(
                        $teacher,
                        $request->user(),
                        $validated['employment_status'],
                        'Teacher deactivated by administrator'
                    );
                }
            });
        } catch (DomainException $e) {
            return back()->withErrors(['employment_status' => $e->getMessage()])->withInput();
        }

        return redirect()->route('admin.teachers.show', $teacher)->with('status', 'teacher-updated');
    }

    public function destroy(Teacher $teacher, Request $request): RedirectResponse
    {
        try {
            $this->offboarding->deactivate($teacher, $request->user(), 'terminated', 'Teacher deactivated by administrator');
        } catch (DomainException $e) {
            return back()->withErrors(['teacher' => $e->getMessage()]);
        }

        return redirect()->route('admin.teachers.index')->with('status', 'teacher-deactivated');
    }
}
