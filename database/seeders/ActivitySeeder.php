<?php

namespace Database\Seeders;

use App\Enums\ActivityStage;
use App\Enums\ContentVisibility;
use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        Activity::firstOrCreate(
            ['slug' => 'orientation-day-2027'],
            [
                'title' => 'Orientation Day 2027',
                'description' => 'Welcome session for newly enrolled students.',
                'category' => 'Orientation',
                'stage' => ActivityStage::Pre,
                'visibility' => ContentVisibility::Private,
                'start_at' => now()->addWeeks(2),
                'venue' => 'Main Auditorium',
                'target_audience' => 'students',
                'is_published' => true,
            ]
        );
    }
}
