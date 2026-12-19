<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Level;
use App\Models\Student;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\StudentOffboardingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private readonly StudentOffboardingService $offboarding) {}

    public function index(): View
    {
        $students = Student::with(['user', 'level', 'batch'])->latest()->paginate(20);

        return view('pages.admin.features.students.index', compact('students'));
    }

    public function create(): View
    {
        $levels = Level::where('is_active', true)->orderBy('sort_order')->get();
        $batches = Batch::where('is_active', true)->latest('start_date')->get();
        $schoolId = User::generateSchoolId(UserRole::Student);

        return view('pages.admin.features.students.create', compact('levels', 'batches', 'schoolId'));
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
                'unique:students,google_email',
                $request->filled('email') ? null : 'unique:users,email',
            ]),
            'level_id' => ['nullable', 'exists:levels,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'admission_date' => ['required', 'date'],
            'phone' => ['nullable', 'string', 'max:30'],
            'temporary_password' => ['nullable', 'string', 'min:6'],
        ]);

        $schoolId = User::generateSchoolId(UserRole::Student);
        $initialPassword = $validated['temporary_password'] ?? $schoolId;

        $student = DB::transaction(function () use ($validated, $initialPassword, $schoolId): Student {
            $user = User::create([
                'school_id' => $schoolId,
                'name' => $validated['name'],
                'email' => $validated['email'] ?? $validated['google_email'],
                'password' => $initialPassword,
                'role' => UserRole::Student,
                'status' => UserStatus::Active,
                'must_change_password' => true,
            ]);

            return Student::create([
                'user_id' => $user->id,
                'student_code' => $user->school_id,
                'level_id' => $validated['level_id'] ?? null,
                'batch_id' => $validated['batch_id'] ?? null,
                'google_email' => $validated['google_email'],
                'phone' => $validated['phone'] ?? null,
                'admission_date' => $validated['admission_date'],
                'academic_status' => 'active',
            ]);
        });

        AuditLogger::log('student_created', $student);

        return redirect()->route('admin.students.show', $student)
            ->with('status', 'student-created');
    }

    public function show(Student $student): View
    {
        $student->load(['user', 'level', 'batch', 'enrollments.classSection.courseOffering.course']);

        return view('pages.admin.features.students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        $student->load('user');
        $levels = Level::orderBy('sort_order')->get();
        $batches = Batch::latest('start_date')->get();

        return view('pages.admin.features.students.edit', compact('student', 'levels', 'batches'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'school_id' => ['prohibited'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,'.$student->user_id],
            'google_email' => ['nullable', 'email', 'max:255', 'unique:students,google_email,'.$student->id],
            'level_id' => ['nullable', 'exists:levels,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'academic_status' => ['required', 'in:active,graduated,suspended,withdrawn'],
            'account_status' => ['required', 'in:active,inactive'],
        ]);

        DB::transaction(function () use ($request, $student, $validated): void {
            $userData = [
                'name' => $validated['name'],
                'status' => UserStatus::from($validated['account_status']),
            ];

            if ($request->exists('email')) {
                $userData['email'] = $validated['email'] ?? null;
            }

            $student->user->update($userData);

            $studentData = [
                'level_id' => $validated['level_id'] ?? null,
                'batch_id' => $validated['batch_id'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'academic_status' => $validated['academic_status'],
            ];

            if ($request->exists('google_email')) {
                $studentData['google_email'] = $validated['google_email'] ?? null;
            }

            $student->update($studentData);
        });

        $shouldOffboard = $validated['account_status'] === 'inactive'
            || $validated['academic_status'] !== 'active';

        if ($shouldOffboard) {
            $this->offboarding->deactivate(
                $student,
                $request->user(),
                $validated['academic_status'],
                'Student deactivated by administrator'
            );
        }

        return redirect()->route('admin.students.show', $student)->with('status', 'student-updated');
    }

    public function destroy(Student $student, Request $request): RedirectResponse
    {
        $this->offboarding->deactivate($student, $request->user(), 'withdrawn', 'Student deactivated by administrator');

        return redirect()->route('admin.students.index')->with('status', 'student-deactivated');
    }
}
