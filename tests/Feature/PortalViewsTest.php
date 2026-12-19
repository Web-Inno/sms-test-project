<?php

use App\Enums\ActivityStage;
use App\Enums\ContentVisibility;
use App\Enums\DeliveryMode;
use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\Batch;
use App\Models\ClassMaterial;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\ExamResult;
use App\Models\Examination;
use App\Models\Room;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use App\Models\TimetableEntry;
use App\Models\User;
use App\Models\VideoLesson;

function portalStudent(): Student
{
    $user = User::factory()->create([
        'role' => UserRole::Student,
        'must_change_password' => false,
    ]);

    return Student::create([
        'user_id' => $user->id,
        'student_code' => $user->school_id,
        'google_email' => $user->email,
        'admission_date' => today()->toDateString(),
    ]);
}

function portalTeacher(): array
{
    $user = User::factory()->create([
        'role' => UserRole::Teacher,
        'must_change_password' => false,
    ]);

    $teacher = Teacher::create([
        'user_id' => $user->id,
        'teacher_code' => $user->school_id,
        'hire_date' => today()->toDateString(),
        'employment_status' => 'active',
    ]);

    return [$user, $teacher];
}

function portalSection(): array
{
    $suffix = uniqid();

    $batch = Batch::create([
        'code' => 'PB'.$suffix,
        'name' => 'Portal Batch '.$suffix,
        'start_date' => today()->toDateString(),
    ]);

    $course = Course::create([
        'code' => 'PC'.$suffix,
        'title' => 'Portal Course '.$suffix,
        'slug' => 'portal-course-'.strtolower($suffix),
        'short_description' => 'Portal test course',
        'is_published' => true,
    ]);

    $offering = CourseOffering::create([
        'course_id' => $course->id,
        'batch_id' => $batch->id,
        'title' => 'Portal Offering '.$suffix,
        'approval_mode' => 'auto',
        'is_published' => true,
    ]);

    $section = ClassSection::create([
        'course_offering_id' => $offering->id,
        'name' => 'Section A',
        'delivery_mode' => DeliveryMode::InCampus,
        'capacity' => 10,
        'is_active' => true,
    ]);

    return [$batch, $course, $offering, $section];
}

it('renders all student portal views with their data', function () {
    $student = portalStudent();
    [, $teacher] = portalTeacher();
    [$batch, $course, $offering, $section] = portalSection();

    Enrollment::create([
        'student_id' => $student->id,
        'class_section_id' => $section->id,
        'status' => EnrollmentStatus::Confirmed,
    ]);

    TimetableEntry::create([
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'day_of_week' => 1,
        'start_time' => '09:00',
        'end_time' => '10:00',
        'effective_from' => today()->toDateString(),
        'effective_until' => today()->addMonth()->toDateString(),
        'is_published' => true,
    ]);

    ClassSession::create([
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'session_date' => today()->toDateString(),
        'start_time' => '00:00',
        'end_time' => '23:59',
        'delivery_mode' => DeliveryMode::InCampus,
        'status' => SessionStatus::Scheduled,
    ]);

    $material = ClassMaterial::create([
        'class_section_id' => $section->id,
        'title' => 'Portal Material',
        'description' => 'Material description',
        'material_type' => 'pdf',
        'external_url' => 'https://example.com/material',
        'published_at' => now()->subHour(),
    ]);

    $lesson = VideoLesson::create([
        'class_section_id' => $section->id,
        'title' => 'Portal Video Lesson',
        'description' => 'Lesson description',
        'drive_file_id' => 'portal-drive-file',
        'available_from' => now()->subDay(),
        'available_until' => now()->addDay(),
        'is_required' => true,
        'is_published' => true,
    ]);

    Activity::create([
        'title' => 'Portal Student Activity',
        'slug' => 'portal-student-activity',
        'description' => 'Activity description',
        'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Private,
        'start_at' => now()->addDay(),
        'registration_deadline' => now()->addHours(12),
        'max_participants' => 5,
        'target_audience' => 'students',
        'is_published' => true,
    ]);

    $exam = Examination::create([
        'class_section_id' => $section->id,
        'batch_id' => $batch->id,
        'title' => 'Portal Final Exam',
        'exam_type' => 'final',
        'exam_date' => today()->toDateString(),
        'max_marks' => 100,
        'passing_marks' => 40,
        'status' => ExamStatus::Published,
        'published_at' => now(),
    ]);

    $result = ExamResult::create([
        'examination_id' => $exam->id,
        'student_id' => $student->id,
        'obtained_marks' => 80,
        'grade' => 'A',
        'result_status' => 'pass',
        'remarks' => 'Great work',
    ]);

    $this->actingAs($student->user);

    $this->get(route('student.dashboard'))->assertOk()->assertSee('Welcome');
    $this->get(route('student.courses.index'))->assertOk()->assertSee($course->title);
    $this->get(route('student.courses.show', $offering))->assertOk()->assertSee($section->name);
    $this->get(route('student.results.index'))->assertOk()->assertSee($exam->title);
    $this->get(route('student.results.show', $result))->assertOk()->assertSee('Great work');
    $this->get(route('student.results.download', $result))->assertOk();
    $this->get(route('student.timetable.index'))->assertOk()->assertSee($course->title);
    $this->get(route('student.materials.index'))->assertOk()->assertSee($material->title);
    $this->get(route('student.materials.show', $material))->assertOk()->assertSee('Material description');
    $this->get(route('student.activities.index'))->assertOk()->assertSee('Portal Student Activity');
    $this->get(route('student.video-lessons.index'))->assertOk()->assertSee($lesson->title);
    $this->get(route('student.video-lessons.show', $lesson))->assertOk()->assertSee('Lesson description');
});

it('renders all teacher portal views with their data', function () {
    [$user, $teacher] = portalTeacher();
    [$batch, $course, $offering, $section] = portalSection();
    $student = portalStudent();

    TeachingAssignment::create([
        'teacher_id' => $teacher->id,
        'class_section_id' => $section->id,
        'is_primary' => true,
        'assigned_at' => now(),
    ]);

    Enrollment::create([
        'student_id' => $student->id,
        'class_section_id' => $section->id,
        'status' => EnrollmentStatus::Confirmed,
    ]);

    $room = Room::create([
        'code' => 'PR'.uniqid(),
        'name' => 'Portal Room',
        'capacity' => 30,
        'is_active' => true,
    ]);

    TimetableEntry::create([
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'day_of_week' => 1,
        'start_time' => '09:00',
        'end_time' => '10:00',
        'room_id' => $room->id,
        'effective_from' => today()->toDateString(),
        'effective_until' => today()->addMonth()->toDateString(),
        'is_published' => true,
    ]);

    $session = ClassSession::create([
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'session_date' => today()->toDateString(),
        'start_time' => '00:00',
        'end_time' => '23:59',
        'delivery_mode' => DeliveryMode::InCampus,
        'status' => SessionStatus::Scheduled,
    ]);

    $exam = Examination::create([
        'class_section_id' => $section->id,
        'batch_id' => $batch->id,
        'title' => 'Portal Teacher Exam',
        'exam_type' => 'midterm',
        'exam_date' => today()->toDateString(),
        'max_marks' => 100,
        'passing_marks' => 40,
        'status' => ExamStatus::Draft,
    ]);

    ClassMaterial::create([
        'class_section_id' => $section->id,
        'title' => 'Portal Teacher Material',
        'description' => 'Teacher material description',
        'material_type' => 'link',
        'external_url' => 'https://example.com/teacher-material',
        'published_at' => now()->subHour(),
    ]);

    $this->actingAs($user);

    $this->get(route('teacher.dashboard'))->assertOk()->assertSee('Welcome');
    $this->get(route('teacher.sections.index'))->assertOk()->assertSee($section->name);
    $this->get(route('teacher.sections.show', $section))->assertOk()->assertSee($student->user->name);
    $this->get(route('teacher.attendance.index'))->assertOk()->assertSee($course->title);
    $this->get(route('teacher.attendance.show', $session))->assertOk()->assertSee($student->user->name);
    $this->get(route('teacher.examinations.index'))->assertOk()->assertSee($exam->title);
    $this->get(route('teacher.examinations.show', $exam))->assertOk()->assertSee($student->user->name);
    $this->get(route('teacher.timetable.index'))->assertOk()->assertSee($course->title);
    $this->get(route('teacher.materials.index'))->assertOk()->assertSee('Portal Teacher Material');
    $this->get(route('teacher.materials.create'))->assertOk()->assertSee($section->name);
});

it('filters student activity listing with the same audience rule used by registration', function () {
    $student = portalStudent();
    [$teacherUser, $teacher] = portalTeacher();

    $teacherOnly = Activity::create([
        'title' => 'Teacher Only Retreat',
        'slug' => 'teacher-only-retreat',
        'description' => 'For teachers',
        'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Public,
        'start_at' => now()->addDay(),
        'registration_deadline' => now()->addHours(12),
        'target_audience' => 'teachers',
        'is_published' => true,
    ]);

    $studentVisible = Activity::create([
        'title' => 'Student Open Workshop',
        'slug' => 'student-open-workshop',
        'description' => 'For students',
        'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Private,
        'start_at' => now()->addDay(),
        'registration_deadline' => now()->addHours(12),
        'target_audience' => 'students',
        'is_published' => true,
    ]);

    expect(Activity::visibleTo($student->user)->pluck('id')->all())
        ->toContain($studentVisible->id)
        ->not->toContain($teacherOnly->id);

    expect(Activity::visibleTo($teacherUser)->pluck('id')->all())
        ->toContain($teacherOnly->id)
        ->not->toContain($studentVisible->id);

    $this->actingAs($student->user)
        ->get(route('student.activities.index'))
        ->assertOk()
        ->assertSee('Student Open Workshop')
        ->assertDontSee('Teacher Only Retreat');
});
