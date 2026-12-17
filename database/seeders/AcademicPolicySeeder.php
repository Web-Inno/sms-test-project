<?php

namespace Database\Seeders;

use App\Models\AttendancePolicy;
use App\Models\GradeScale;
use Illuminate\Database\Seeder;

class AcademicPolicySeeder extends Seeder
{
    public function run(): void
    {
        AttendancePolicy::firstOrCreate(
            ['batch_id' => null],
            [
                'late_weight' => 0.50,
                'excused_counts_as' => 'exclude',
                'teacher_edit_window_hours' => 48,
                'min_attendance_percentage' => 75.00,
            ]
        );

        $scales = [
            ['min' => 90, 'max' => 100, 'letter' => 'A+', 'gpa' => 4.00, 'pass' => true],
            ['min' => 80, 'max' => 89.99, 'letter' => 'A', 'gpa' => 3.70, 'pass' => true],
            ['min' => 70, 'max' => 79.99, 'letter' => 'B', 'gpa' => 3.00, 'pass' => true],
            ['min' => 60, 'max' => 69.99, 'letter' => 'C', 'gpa' => 2.50, 'pass' => true],
            ['min' => 50, 'max' => 59.99, 'letter' => 'D', 'gpa' => 2.00, 'pass' => true],
            ['min' => 0, 'max' => 49.99, 'letter' => 'F', 'gpa' => 0.00, 'pass' => false],
        ];

        foreach ($scales as $scale) {
            GradeScale::firstOrCreate(
                ['name' => 'Standard', 'grade_letter' => $scale['letter']],
                [
                    'min_percentage' => $scale['min'],
                    'max_percentage' => $scale['max'],
                    'gpa_point' => $scale['gpa'],
                    'is_passing' => $scale['pass'],
                ]
            );
        }
    }
}
