<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Services\AttendanceCalculatorService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function __construct(private readonly AttendanceCalculatorService $calculator) {}

    public function index(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $sections = $teacher
            ? $teacher->classSections()->with('courseOffering.course')->paginate(20)
            : collect();

        return view('pages.client.features.teacher.sections.index', compact('sections'));
    }

    public function show(ClassSection $section): View
    {
        $this->authorize('manageAttendance', $section);

        $roster = $section->enrollments()
            ->where('status', EnrollmentStatus::Confirmed)
            ->with('student.user')
            ->get();

        $progressStats = $roster->mapWithKeys(fn ($enrollment) => [
            $enrollment->student_id => [
                'live_attendance' => $this->calculator->calculateLiveAttendancePercentage($enrollment->student, $section),
                'video_completion' => $this->calculator->calculateVideoCompletionPercentage($enrollment->student, $section),
            ],
        ]);

        return view('pages.client.features.teacher.sections.show', compact('section', 'roster', 'progressStats'));
    }
}
