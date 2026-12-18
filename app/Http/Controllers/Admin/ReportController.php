<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Jobs\GrantDriveVideoAccessJob;
use App\Jobs\RevokeDriveVideoAccessJob;
use App\Jobs\SyncClassroomRosterJob;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\SyncLog;
use App\Models\VideoLesson;
use App\Services\AcademicProgressService;
use App\Services\AuditLogger;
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
        $dispatched = false;

        if ($syncLog->provider === 'google_classroom' && $syncLog->local_id) {
            SyncClassroomRosterJob::dispatch((int) $syncLog->local_id);
            $dispatched = true;
        }

        if ($syncLog->provider === 'google_drive' && $syncLog->local_type === VideoLesson::class) {
            $lesson = VideoLesson::find($syncLog->local_id);
            $email = $syncLog->payload['google_email'] ?? null;
            $student = $email ? Student::where('google_email', $email)->first() : null;

            if ($lesson && $student) {
                if ($syncLog->action === 'revoke_video_access') {
                    RevokeDriveVideoAccessJob::dispatch($student->id, $lesson->class_section_id);
                } else {
                    GrantDriveVideoAccessJob::dispatch($student->id, $lesson->class_section_id);
                }
                $dispatched = true;
            }
        }

        if (! $dispatched) {
            return back()->withErrors(['sync' => 'This sync log cannot be retried automatically.']);
        }

        $syncLog->increment('attempts');
        AuditLogger::log('sync_retry_requested', $syncLog, null, ['attempts' => $syncLog->fresh()->attempts]);

        return back()->with('status', 'sync-retried');
    }
}
