<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            LevelAndBatchSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
            CourseSeeder::class,
            AcademicPolicySeeder::class,
            SchoolHistorySeeder::class,
            AnnouncementSeeder::class,
            ActivitySeeder::class,
            AchievementSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
