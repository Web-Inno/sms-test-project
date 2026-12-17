<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\User;
use Illuminate\Database\Seeder;

class SchoolHistorySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('school_id', 'ADM001')->first();

        $pages = [
            'about-us' => [
                'title' => 'About Us',
                'content' => 'Welcome to our School Management System. We deliver structured in-campus, online, and video-based education.',
            ],
            'history' => [
                'title' => 'School History',
                'content' => 'Founded to modernize academic operations and empower students and teachers with accessible learning.',
            ],
            'contact' => [
                'title' => 'Contact Us',
                'content' => 'Reach our administration office at admin@school.local.',
            ],
        ];

        foreach ($pages as $slug => $data) {
            CmsPage::firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'is_published' => true,
                    'published_at' => now(),
                    'updated_by' => $admin?->id,
                ]
            );
        }
    }
}
