<?php

use App\Enums\ActivityStage;
use App\Enums\AttendanceStatus;
use App\Enums\ContentVisibility;
use App\Enums\DeliveryMode;
use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Enums\PostType;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Enums\VideoProgressStatus;
use App\Jobs\GrantDriveVideoAccessJob;
use App\Jobs\SyncClassroomRosterJob;
use App\Models\Activity;
use App\Models\AttendancePolicy;
use App\Models\AttendanceRecord;
use App\Models\Batch;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Examination;
use App\Models\GradeScale;
use App\Models\Level;
use App\Models\Post;
use App\Models\Room;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use App\Models\User;
use App\Models\VideoLesson;
use App\Models\VideoLessonProgress;
use App\Services\AttendanceCalculatorService;
use App\Services\EnrollmentService;
use App\Services\ExamGradingService;
use App\Services\TimetableConflictService;
use Illuminate\Support\Facades\Queue;

it('authenticates active users via school_id and rejects inactive users', function () {
    $activeUser = User::factory()->create([
        'school_id' => 'STU2026001',
        'role' => UserRole::Student,
        'status' => UserStatus::Active,
    ]);

    $this->post('/login', [
        'school_id' => 'STU2026001',
        'password' => 'password',
    ])->assertRedirect('/student/dashboard');

    $this->post('/logout');

    $activeUser->update(['status' => UserStatus::Inactive]);

    $this->post('/login', [
        'school_id' => 'STU2026001',
        'password' => 'password',
    ])->assertSessionHasErrors('school_id');
});

it('enforces admin role and creates student and teacher accounts', function () {
    $studentUser = User::factory()->create(['role' => UserRole::Student]);
    $this->actingAs($studentUser)->post('/admin/students', [])->assertForbidden();

    $admin = User::factory()->create([
        'school_id' => 'ADM001',
        'role' => UserRole::Admin,
        'must_change_password' => false,
    ]);

    $this->actingAs($admin)->post('/admin/students', [
        'name' => 'Alice Student',
        'google_email' => 'alice.student@gmail.com',
        'admission_date' => '2027-01-01',
    ])->assertRedirect();

    $studentUser = User::where('email', 'alice.student@gmail.com')->firstOrFail();
    expect($studentUser->school_id)->toMatch('/^stu\d{4,}$/');
    $this->assertDatabaseHas('users', [
        'id' => $studentUser->id,
        'email' => 'alice.student@gmail.com',
        'must_change_password' => true,
    ]);
    $this->assertDatabaseHas('students', [
        'student_code' => $studentUser->school_id,
        'google_email' => 'alice.student@gmail.com',
    ]);

    $this->actingAs($admin)->post('/admin/teachers', [
        'name' => 'Bob Teacher',
        'google_email' => 'bob.teacher@gmail.com',
        'hire_date' => '2027-01-01',
    ])->assertRedirect();

    $teacherUser = User::where('email', 'bob.teacher@gmail.com')->firstOrFail();
    expect($teacherUser->school_id)->toMatch('/^t\d{4,}$/');
    $this->assertDatabaseHas('teachers', [
        'teacher_code' => $teacherUser->school_id,
        'google_email' => 'bob.teacher@gmail.com',
    ]);

    // First login uses school_id as password and forces password change
    $this->post('/logout');
    $this->post('/login', [
        'school_id' => 'STU2027001',
        'password' => 'STU2027001',
    ])->assertRedirect('/profile');
        'school_id' => $studentUser->school_id,
        'password' => $studentUser->school_id,
    ])->assertRedirect('/dashboard');

    $this->get('/student/dashboard')->assertRedirect('/profile');

    $this->put('/password', [
        'current_password' => $studentUser->school_id,
        'password' => 'NewSecret123!',
        'password_confirmation' => 'NewSecret123!',
    ])->assertRedirect();

    expect(User::where('school_id', 'STU2027001')->first()->must_change_password)->toBeFalse();
    $this->get('/student/dashboard')->assertOk();
    expect($studentUser->fresh()->must_change_password)->toBeFalse();
});

it('rejects client-supplied school IDs when creating or updating student and teacher accounts', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Admin,
        'must_change_password' => false,
    ]);

    $this->actingAs($admin)->get(route('admin.students.create'))
        ->assertOk()
        ->assertSee('value="stu0001"', false)
        ->assertSee('disabled', false)
        ->assertDontSee('name="school_id"', false);
    $this->get(route('admin.teachers.create'))
        ->assertOk()
        ->assertSee('value="t0001"', false)
        ->assertSee('disabled', false)
        ->assertDontSee('name="school_id"', false);

    $studentResponse = $this->actingAs($admin)->post('/admin/students', [
        'school_id' => 'CUSTOM-STUDENT-ID',
        'name' => 'Rejected Student',
        'google_email' => 'rejected.student@example.com',
        'admission_date' => '2027-01-01',
    ]);
    $studentResponse->assertSessionHasErrors('school_id');
    $this->assertDatabaseMissing('users', ['email' => 'rejected.student@example.com']);

    $teacherResponse = $this->post('/admin/teachers', [
        'school_id' => 'CUSTOM-TEACHER-ID',
        'name' => 'Rejected Teacher',
        'google_email' => 'rejected.teacher@example.com',
        'hire_date' => '2027-01-01',
    ]);
    $teacherResponse->assertSessionHasErrors('school_id');
    $this->assertDatabaseMissing('users', ['email' => 'rejected.teacher@example.com']);

    $studentUser = User::factory()->create(['role' => UserRole::Student]);
    $student = Student::create([
        'user_id' => $studentUser->id,
        'student_code' => $studentUser->school_id,
        'admission_date' => '2027-01-01',
    ]);
    $studentResponse = $this->put(route('admin.students.update', $student), [
        'school_id' => 'CHANGED-STUDENT-ID',
        'name' => 'Existing Student',
        'academic_status' => 'active',
        'account_status' => 'active',
    ]);
    $studentResponse->assertSessionHasErrors('school_id');
    expect($studentUser->fresh()->school_id)->toBe($studentUser->school_id);

    $teacherUser = User::factory()->create(['role' => UserRole::Teacher]);
    $teacher = Teacher::create([
        'user_id' => $teacherUser->id,
        'teacher_code' => $teacherUser->school_id,
        'hire_date' => '2027-01-01',
    ]);
    $teacherResponse = $this->put(route('admin.teachers.update', $teacher), [
        'school_id' => 'CHANGED-TEACHER-ID',
        'name' => 'Existing Teacher',
        'employment_status' => 'active',
        'account_status' => 'active',
    ]);
    $teacherResponse->assertSessionHasErrors('school_id');
    expect($teacherUser->fresh()->school_id)->toBe($teacherUser->school_id);
});

it('handles enrollment capacity, waitlist, and Google sync jobs', function () {
    Queue::fake();

    $level = Level::create(['code' => 'L1', 'name' => 'Level 1']);
    $batch = Batch::create(['code' => 'B2027', 'name' => 'Batch 2027', 'start_date' => '2027-01-01']);
    $course = Course::create([
        'level_id' => $level->id,
        'code' => 'WD101',
        'title' => 'Web Dev',
        'slug' => 'web-dev',
        'short_description' => 'Intro',
        'is_published' => true,
    ]);
    $offering = CourseOffering::create([
        'course_id' => $course->id,
        'batch_id' => $batch->id,
        'title' => 'Web Dev 2027',
        'approval_mode' => 'auto',
        'is_published' => true,
    ]);
    $section = ClassSection::create([
        'course_offering_id' => $offering->id,
        'name' => 'WD-A',
        'delivery_mode' => DeliveryMode::InCampus,
        'capacity' => 1,
    ]);

    $s1User = User::factory()->create(['role' => UserRole::Student]);
    $s1 = Student::create(['user_id' => $s1User->id, 'student_code' => $s1User->school_id, 'admission_date' => '2027-01-01']);

    $s2User = User::factory()->create(['role' => UserRole::Student]);
    $s2 = Student::create(['user_id' => $s2User->id, 'student_code' => $s2User->school_id, 'admission_date' => '2027-01-01']);

    $service = app(EnrollmentService::class);
    $e1 = $service->enroll($s1, $section);
    $e2 = $service->enroll($s2, $section);

    expect($e1->status)->toBe(EnrollmentStatus::Confirmed);
    expect($e2->status)->toBe(EnrollmentStatus::Waitlisted);

    Queue::assertPushed(SyncClassroomRosterJob::class);
    Queue::assertPushed(GrantDriveVideoAccessJob::class);
});

it('detects timetable conflicts and skips holidays when generating sessions', function () {
    $batch = Batch::create(['code' => 'B2027B', 'name' => 'Batch 2027 B', 'start_date' => '2027-01-01']);
    $course = Course::create(['code' => 'CS101', 'title' => 'CS', 'slug' => 'cs', 'short_description' => 'Intro', 'is_published' => true]);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'CS 2027', 'is_published' => true]);
    $room1 = Room::create(['code' => 'R101', 'name' => 'Room 101', 'capacity' => 30, 'is_active' => true]);
    $room2 = Room::create(['code' => 'R102', 'name' => 'Room 102', 'capacity' => 30, 'is_active' => true]);
    $section1 = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'A', 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 20, 'room_id' => $room1->id]);
    $section2 = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'B', 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 20, 'room_id' => $room2->id]);

    $tUser = User::factory()->create(['role' => UserRole::Teacher]);
    $teacher = Teacher::create(['user_id' => $tUser->id, 'teacher_code' => $tUser->school_id, 'hire_date' => '2027-01-01']);

    $entry = TimetableEntry::create([
        'class_section_id' => $section1->id,
        'teacher_id' => $teacher->id,
        'day_of_week' => 1,
        'start_time' => '09:00',
        'end_time' => '11:00',
        'room_id' => $room1->id,
        'effective_from' => '2027-01-04',
        'effective_until' => '2027-01-11',
        'is_published' => true,
    ]);

    SchoolHoliday::create(['batch_id' => $batch->id, 'date' => '2027-01-11', 'title' => 'Holiday']);

    $service = app(TimetableConflictService::class);
    $created = $service->generateSessionsForEntry($entry);

    expect($created)->toBe(1);
    expect(fn () => $service->validateEntry([
        'class_section_id' => $section2->id,
        'teacher_id' => $teacher->id,
        'day_of_week' => 1,
        'start_time' => '10:00',
        'end_time' => '12:00',
        'room_id' => $room2->id,
        'effective_from' => '2027-01-04',
        'effective_until' => '2027-01-11',
    ]))->toThrow(DomainException::class);
});

it('calculates live attendance and video completion separately', function () {
    $batch = Batch::create(['code' => 'B2026', 'name' => 'Batch 2026', 'start_date' => '2026-01-01']);
    AttendancePolicy::create(['batch_id' => $batch->id, 'late_weight' => 0.50, 'excused_counts_as' => 'exclude']);

    $course = Course::create(['code' => 'AT101', 'title' => 'Attendance Test', 'slug' => 'at-101', 'short_description' => 'Test']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'AT 2026']);
    $section = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'A', 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 20]);

    $tUser = User::factory()->create(['role' => UserRole::Teacher]);
    $teacher = Teacher::create(['user_id' => $tUser->id, 'teacher_code' => $tUser->school_id, 'hire_date' => '2026-01-01']);

    $sUser = User::factory()->create(['role' => UserRole::Student]);
    $student = Student::create(['user_id' => $sUser->id, 'student_code' => $sUser->school_id, 'admission_date' => '2026-01-01']);

    $s1 = ClassSession::create(['class_section_id' => $section->id, 'teacher_id' => $teacher->id, 'session_date' => now()->subDays(2), 'start_time' => '09:00', 'end_time' => '10:00', 'delivery_mode' => DeliveryMode::InCampus, 'status' => SessionStatus::Completed]);
    $s2 = ClassSession::create(['class_section_id' => $section->id, 'teacher_id' => $teacher->id, 'session_date' => now()->subDay(), 'start_time' => '09:00', 'end_time' => '10:00', 'delivery_mode' => DeliveryMode::InCampus, 'status' => SessionStatus::Completed]);
    // Cancelled session should be excluded from denominator
    ClassSession::create(['class_section_id' => $section->id, 'teacher_id' => $teacher->id, 'session_date' => now()->subDays(3), 'start_time' => '09:00', 'end_time' => '10:00', 'delivery_mode' => DeliveryMode::InCampus, 'status' => SessionStatus::Cancelled]);

    AttendanceRecord::create(['class_session_id' => $s1->id, 'student_id' => $student->id, 'status' => AttendanceStatus::Present]);
    AttendanceRecord::create(['class_session_id' => $s2->id, 'student_id' => $student->id, 'status' => AttendanceStatus::Late]);

    $v1 = VideoLesson::create(['class_section_id' => $section->id, 'title' => 'V1', 'drive_file_id' => 'f1', 'available_from' => now()->subWeek(), 'available_until' => now()->addWeek(), 'is_required' => true]);
    VideoLesson::create(['class_section_id' => $section->id, 'title' => 'V2', 'drive_file_id' => 'f2', 'available_from' => now()->subWeek(), 'available_until' => now()->addWeek(), 'is_required' => true]);
    VideoLessonProgress::create(['video_lesson_id' => $v1->id, 'student_id' => $student->id, 'status' => VideoProgressStatus::Completed]);

    $calc = app(AttendanceCalculatorService::class);
    expect($calc->calculateLiveAttendancePercentage($student, $section))->toBe(75.0);
    expect($calc->calculateVideoCompletionPercentage($student, $section))->toBe(50.0);
});

it('grades exams, publishes results, and enforces student result privacy', function () {
    GradeScale::create(['name' => 'Default', 'min_percentage' => 80, 'max_percentage' => 100, 'grade_letter' => 'A', 'is_passing' => true]);

    $batch = Batch::create(['code' => 'B2026X', 'name' => 'Batch X', 'start_date' => '2026-01-01']);
    $course = Course::create(['code' => 'EX101', 'title' => 'Exam Test', 'slug' => 'ex-101', 'short_description' => 'Test']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'EX 2026']);
    $section = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'A', 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 20]);

    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $s1User = User::factory()->create(['role' => UserRole::Student]);
    $s1 = Student::create(['user_id' => $s1User->id, 'student_code' => $s1User->school_id, 'admission_date' => '2026-01-01']);
    $s2User = User::factory()->create(['role' => UserRole::Student]);
    Student::create(['user_id' => $s2User->id, 'student_code' => $s2User->school_id, 'admission_date' => '2026-01-01']);

    Enrollment::create(['student_id' => $s1->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);

    $exam = Examination::create([
        'class_section_id' => $section->id,
        'batch_id' => $batch->id,
        'title' => 'Final',
        'exam_type' => 'final',
        'exam_date' => '2026-12-01',
        'max_marks' => 100,
    ]);

    $grading = app(ExamGradingService::class);
    $result = $grading->recordResult($exam, $s1->id, 85, false, $admin);

    expect($result->grade)->toBe('A');
    expect($s1User->can('view', $result))->toBeFalse();

    $grading->submitForReview($exam, $admin);
    $grading->publish($exam, $admin);
    $result->refresh();

    expect($exam->fresh()->status)->toBe(ExamStatus::Published);
    expect($s1User->can('view', $result))->toBeTrue();
    expect($s2User->can('view', $result))->toBeFalse();
});

it('filters public vs private posts and pre/post activities', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $student = User::factory()->create(['role' => UserRole::Student]);

    Post::create([
        'type' => PostType::Announcement,
        'title' => 'Private Notice',
        'slug' => 'private-notice',
        'body' => 'Students only',
        'visibility' => ContentVisibility::Private,
        'is_published' => true,
        'created_by' => $admin->id,
    ]);

    Post::create([
        'type' => PostType::News,
        'title' => 'Public News',
        'slug' => 'public-news',
        'body' => 'Open to all',
        'visibility' => ContentVisibility::Public,
        'is_published' => true,
        'created_by' => $admin->id,
    ]);

    Activity::create([
        'title' => 'Science Fair',
        'slug' => 'science-fair',
        'description' => 'Join now',
        'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Private,
        'start_at' => now()->addWeek(),
        'is_published' => true,
    ]);

    expect(Post::publishedPublic()->count())->toBe(1);
    expect(Post::visibleTo($student)->count())->toBe(2);
    expect(Activity::publishedPublic()->count())->toBe(0);
    expect(Activity::visibleTo($student)->count())->toBe(1);
});

it('allows admin attendance override with audit log and evaluates academic progress', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $batch = Batch::create(['code' => 'B2027P', 'name' => 'Batch P', 'start_date' => '2027-01-01']);
    $course = Course::create(['code' => 'PR101', 'title' => 'Progress', 'slug' => 'progress', 'short_description' => 'Test']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'Progress 2027']);
    $section = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'A', 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 20]);

    $tUser = User::factory()->create(['role' => UserRole::Teacher]);
    $teacher = Teacher::create(['user_id' => $tUser->id, 'teacher_code' => $tUser->school_id, 'hire_date' => '2027-01-01']);

    $sUser = User::factory()->create(['role' => UserRole::Student]);
    $student = Student::create(['user_id' => $sUser->id, 'student_code' => $sUser->school_id, 'admission_date' => '2027-01-01']);
    Enrollment::create(['student_id' => $student->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);

    $session = ClassSession::create([
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'session_date' => now()->subDay()->toDateString(),
        'start_time' => '09:00',
        'end_time' => '10:00',
        'delivery_mode' => DeliveryMode::InCampus,
        'status' => SessionStatus::Completed,
    ]);

    $this->actingAs($admin)->post("/admin/sessions/{$session->id}/override-attendance", [
        'student_id' => $student->id,
        'status' => 'absent',
        'reason' => 'Verified absence',
    ])->assertRedirect();

    $this->assertDatabaseHas('audit_logs', ['action' => 'attendance_override', 'reason' => 'Verified absence']);

    $progress = app(\App\Services\AcademicProgressService::class)->evaluate($student, $section);
    expect($progress['live_attendance_percentage'])->toBe(0.0);
    expect($progress['is_at_risk'])->toBeTrue();
});

it('records student video lesson completion and runs database seeder', function () {
    $this->seed();
    $this->assertDatabaseHas('users', ['school_id' => 'ADM001', 'role' => 'admin']);
    $this->assertDatabaseHas('cms_pages', ['slug' => 'about-us']);

    $batch = Batch::create(['code' => 'BV1', 'name' => 'Batch V1', 'start_date' => '2027-01-01']);
    $course = Course::create(['code' => 'VID101', 'title' => 'Video Course', 'slug' => 'vid-101', 'short_description' => 'Test']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'Vid 2027']);
    $section = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'V-A', 'delivery_mode' => DeliveryMode::Video, 'capacity' => 50]);

    $lesson = VideoLesson::create([
        'class_section_id' => $section->id,
        'title' => 'Lesson 1',
        'drive_file_id' => 'drive-123',
        'available_from' => now()->subDay(),
        'available_until' => now()->addWeek(),
    ]);

    $sUser = User::factory()->create(['role' => UserRole::Student, 'must_change_password' => false]);
    $student = Student::create(['user_id' => $sUser->id, 'student_code' => $sUser->school_id, 'admission_date' => '2027-01-01']);
    Enrollment::create(['student_id' => $student->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);

    $this->actingAs($sUser)->post("/student/video-lessons/{$lesson->id}/complete", [
        'checkpoint_score' => 95,
    ])->assertRedirect();

    $this->assertDatabaseHas('video_lesson_progress', [
        'video_lesson_id' => $lesson->id,
        'student_id' => $student->id,
        'status' => VideoProgressStatus::Completed->value,
    ]);
});

it('requires two-step OTP verification on login when enabled', function () {
    \Illuminate\Support\Facades\Notification::fake();

    $user = User::factory()->create([
        'school_id' => 'ADM002',
        'role' => UserRole::Admin,
        'two_factor_enabled' => true,
        'must_change_password' => false,
    ]);

    $this->post('/login', [
        'school_id' => 'ADM002',
        'password' => 'password',
    ])->assertRedirect(route('two-factor.login', absolute: false));

    $this->assertGuest();

    $issuedCode = null;
    \Illuminate\Support\Facades\Notification::assertSentTo(
        $user,
        \App\Notifications\LoginOtpNotification::class,
        function ($notification) use (&$issuedCode) {
            $issuedCode = $notification->code;

            return true;
        }
    );

    expect($issuedCode)->toHaveLength(6);

    $this->post('/two-factor-challenge', ['code' => '000000'])
        ->assertSessionHasErrors('code');
    $this->assertGuest();

    $this->post('/two-factor-challenge', ['code' => $issuedCode])
        ->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($user);

    $this->post('/two-factor/toggle')->assertRedirect();
    expect($user->fresh()->two_factor_enabled)->toBeFalse();
});

it('handles public contact messages and admin faq management', function () {
    $this->post('/contact', [
        'name' => 'Visitor Name',
        'email' => 'visitor@example.com',
        'subject' => 'Admission Inquiry',
        'message' => 'When does Batch 2027 open?',
    ])->assertRedirect(route('public.contact', absolute: false));

    $this->assertDatabaseHas('contact_messages', [
        'email' => 'visitor@example.com',
        'status' => 'new',
    ]);

    $message = \App\Models\ContactMessage::first();
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);

    $this->actingAs($admin)->put("/admin/contact-messages/{$message->id}", [
        'status' => 'resolved',
        'admin_notes' => 'Replied by email.',
    ])->assertRedirect();

    expect($message->fresh()->status)->toBe('resolved');
    expect($message->fresh()->replied_by)->toBe($admin->id);

    $this->actingAs($admin)->post('/admin/faqs', [
        'category' => 'General',
        'question' => 'Is there an online class option?',
        'answer' => 'Yes, we offer in-campus, online, and video classes.',
        'sort_order' => 1,
        'is_published' => true,
    ])->assertRedirect();

    $this->assertDatabaseHas('faqs', ['question' => 'Is there an online class option?']);
});

it('redirects dashboard by role, filters post audiences, promotes waitlist, and notifies on session cancel', function () {
    \Illuminate\Support\Facades\Notification::fake();

    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $tUser = User::factory()->create(['role' => UserRole::Teacher, 'must_change_password' => false]);
    $teacher = Teacher::create(['user_id' => $tUser->id, 'teacher_code' => $tUser->school_id, 'hire_date' => '2027-01-01']);

    $s1User = User::factory()->create(['role' => UserRole::Student, 'must_change_password' => false]);
    $s1 = Student::create(['user_id' => $s1User->id, 'student_code' => $s1User->school_id, 'admission_date' => '2027-01-01']);
    $s2User = User::factory()->create(['role' => UserRole::Student, 'must_change_password' => false]);
    $s2 = Student::create(['user_id' => $s2User->id, 'student_code' => $s2User->school_id, 'admission_date' => '2027-01-01']);

    $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin/dashboard');
    $this->actingAs($tUser)->get('/dashboard')->assertRedirect('/teacher/dashboard');
    $this->actingAs($s1User)->get('/dashboard')->assertRedirect('/student/dashboard');

    // Post audience filtering
    Post::create([
        'type' => PostType::Announcement,
        'title' => 'Teachers Only',
        'slug' => 'teachers-only',
        'body' => 'Staff meeting',
        'visibility' => ContentVisibility::Private,
        'audience_type' => 'teachers',
        'is_published' => true,
        'created_by' => $admin->id,
    ]);
    expect(Post::visibleTo($s1User)->count())->toBe(0);
    expect(Post::visibleTo($tUser)->count())->toBe(1);

    // Waitlist promotion & session cancel notification
    $batch = Batch::create(['code' => 'BW1', 'name' => 'Batch W1', 'start_date' => '2027-01-01']);
    $course = Course::create(['code' => 'WL101', 'title' => 'Waitlist', 'slug' => 'wl-101', 'short_description' => 'Test']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'WL 2027', 'approval_mode' => 'auto', 'is_published' => true]);
    $section = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'A', 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 1]);

    $enrollmentService = app(EnrollmentService::class);
    $e1 = $enrollmentService->enroll($s1, $section);
    $e2 = $enrollmentService->enroll($s2, $section);
    expect($e2->status)->toBe(EnrollmentStatus::Waitlisted);

    $enrollmentService->withdraw($e1, 'Schedule change');
    expect($e2->fresh()->status)->toBe(EnrollmentStatus::Confirmed);

    $session = ClassSession::create([
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'session_date' => now()->toDateString(),
        'start_time' => '09:00',
        'end_time' => '10:00',
        'delivery_mode' => DeliveryMode::InCampus,
        'status' => SessionStatus::Scheduled,
    ]);

    $this->actingAs($admin)->patch("/admin/sessions/{$session->id}", [
        'status' => 'cancelled',
        'cancellation_reason' => 'Holiday',
    ])->assertRedirect();

    \Illuminate\Support\Facades\Notification::assertSentTo($tUser, \App\Notifications\SessionRescheduledNotification::class);
    \Illuminate\Support\Facades\Notification::assertSentTo($s2User, \App\Notifications\SessionRescheduledNotification::class);

    // Teacher cannot mark attendance on cancelled session
    \App\Models\TeachingAssignment::create(['teacher_id' => $teacher->id, 'class_section_id' => $section->id, 'assigned_at' => now()]);
    $this->actingAs($tUser)->post("/teacher/attendance/{$session->id}", [
        'records' => [['student_id' => $s2->id, 'status' => 'present']],
    ])->assertSessionHasErrors('attendance');
});

it('supports class materials, result csv download, activity attendance, integrations, and notifications', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $tUser = User::factory()->create(['role' => UserRole::Teacher, 'must_change_password' => false]);
    $teacher = Teacher::create(['user_id' => $tUser->id, 'teacher_code' => $tUser->school_id, 'hire_date' => '2027-01-01']);

    $sUser = User::factory()->create(['role' => UserRole::Student, 'must_change_password' => false]);
    $student = Student::create(['user_id' => $sUser->id, 'student_code' => $sUser->school_id, 'admission_date' => '2027-01-01']);

    $batch = Batch::create(['code' => 'BM1', 'name' => 'Batch M1', 'start_date' => '2027-01-01']);
    $course = Course::create(['code' => 'MAT101', 'title' => 'Materials', 'slug' => 'materials', 'short_description' => 'Test']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'Mat 2027']);
    $section = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'A', 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 20]);

    \App\Models\TeachingAssignment::create(['teacher_id' => $teacher->id, 'class_section_id' => $section->id, 'assigned_at' => now()]);
    Enrollment::create(['student_id' => $student->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);

    // Teacher creates class material
    $this->actingAs($tUser)->post('/teacher/materials', [
        'class_section_id' => $section->id,
        'title' => 'Week 1 Slides',
        'material_type' => 'pdf',
        'external_url' => 'https://drive.google.com/example',
    ])->assertRedirect();

    $this->assertDatabaseHas('class_materials', ['title' => 'Week 1 Slides']);

    // Student downloads published exam result CSV
    $exam = Examination::create([
        'class_section_id' => $section->id,
        'batch_id' => $batch->id,
        'title' => 'Midterm',
        'exam_type' => 'midterm',
        'exam_date' => '2027-03-01',
        'max_marks' => 100,
        'status' => ExamStatus::Published,
    ]);
    $result = \App\Models\ExamResult::create([
        'examination_id' => $exam->id,
        'student_id' => $student->id,
        'obtained_marks' => 92,
        'grade' => 'A+',
        'result_status' => 'pass',
    ]);

    $this->actingAs($sUser)->get("/student/results/{$result->id}/download")
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    // Admin marks activity attendance & updates integration
    $activity = Activity::create([
        'title' => 'Workshop',
        'slug' => 'workshop',
        'description' => 'Hands-on',
        'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Private,
        'start_at' => now()->addDay(),
        'is_published' => true,
    ]);
    \App\Models\ActivityRegistration::create([
        'activity_id' => $activity->id,
        'student_id' => $student->id,
        'registered_at' => now(),
    ]);

    $this->actingAs($admin)->post("/admin/activities/{$activity->id}/attendance", [
        'attendance' => [['student_id' => $student->id, 'attended' => true]],
    ])->assertRedirect();

    $this->assertDatabaseHas('activity_registrations', ['activity_id' => $activity->id, 'student_id' => $student->id, 'attended' => true]);

    $this->actingAs($admin)->put('/admin/integrations/google_classroom', [
        'is_active' => true,
        'config_json' => ['client_id' => 'test-client'],
    ])->assertRedirect();

    $this->assertDatabaseHas('external_integrations', ['provider' => 'google_classroom', 'is_active' => true]);

    // Notifications mark-all-read
    $sUser->notify(new \App\Notifications\ExamResultsPublishedNotification($exam));
    expect($sUser->unreadNotifications()->count())->toBe(1);

    $this->actingAs($sUser)->post('/notifications/read-all')->assertRedirect();
    expect($sUser->unreadNotifications()->count())->toBe(0);
});

it('rejects past dates and out-of-range numbers in admin validation', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);

    $this->actingAs($admin)->post('/admin/batches', [
        'code' => 'PAST1',
        'name' => 'Past Batch',
        'start_date' => '2020-01-01',
    ])->assertSessionHasErrors('start_date');

    $this->actingAs($admin)->post('/admin/levels', [
        'code' => 'OVR1',
        'name' => 'Overflow Level',
        'sort_order' => 70000,
    ])->assertSessionHasErrors('sort_order');

    $this->actingAs($admin)->post('/admin/holidays', [
        'date' => '2020-01-01',
        'title' => 'Old Holiday',
    ])->assertSessionHasErrors('date');
});

it('stores video lesson duration in hours and minutes and formats it', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $batch = Batch::create(['code' => 'BVH1', 'name' => 'Batch VH1', 'start_date' => '2027-01-01']);
    $course = Course::create(['code' => 'VH101', 'title' => 'Video Hrs', 'slug' => 'vh-101', 'short_description' => 'Test']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'VH 2027']);
    $section = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'A', 'delivery_mode' => DeliveryMode::Video, 'capacity' => 20]);

    $this->actingAs($admin)->post('/admin/video-lessons', [
        'class_section_id' => $section->id,
        'title' => 'Long Lesson',
        'drive_file_id' => 'drive-long',
        'duration_hours' => 2,
        'duration_minutes' => 15,
        'available_from' => now()->addDay()->toDateString(),
        'available_until' => now()->addWeek()->toDateString(),
        'sort_order' => 1,
    ])->assertRedirect();

    $lesson = VideoLesson::where('title', 'Long Lesson')->firstOrFail();
    expect($lesson->formatted_duration)->toBe('2 hrs 15 mins');

    // Reject minutes >= 60
    $this->actingAs($admin)->post('/admin/video-lessons', [
        'class_section_id' => $section->id,
        'title' => 'Invalid Minutes',
        'drive_file_id' => 'drive-bad',
        'duration_hours' => 1,
        'duration_minutes' => 75,
        'available_from' => now()->addDay()->toDateString(),
        'available_until' => now()->addWeek()->toDateString(),
    ])->assertSessionHasErrors('duration_minutes');
});

it('auto-assigns sort_order on create and supports query sort filters', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);

    $this->actingAs($admin)->post('/admin/levels', ['code' => 'SL1', 'name' => 'Alpha'])->assertRedirect();
    $this->actingAs($admin)->post('/admin/levels', ['code' => 'SL2', 'name' => 'Beta'])->assertRedirect();

    expect(\App\Models\Level::where('code', 'SL1')->value('sort_order'))->toBe(1);
    expect(\App\Models\Level::where('code', 'SL2')->value('sort_order'))->toBe(2);

    Course::create(['code' => 'Z1', 'title' => 'Zebra Course', 'slug' => 'zebra', 'short_description' => 'Z', 'is_published' => true]);
    Course::create(['code' => 'A1', 'title' => 'Alpha Course', 'slug' => 'alpha', 'short_description' => 'A', 'is_published' => true]);

    $this->get('/courses?sort=name_asc')
        ->assertOk()
        ->assertSeeInOrder(['Alpha Course', 'Zebra Course']);

    $this->get('/courses?sort=name_desc')
        ->assertOk()
        ->assertSeeInOrder(['Zebra Course', 'Alpha Course']);
});
