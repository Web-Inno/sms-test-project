<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ClassSession;
use App\Models\ContactMessage;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Examination;
use App\Models\Post;
use App\Models\SyncLog;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'active_students' => User::where('role', UserRole::Student)->where('status', UserStatus::Active)->count(),
            'active_teachers' => User::where('role', UserRole::Teacher)->where('status', UserStatus::Active)->count(),
            'active_offerings' => CourseOffering::where('is_published', true)->count(),
            'today_sessions' => ClassSession::whereDate('session_date', today())->count(),
            'pending_enrollments' => Enrollment::where('status', EnrollmentStatus::Pending)->count(),
            'results_awaiting_approval' => Examination::where('status', ExamStatus::Submitted)->count(),
            'sync_errors' => SyncLog::where('status', 'failed')->count(),
        ];

        $upcomingSessions = ClassSession::with(['classSection.courseOffering.course', 'teacher.user'])
            ->whereDate('session_date', '>=', today())
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        $nextSession = $upcomingSessions->first();

        $pendingEnrollments = Enrollment::with(['student.user', 'classSection.courseOffering.course'])
            ->where('status', EnrollmentStatus::Pending)
            ->latest()
            ->take(4)
            ->get();

        $recentPosts = Post::latest()->take(3)->get();
        $recentLogs = AuditLog::with('user')->latest('created_at')->take(5)->get();
        $newMessagesCount = ContactMessage::where('status', 'new')->count();
        $featuredTeachers = Teacher::with('user')
            ->where('employment_status', 'active')
            ->latest()
            ->take(4)
            ->get();

        return view('pages.admin.features.dashboard.index', compact(
            'stats',
            'upcomingSessions',
            'nextSession',
            'pendingEnrollments',
            'recentPosts',
            'recentLogs',
            'newMessagesCount',
            'featuredTeachers'
        ));
    }
}
