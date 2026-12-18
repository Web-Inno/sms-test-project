<?php

namespace App\Services\Google;

use App\Models\ExternalIntegration;
use App\Models\Student;
use App\Models\SyncLog;
use App\Models\VideoLesson;

class DriveService
{
    public function isConfigured(): bool
    {
        return ExternalIntegration::query()
            ->where('provider', 'google_drive')
            ->where('is_active', true)
            ->exists();
    }

    public function grantVideoAccess(Student $student, VideoLesson $lesson): void
    {
        SyncLog::create([
            'provider' => 'google_drive',
            'action' => 'grant_video_access',
            'local_type' => VideoLesson::class,
            'local_id' => $lesson->id,
            'status' => $this->isConfigured() ? 'pending' : 'not_configured',
            'payload' => [
                'drive_file_id' => $lesson->drive_file_id,
                'google_email' => $student->google_email,
                'expiration_time' => $lesson->available_until?->toIso8601String(),
            ],
            'error_message' => $this->isConfigured() ? null : 'Google Drive integration is not configured.',
            'synced_at' => null,
        ]);
    }

    public function revokeVideoAccess(Student $student, VideoLesson $lesson): void
    {
        SyncLog::create([
            'provider' => 'google_drive',
            'action' => 'revoke_video_access',
            'local_type' => VideoLesson::class,
            'local_id' => $lesson->id,
            'status' => $this->isConfigured() ? 'pending' : 'not_configured',
            'payload' => [
                'drive_file_id' => $lesson->drive_file_id,
                'google_email' => $student->google_email,
            ],
            'error_message' => $this->isConfigured() ? null : 'Google Drive integration is not configured.',
            'synced_at' => null,
        ]);
    }
}
