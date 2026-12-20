<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Services\AttendanceService;
use App\Services\SessionSchedulingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassSessionController extends Controller
{
    public function __construct(
        private readonly SessionSchedulingService $sessions,
        private readonly AttendanceService $attendance,
    ) {}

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
            'end_time' => array_filter([
                'nullable',
                'date_format:H:i',
                $request->filled('start_time') ? 'after:start_time' : null,
            ]),
            'cancellation_reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->sessions->update($session, $validated, $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['session' => $e->getMessage()])->withInput();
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

        try {
            $this->attendance->override(
                $session,
                (int) $validated['student_id'],
                $validated['status'],
                $validated['reason'],
                $request->user(),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['attendance' => $e->getMessage()])->withInput();
        }

        return redirect()->route('admin.sessions.show', $session)->with('status', 'attendance-overridden');
    }
}
