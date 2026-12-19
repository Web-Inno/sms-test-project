<?php

namespace App\Http\Controllers\Student;

use App\Enums\ActivityStage;
use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Enums\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ClassSession;
use App\Models\ExamResult;
use App\Models\Examination;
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

        $sectionIds = $enrollments->pluck('class_section_id');

        $attendanceStats = $enrollments->mapWithKeys(fn ($enrollment) => [
            $enrollment->class_section_id => [
                'live_percentage' => $this->calculator->calculateLiveAttendancePercentage($student, $enrollment->classSection),
                'video_percentage' => $this->calculator->calculateVideoCompletionPercentage($student, $enrollment->classSection),
            ],
        ]);

        $posts = Post::visibleTo($request->user())->latest('publish_at')->limit(5)->get();

        $todaySessions = ClassSession::query()
            ->whereIn('class_section_id', $sectionIds)
            ->whereDate('session_date', today())
            ->with(['classSection.courseOffering.course', 'teacher.user'])
            ->orderBy('start_time')
            ->get();

        $upcomingSessions = ClassSession::query()
            ->whereIn('class_section_id', $sectionIds)
            ->whereDate('session_date', '>=', today())
            ->where('status', '!=', SessionStatus::Cancelled)
            ->with(['classSection.courseOffering.course', 'teacher.user'])
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        $activities = Activity::visibleTo($request->user())
            ->where('stage', ActivityStage::Pre)
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->limit(5)
            ->get();

        $results = $student
            ? ExamResult::query()
                ->where('student_id', $student->id)
                ->whereHas('examination', fn ($query) => $query->where('status', ExamStatus::Published))
                ->with(['examination.classSection.courseOffering.course'])
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        $upcomingExams = Examination::query()
            ->whereIn('class_section_id', $sectionIds)
            ->whereDate('exam_date', '>=', today())
            ->where('status', '!=', ExamStatus::Published)
            ->with('classSection.courseOffering.course')
            ->orderBy('exam_date')
            ->limit(5)
            ->get();

        return view('clients.students.dashboard.index', compact(
            'student',
            'enrollments',
            'attendanceStats',
            'posts',
            'todaySessions',
            'upcomingSessions',
            'activities',
            'results',
            'upcomingExams',
        ));
    }
}
