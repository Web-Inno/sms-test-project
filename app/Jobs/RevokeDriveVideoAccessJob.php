<?php

namespace App\Jobs;

use App\Models\Student;
use App\Models\VideoLesson;
use App\Services\Google\DriveService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RevokeDriveVideoAccessJob implements ShouldQueue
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
            ->each(fn (VideoLesson $lesson) => $drive->revokeVideoAccess($student, $lesson));
    }
}
