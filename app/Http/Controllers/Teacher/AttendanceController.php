<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\AttendancePolicy;
use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $sessions = $teacher
            ? ClassSession::where('teacher_id', $teacher->id)
                ->with('classSection.courseOffering.course')
                ->latest('session_date')
                ->paginate(20)
            : collect();

        return view('pages.client.features.teacher.attendance.index', compact('sessions'));
    }

    public function show(Request $request, ClassSession $session): View
    {
        $this->authorize('manageAttendance', $session->classSection);

        $roster = $session->classSection->enrollments()
            ->where('status', EnrollmentStatus::Confirmed)
            ->with('student.user')
            ->get();

        $existing = $session->attendanceRecords()->get()->keyBy('student_id');

        return view('pages.client.features.teacher.attendance.show', compact('session', 'roster', 'existing'));
    }

    public function store(Request $request, ClassSession $session): RedirectResponse
    {
        $this->authorize('manageAttendance', $session->classSection);

        if ($session->status === SessionStatus::Cancelled) {
            return back()->withErrors(['attendance' => 'Cannot mark attendance for a cancelled session.']);
        }

        if ($session->session_date->isFuture()) {
            return back()->withErrors(['attendance' => 'Cannot mark attendance for a future session.']);
        }

        $batchId = $session->classSection->courseOffering->batch_id;
        $policy = AttendancePolicy::where('batch_id', $batchId)->first()
            ?? AttendancePolicy::whereNull('batch_id')->first();
        $editWindowHours = $policy?->teacher_edit_window_hours ?? 48;

        if ($session->attendanceRecords()->exists()) {
            $sessionEnd = $session->session_date->copy()->setTimeFromTimeString($session->end_time);
            if ($sessionEnd->diffInHours(now(), false) > $editWindowHours) {
                return back()->withErrors(['attendance' => 'Attendance edit window has expired. Please contact an administrator.']);
            }
        }

        $validated = $request->validate([
            'records' => ['required', 'array'],
            'records.*.student_id' => ['required', 'exists:students,id'],
            'records.*.status' => ['required', 'in:present,absent,late,excused,unmarked'],
            'records.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated['records'] as $item) {
            $record = AttendanceRecord::updateOrCreate(
                [
                    'class_session_id' => $session->id,
                    'student_id' => $item['student_id'],
                ],
                [
                    'status' => AttendanceStatus::from($item['status']),
                    'marked_by' => $request->user()->id,
                    'marked_at' => now(),
                    'notes' => $item['notes'] ?? null,
                ]
            );

            AuditLogger::log('attendance_marked', $record, null, ['status' => $item['status']]);
        }

        return redirect()->route('teacher.attendance.show', $session)->with('status', 'attendance-saved');
    }
}
