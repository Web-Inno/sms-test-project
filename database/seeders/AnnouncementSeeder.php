<?php

namespace Database\Seeders;

use App\Enums\ContentVisibility;
use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('school_id', 'ADM001')->firstOrFail();

        Post::firstOrCreate(
            ['slug' => 'welcome-to-batch-2027'],
            [
                'type' => PostType::News,
                'title' => 'Welcome to Batch 2027',
                'summary' => 'Enrollment is now open for Batch 2027 courses.',
                'body' => 'Students can log in with their School ID and enroll in available classes.',
                'visibility' => ContentVisibility::Public,
                'audience_type' => 'all',
                'priority' => 'normal',
                'is_pinned' => true,
                'is_published' => true,
                'publish_at' => now(),
                'created_by' => $admin->id,
            ]
        );

        Post::firstOrCreate(
            ['slug' => 'student-portal-reminder'],
            [
                'type' => PostType::Announcement,
                'title' => 'Student Portal & Attendance Policy Reminder',
                'summary' => 'Minimum 75% live attendance is required for all in-campus and online sections.',
                'body' => 'Please check your weekly timetable and complete video checkpoints on time.',
                'visibility' => ContentVisibility::Private,
                'audience_type' => 'students',
                'priority' => 'high',
                'is_pinned' => false,
                'is_published' => true,
                'publish_at' => now(),
                'created_by' => $admin->id,
            ]
        );
    }
}
