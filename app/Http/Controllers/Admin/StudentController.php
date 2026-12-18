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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::with(['user', 'level', 'batch'])->latest()->paginate(20);

        return view('pages.admin.features.students.index', compact('students'));
    }

    public function create(): View
    {
        $levels = Level::where('is_active', true)->orderBy('sort_order')->get();
        $batches = Batch::where('is_active', true)->latest('start_date')->get();

        return view('pages.admin.features.students.create', compact('levels', 'batches'));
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
                'unique:students,google_email',
                $request->filled('email') ? null : 'unique:users,email',
            ]),
            'level_id' => ['nullable', 'exists:levels,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'admission_date' => ['required', 'date'],
            'phone' => ['nullable', 'string', 'max:30'],
            'temporary_password' => ['nullable', 'string', 'min:6'],
        ]);

        $initialPassword = $validated['temporary_password'] ?? $validated['school_id'];

        $student = DB::transaction(function () use ($validated, $initialPassword): Student {
            $user = User::create([
                'school_id' => $validated['school_id'],
                'name' => $validated['name'],
                'email' => $validated['email'] ?? $validated['google_email'],
                'password' => $initialPassword,
                'role' => UserRole::Student,
                'status' => UserStatus::Active,
                'must_change_password' => true,
            ]);

            return Student::create([
                'user_id' => $user->id,
                'student_code' => $validated['school_id'],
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:users,email,'.$student->user_id],
            'google_email' => ['nullable', 'email', 'unique:students,google_email,'.$student->id],
            'level_id' => ['nullable', 'exists:levels,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'academic_status' => ['required', 'in:active,graduated,suspended,withdrawn'],
            'account_status' => ['required', 'in:active,inactive'],
        ]);

        DB::transaction(function () use ($student, $validated): void {
            $student->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'status' => UserStatus::from($validated['account_status']),
            ]);

            $student->update([
                'google_email' => $validated['google_email'] ?? null,
                'level_id' => $validated['level_id'] ?? null,
                'batch_id' => $validated['batch_id'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'academic_status' => $validated['academic_status'],
            ]);
        });

        return redirect()->route('admin.students.show', $student)->with('status', 'student-updated');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->user->update(['status' => UserStatus::Inactive]);
        $student->update(['academic_status' => 'withdrawn']);
        AuditLogger::log('student_deactivated', $student);

        return redirect()->route('admin.students.index')->with('status', 'student-deactivated');
    }
}
