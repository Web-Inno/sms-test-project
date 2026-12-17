<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'category' => 'Admissions & Accounts',
                'question' => 'How do students and teachers get their login IDs?',
                'answer' => 'School IDs and initial temporary passwords are issued by the school administration upon admission or employment.',
                'sort_order' => 1,
            ],
            [
                'category' => 'Enrollment',
                'question' => 'How do I enroll in a course?',
                'answer' => 'Log in to your Student Portal, open Available Courses, select a class section, and click Enroll Now.',
                'sort_order' => 2,
            ],
            [
                'category' => 'Attendance & Video Classes',
                'question' => 'How is attendance calculated for video classes?',
                'answer' => 'Video lesson completion is tracked separately from live in-campus and online roll call attendance using lesson checkpoints.',
                'sort_order' => 3,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::firstOrCreate(
                ['question' => $faq['question']],
                [...$faq, 'is_published' => true]
            );
        }
    }
}
