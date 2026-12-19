<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Services\AttendanceService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceService $attendance) {}

    public function index(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $sessions = $teacher
            ? ClassSession::where('teacher_id', $teacher->id)
                ->with('classSection.courseOffering.course')
                ->latest('session_date')
                ->paginate(20)
            : collect();

        return view('clients.teachers.attendance.index', compact('sessions'));
    }

    public function show(Request $request, ClassSession $session): View
    {
        $this->authorize('manageAttendance', $session->classSection);

        $session->load(['classSection.courseOffering.course', 'teacher.user']);

        $roster = $session->classSection->enrollments()
            ->where('status', EnrollmentStatus::Confirmed)
            ->with('student.user')
            ->get();

        $existing = $session->attendanceRecords()->get()->keyBy('student_id');

        $markingError = null;
        try {
            $this->attendance->assertSessionMarkable($session);

            if ($session->attendanceRecords()->exists()) {
                $this->attendance->assertWithinTeacherEditWindow($session);
            }
        } catch (DomainException $e) {
            $markingError = $e->getMessage();
        }

        $canMark = $markingError === null;

        return view('clients.teachers.attendance.show', compact('session', 'roster', 'existing', 'canMark', 'markingError'));
    }

    public function store(Request $request, ClassSession $session): RedirectResponse
    {
        $this->authorize('manageAttendance', $session->classSection);

        $validated = $request->validate([
            'records' => ['required', 'array'],
            'records.*.student_id' => ['required', 'exists:students,id'],
            'records.*.status' => ['required', 'in:present,absent,late,excused,unmarked'],
            'records.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->attendance->teacherMark($session, $validated['records'], $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['attendance' => $e->getMessage()])->withInput();
        }

        return redirect()->route('teacher.attendance.show', $session)->with('status', 'attendance-saved');
    }
}
