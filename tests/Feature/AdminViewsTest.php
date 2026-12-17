<?php

use App\Enums\ActivityStage;
use App\Enums\ContentVisibility;
use App\Enums\DeliveryMode;
use App\Enums\EnrollmentStatus;
use App\Enums\PostType;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\AttendancePolicy;
use App\Models\Batch;
use App\Models\ClassMaterial;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\CmsPage;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Examination;
use App\Models\Faq;
use App\Models\GradeScale;
use App\Models\Level;
use App\Models\Post;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\SyncLog;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use App\Models\TimetableEntry;
use App\Models\User;
use App\Models\VideoLesson;

it('renders all admin routes and blade views without errors', function () {
    $admin = User::factory()->create([
        'school_id' => 'ADM-TEST-01',
        'role' => UserRole::Admin,
        'must_change_password' => false,
    ]);

    $level = Level::create(['code' => 'L1', 'name' => 'Level 1', 'sort_order' => 1, 'is_active' => true]);
    $batch = Batch::create(['code' => 'B2027', 'name' => 'Batch 2027', 'start_date' => '2027-01-01', 'is_active' => true]);

    $sUser = User::factory()->create(['role' => UserRole::Student, 'school_id' => 'STU-VIEW-1']);
    $student = Student::create([
        'user_id' => $sUser->id,
        'student_code' => 'STU-VIEW-1',
        'level_id' => $level->id,
        'batch_id' => $batch->id,
        'google_email' => 'stu.view@gmail.com',
        'admission_date' => '2027-01-01',
    ]);

    $tUser = User::factory()->create(['role' => UserRole::Teacher, 'school_id' => 'TCH-VIEW-1']);
    $teacher = Teacher::create([
        'user_id' => $tUser->id,
        'teacher_code' => 'TCH-VIEW-1',
        'google_email' => 'tch.view@gmail.com',
        'hire_date' => '2027-01-01',
        'employment_status' => 'active',
        'is_public' => true,
    ]);

    $course = Course::create([
        'level_id' => $level->id,
        'code' => 'CS101',
        'title' => 'Intro to CS',
        'slug' => 'intro-to-cs',
        'short_description' => 'Core computing.',
        'is_published' => true,
    ]);

    $offering = CourseOffering::create([
        'course_id' => $course->id,
        'batch_id' => $batch->id,
        'level_id' => $level->id,
        'title' => 'CS 2027',
        'approval_mode' => 'auto',
        'is_published' => true,
    ]);

    $section = ClassSection::create([
        'course_offering_id' => $offering->id,
        'name' => 'Section A',
        'delivery_mode' => DeliveryMode::InCampus,
        'capacity' => 30,
        'is_active' => true,
    ]);

    $assignment = TeachingAssignment::create([
        'teacher_id' => $teacher->id,
        'class_section_id' => $section->id,
        'is_primary' => true,
        'assigned_at' => now(),
    ]);

    $enrollment = Enrollment::create([
        'student_id' => $student->id,
        'class_section_id' => $section->id,
        'status' => EnrollmentStatus::Confirmed,
        'enrolled_at' => now(),
    ]);

    $timetable = TimetableEntry::create([
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'day_of_week' => 1,
        'start_time' => '09:00',
        'end_time' => '10:30',
        'room_name' => 'Room 101',
        'effective_from' => '2027-01-01',
        'effective_until' => '2027-06-01',
        'is_published' => true,
    ]);

    $session = ClassSession::create([
        'timetable_entry_id' => $timetable->id,
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'session_date' => now()->toDateString(),
        'start_time' => '09:00',
        'end_time' => '10:30',
        'delivery_mode' => DeliveryMode::InCampus,
        'status' => SessionStatus::Scheduled,
    ]);

    $examination = Examination::create([
        'class_section_id' => $section->id,
        'batch_id' => $batch->id,
        'title' => 'Midterm',
        'exam_type' => 'midterm',
        'exam_date' => '2027-03-01',
        'max_marks' => 100,
        'passing_marks' => 50,
    ]);

    $post = Post::create([
        'type' => PostType::News,
        'title' => 'Welcome Term',
        'slug' => 'welcome-term',
        'body' => 'Term details.',
        'visibility' => ContentVisibility::Public,
        'audience_type' => 'all',
        'priority' => 'normal',
        'is_published' => true,
        'created_by' => $admin->id,
    ]);

    $activity = Activity::create([
        'title' => 'Hackathon',
        'slug' => 'hackathon',
        'description' => 'Coding event.',
        'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Public,
        'start_at' => now()->addDays(5),
        'target_audience' => 'all',
        'is_published' => true,
    ]);

    $achievement = Achievement::create([
        'activity_id' => $activity->id,
        'title' => 'Gold Medal',
        'slug' => 'gold-medal',
        'description' => 'Won first place.',
        'visibility' => ContentVisibility::Public,
        'is_published' => true,
    ]);

    $cmsPage = CmsPage::create([
        'slug' => 'about-test',
        'title' => 'About Test',
        'content' => 'Content body.',
        'is_published' => true,
    ]);

    $holiday = SchoolHoliday::create([
        'batch_id' => $batch->id,
        'date' => '2027-02-14',
        'title' => 'Founder Day',
    ]);

    $policy = AttendancePolicy::create([
        'batch_id' => $batch->id,
        'late_weight' => 0.5,
        'excused_counts_as' => 'exclude',
        'teacher_edit_window_hours' => 24,
        'min_attendance_percentage' => 75,
    ]);

    $scale = GradeScale::create([
        'name' => 'Default',
        'min_percentage' => 80,
        'max_percentage' => 100,
        'grade_letter' => 'A',
        'gpa_point' => 4.0,
        'is_passing' => true,
    ]);

    $videoLesson = VideoLesson::create([
        'class_section_id' => $section->id,
        'title' => 'Lesson 1',
        'drive_file_id' => 'drive-file-1',
        'available_from' => now()->subDay(),
        'available_until' => now()->addWeek(),
        'is_required' => true,
    ]);

    $faq = Faq::create([
        'category' => 'General',
        'question' => 'How to enroll?',
        'answer' => 'Use the portal.',
        'is_published' => true,
    ]);

    $contactMessage = ContactMessage::create([
        'name' => 'Jane',
        'email' => 'jane@example.com',
        'subject' => 'Question',
        'message' => 'Hello',
    ]);

    $material = ClassMaterial::create([
        'class_section_id' => $section->id,
        'title' => 'Syllabus PDF',
        'material_type' => 'pdf',
        'external_url' => 'https://example.com/syllabus.pdf',
    ]);

    SyncLog::create([
        'provider' => 'google_classroom',
        'action' => 'sync_roster',
        'local_type' => ClassSection::class,
        'local_id' => $section->id,
        'status' => 'failed',
        'attempts' => 1,
        'error_message' => 'Sample error',
    ]);

    $urls = [
        route('admin.dashboard'),
        route('admin.levels.index'),
        route('admin.levels.create'),
        route('admin.levels.show', $level),
        route('admin.levels.edit', $level),
        route('admin.batches.index'),
        route('admin.batches.create'),
        route('admin.batches.show', $batch),
        route('admin.batches.edit', $batch),
        route('admin.students.index'),
        route('admin.students.create'),
        route('admin.students.show', $student),
        route('admin.students.edit', $student),
        route('admin.teachers.index'),
        route('admin.teachers.create'),
        route('admin.teachers.show', $teacher),
        route('admin.teachers.edit', $teacher),
        route('admin.courses.index'),
        route('admin.courses.create'),
        route('admin.courses.show', $course),
        route('admin.courses.edit', $course),
        route('admin.offerings.index'),
        route('admin.offerings.create'),
        route('admin.offerings.show', $offering),
        route('admin.offerings.edit', $offering),
        route('admin.sections.index'),
        route('admin.sections.create'),
        route('admin.sections.show', $section),
        route('admin.sections.edit', $section),
        route('admin.enrollments.index'),
        route('admin.enrollments.create'),
        route('admin.enrollments.show', $enrollment),
        route('admin.enrollments.edit', $enrollment),
        route('admin.timetables.index'),
        route('admin.timetables.create'),
        route('admin.timetables.show', $timetable),
        route('admin.timetables.edit', $timetable),
        route('admin.examinations.index'),
        route('admin.examinations.create'),
        route('admin.examinations.show', $examination),
        route('admin.examinations.edit', $examination),
        route('admin.posts.index'),
        route('admin.posts.create'),
        route('admin.posts.show', $post),
        route('admin.posts.edit', $post),
        route('admin.activities.index'),
        route('admin.activities.create'),
        route('admin.activities.show', $activity),
        route('admin.activities.edit', $activity),
        route('admin.achievements.index'),
        route('admin.achievements.create'),
        route('admin.achievements.show', $achievement),
        route('admin.achievements.edit', $achievement),
        route('admin.cms-pages.index'),
        route('admin.cms-pages.create'),
        route('admin.cms-pages.show', $cmsPage),
        route('admin.cms-pages.edit', $cmsPage),
        route('admin.holidays.index'),
        route('admin.holidays.create'),
        route('admin.holidays.show', $holiday),
        route('admin.holidays.edit', $holiday),
        route('admin.attendance-policies.index'),
        route('admin.attendance-policies.create'),
        route('admin.attendance-policies.show', $policy),
        route('admin.attendance-policies.edit', $policy),
        route('admin.grade-scales.index'),
        route('admin.grade-scales.create'),
        route('admin.grade-scales.show', $scale),
        route('admin.grade-scales.edit', $scale),
        route('admin.teaching-assignments.index'),
        route('admin.teaching-assignments.create'),
        route('admin.teaching-assignments.show', $assignment),
        route('admin.teaching-assignments.edit', $assignment),
        route('admin.video-lessons.index'),
        route('admin.video-lessons.create'),
        route('admin.video-lessons.show', $videoLesson),
        route('admin.video-lessons.edit', $videoLesson),
        route('admin.faqs.index'),
        route('admin.faqs.create'),
        route('admin.faqs.show', $faq),
        route('admin.faqs.edit', $faq),
        route('admin.contact-messages.index'),
        route('admin.contact-messages.show', $contactMessage),
        route('admin.materials.index'),
        route('admin.materials.create'),
        route('admin.materials.show', $material),
        route('admin.materials.edit', $material),
        route('admin.sessions.index'),
        route('admin.sessions.show', $session),
        route('admin.reports.progress'),
        route('admin.reports.audit-logs'),
        route('admin.reports.sync-logs'),
        route('admin.integrations.index'),
    ];

    foreach ($urls as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});
