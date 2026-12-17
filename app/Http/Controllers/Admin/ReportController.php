<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Jobs\SyncClassroomRosterJob;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\SyncLog;
use App\Services\AcademicProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly AcademicProgressService $progressService) {}

    public function progress(): View
    {
        $enrollments = Enrollment::where('status', EnrollmentStatus::Confirmed)
            ->with(['student.user', 'classSection.courseOffering.course'])
            ->get();

        $report = $enrollments->map(fn (Enrollment $enrollment) => [
            'enrollment' => $enrollment,
            'progress' => $this->progressService->evaluate($enrollment->student, $enrollment->classSection),
        ]);

        return view('pages.admin.features.reports.progress', compact('report'));
    }

    public function auditLogs(): View
    {
        $logs = AuditLog::with('user')->latest('created_at')->paginate(30);

        return view('pages.admin.features.reports.audit_logs', compact('logs'));
    }

    public function syncLogs(): View
    {
        $logs = SyncLog::latest()->paginate(30);

        return view('pages.admin.features.reports.sync_logs', compact('logs'));
    }

    public function retrySync(SyncLog $syncLog): RedirectResponse
    {
        if ($syncLog->provider === 'google_classroom' && $syncLog->local_id) {
            SyncClassroomRosterJob::dispatch((int) $syncLog->local_id);
        }

        return back()->with('status', 'sync-retried');
    }
}
