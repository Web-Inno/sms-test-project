<?php

namespace Database\Seeders;

use App\Enums\ContentVisibility;
use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        Achievement::firstOrCreate(
            ['slug' => 'national-coding-olympiad-2026'],
            [
                'title' => 'National Coding Olympiad 2026 — First Place',
                'category' => 'Competition',
                'description' => 'Our Web Development cohort secured first place at the National Coding Olympiad.',
                'achieved_on' => now()->subMonths(2)->toDateString(),
                'visibility' => ContentVisibility::Public,
                'is_published' => true,
                'published_at' => now()->subMonths(2),
            ]
        );
    }
}
