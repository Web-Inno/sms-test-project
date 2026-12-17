<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\ClassSession;
use App\Notifications\SessionRescheduledNotification;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassSessionController extends Controller
{
    public function index(): View
    {
        $sessions = ClassSession::with(['classSection.courseOffering.course', 'teacher.user'])
            ->latest('session_date')
            ->paginate(20);

        return view('pages.admin.features.sessions.index', compact('sessions'));
    }

    public function show(ClassSession $session): View
    {
        $session->load([
            'classSection.courseOffering.course',
            'classSection.enrollments.student.user',
            'teacher.user',
            'attendanceRecords.student.user',
        ]);

        return view('pages.admin.features.sessions.show', compact('session'));
    }

    public function update(Request $request, ClassSession $session): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:scheduled,completed,cancelled,rescheduled'],
            'session_date' => ['nullable', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'cancellation_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $old = ['status' => $session->status?->value];
        $session->update($validated);

        AuditLogger::log('session_updated', $session, $old, ['status' => $validated['status']], $validated['cancellation_reason'] ?? null);

        if (in_array($validated['status'], [SessionStatus::Cancelled->value, SessionStatus::Rescheduled->value], true)) {
            $notification = new SessionRescheduledNotification($session);
            $session->teacher?->user?->notify($notification);
            $session->classSection->enrollments()
                ->where('status', EnrollmentStatus::Confirmed)
                ->with('student.user')
                ->each(fn ($enrollment) => $enrollment->student?->user?->notify($notification));
        }

        return redirect()->route('admin.sessions.show', $session)->with('status', 'session-updated');
    }

    public function overrideAttendance(Request $request, ClassSession $session): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'status' => ['required', 'in:present,absent,late,excused,unmarked'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $existing = AttendanceRecord::where('class_session_id', $session->id)
            ->where('student_id', $validated['student_id'])
            ->first();

        $old = $existing ? ['status' => $existing->status->value] : null;

        $record = AttendanceRecord::updateOrCreate(
            ['class_session_id' => $session->id, 'student_id' => $validated['student_id']],
            [
                'status' => AttendanceStatus::from($validated['status']),
                'marked_by' => $request->user()->id,
                'marked_at' => now(),
                'notes' => $validated['reason'],
            ]
        );

        AuditLogger::log('attendance_override', $record, $old, ['status' => $validated['status']], $validated['reason']);

        return redirect()->route('admin.sessions.show', $session)->with('status', 'attendance-overridden');
    }
}
