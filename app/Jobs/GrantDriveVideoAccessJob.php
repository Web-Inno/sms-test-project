<?php

namespace App\Jobs;

use App\Models\Student;
use App\Models\VideoLesson;
use App\Services\Google\DriveService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GrantDriveVideoAccessJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $studentId,
        public readonly int $classSectionId,
    ) {}

    public function handle(DriveService $drive): void
    {
        $student = Student::find($this->studentId);
        if (! $student || ! $student->google_email) {
            return;
        }

        VideoLesson::query()
            ->where('class_section_id', $this->classSectionId)
            ->where('is_published', true)
            ->where('available_until', '>', now())
            ->each(fn (VideoLesson $lesson) => $drive->grantVideoAccess($student, $lesson));
    }
}
