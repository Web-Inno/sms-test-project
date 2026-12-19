<?php

namespace Database\Seeders;

use App\Enums\DeliveryMode;
use App\Models\Batch;
use App\Models\ClassSection;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Level;
use App\Models\Room;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $level = Level::where('code', 'LVL-1')->first();
        $batch = Batch::where('code', 'B2027')->firstOrFail();
        $teacher = Teacher::where('teacher_code', 'TCH001')->first();

        $course = Course::firstOrCreate(
            ['code' => 'WD-101'],
            [
                'level_id' => $level?->id,
                'title' => 'Web Development',
                'slug' => 'web-development',
                'short_description' => 'Learn HTML, CSS, JavaScript, and Laravel from scratch.',
                'duration_value' => 24,
                'duration_unit' => 'week',
                'is_published' => true,
            ]
        );

        $offering = CourseOffering::firstOrCreate(
            ['course_id' => $course->id, 'batch_id' => $batch->id],
            [
                'level_id' => $level?->id,
                'title' => 'Web Development – Batch 2027',
                'approval_mode' => 'auto',
                'enrollment_opens_at' => now()->subDays(7),
                'enrollment_closes_at' => now()->addMonths(2),
                'starts_at' => now()->addMonths(2),
                'ends_at' => now()->addMonths(8),
                'is_published' => true,
            ]
        );

        $room = Room::firstOrCreate(
            ['code' => 'ROOM-101'],
            ['name' => 'Room 101', 'is_active' => true]
        );

        $sectionA = ClassSection::firstOrCreate(
            ['course_offering_id' => $offering->id, 'name' => 'WD-2027-A'],
            [
                'delivery_mode' => DeliveryMode::InCampus,
                'capacity' => 30,
                'room_id' => $room->id,
                'is_active' => true,
            ]
        );

        ClassSection::firstOrCreate(
            ['course_offering_id' => $offering->id, 'name' => 'WD-2027-B'],
            [
                'delivery_mode' => DeliveryMode::Online,
                'capacity' => 40,
                'meeting_url' => 'https://meet.google.com/example-wd-2027',
                'is_active' => true,
            ]
        );

        if ($teacher) {
            TeachingAssignment::firstOrCreate(
                ['teacher_id' => $teacher->id, 'class_section_id' => $sectionA->id],
                ['is_primary' => true, 'assigned_at' => now()]
            );
        }
    }
}
