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

        Activity::firstOrCreate(
            ['slug' => 'annual-tech-showcase-2026'],
            [
                'title' => 'Annual Tech & Project Showcase 2026',
                'description' => 'Public student project exhibition highlighting full-stack web engineering and capstone demos.',
                'category' => 'Showcase',
                'stage' => ActivityStage::Post,
                'visibility' => ContentVisibility::Public,
                'start_at' => now()->subMonth(),
                'end_at' => now()->subMonth()->addHours(4),
                'venue' => 'Main Auditorium',
                'target_audience' => 'all',
                'outcome_summary' => 'More than 120 attendees joined as 18 student teams demonstrated live web applications.',
                'is_published' => true,
            ]
        );
    }
}
