<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Examination;
use App\Models\SyncLog;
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

        return view('pages.admin.features.dashboard.index', compact('stats'));
    }
}
