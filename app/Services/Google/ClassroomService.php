<?php

namespace App\Services\Google;

use App\Enums\EnrollmentStatus;
use App\Models\ClassSection;
use App\Models\ExternalIntegration;
use App\Models\ExternalResourceMapping;
use App\Models\SyncLog;

class ClassroomService
{
    public function isConfigured(): bool
    {
        return ExternalIntegration::query()
            ->where('provider', 'google_classroom')
            ->where('is_active', true)
            ->exists();
    }

    public function syncSectionRoster(ClassSection $section): void
    {
        $confirmedEmails = $section->enrollments()
            ->where('status', EnrollmentStatus::Confirmed)
            ->with('student')
            ->get()
            ->pluck('student.google_email')
            ->filter()
            ->values()
            ->all();

        $mapping = ExternalResourceMapping::query()
            ->where('local_type', ClassSection::class)
            ->where('local_id', $section->id)
            ->where('provider', 'google_classroom')
            ->first();

        SyncLog::create([
            'provider' => 'google_classroom',
            'action' => 'sync_roster',
            'local_type' => ClassSection::class,
            'local_id' => $section->id,
            'status' => $this->isConfigured() ? 'pending' : 'not_configured',
            'payload' => [
                'classroom_course_id' => $mapping?->external_id,
                'student_google_emails' => $confirmedEmails,
            ],
            'error_message' => $this->isConfigured() ? null : 'Google Classroom integration is not configured.',
            'synced_at' => null,
        ]);
    }
}
