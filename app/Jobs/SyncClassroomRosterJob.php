<?php

namespace App\Jobs;

use App\Models\ClassSection;
use App\Services\Google\ClassroomService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncClassroomRosterJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public readonly int $classSectionId) {}

    public function handle(ClassroomService $classroom): void
    {
        $section = ClassSection::find($this->classSectionId);
        if ($section) {
            $classroom->syncSectionRoster($section);
        }
    }
}
