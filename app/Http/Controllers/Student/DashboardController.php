<?php

namespace App\Http\Controllers\Student;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\AttendanceCalculatorService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly AttendanceCalculatorService $calculator) {}

    public function index(Request $request): View
    {
        $student = $request->user()->student;
        $enrollments = $student
            ? $student->enrollments()
                ->where('status', EnrollmentStatus::Confirmed)
                ->with('classSection.courseOffering.course')
                ->get()
            : collect();

        $attendanceStats = $enrollments->mapWithKeys(fn ($enrollment) => [
            $enrollment->class_section_id => [
                'live_percentage' => $this->calculator->calculateLiveAttendancePercentage($student, $enrollment->classSection),
                'video_percentage' => $this->calculator->calculateVideoCompletionPercentage($student, $enrollment->classSection),
            ],
        ]);

        $posts = Post::visibleTo($request->user())->latest('publish_at')->limit(5)->get();

        return view('pages.client.features.student.dashboard.index', compact('student', 'enrollments', 'attendanceStats', 'posts'));
    }
}
