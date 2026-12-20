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
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\Models\AttendancePolicy;
use App\Models\AttendanceRecord;
use App\Models\Batch;
use App\Models\ClassMaterial;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Examination;
use App\Models\ExternalIntegration;
use App\Models\GradeScale;
use App\Models\Post;
use App\Models\Room;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\SyncLog;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use App\Models\TimetableEntry;
use App\Models\User;
use App\Models\VideoLesson;
use App\Models\VideoLessonProgress;
use App\Notifications\ExamResultsPublishedNotification;
use App\Services\AcademicProgressService;
use App\Services\AttendanceCalculatorService;
use App\Services\CoursePrerequisiteService;
use App\Services\EnrollmentService;
use App\Services\ExamGradingService;
use App\Services\GradeScaleService;
use App\Services\HolidayService;
use App\Services\SessionSchedulingService;
use App\Services\Google\ClassroomService;
use App\Services\Google\DriveService;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

function smsAdmin(): User
{
    return User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
}

function smsStudent(array $userOverrides = []): Student
{
    $user = User::factory()->create(array_merge([
        'role' => UserRole::Student,
        'must_change_password' => false,
    ], $userOverrides));

    return Student::create([
        'user_id' => $user->id,
        'student_code' => $user->school_id,
        'google_email' => $user->email,
        'admission_date' => today()->toDateString(),
    ]);
}

function smsTeacher(array $userOverrides = []): array
{
    $user = User::factory()->create(array_merge([
        'role' => UserRole::Teacher,
        'must_change_password' => false,
    ], $userOverrides));

    $teacher = Teacher::create([
        'user_id' => $user->id,
        'teacher_code' => $user->school_id,
        'hire_date' => today()->toDateString(),
        'employment_status' => 'active',
    ]);

    return [$user, $teacher];
}

function smsSection(array $offeringOverrides = [], array $sectionOverrides = []): array
{
    $code = Str::upper(Str::random(6));

    $batch = Batch::create([
        'code' => 'B'.$code,
        'name' => 'Batch '.$code,
        'start_date' => today()->toDateString(),
    ]);

    $course = Course::create([
        'code' => 'C'.$code,
        'title' => 'Course '.$code,
        'slug' => 'course-'.strtolower($code),
        'short_description' => 'Test',
        'is_published' => true,
    ]);

    $offering = CourseOffering::create(array_merge([
        'course_id' => $course->id,
        'batch_id' => $batch->id,
        'title' => 'Offering '.$code,
        'approval_mode' => 'auto',
        'is_published' => true,
    ], $offeringOverrides));

    $section = ClassSection::create(array_merge([
        'course_offering_id' => $offering->id,
        'name' => 'Section '.$code,
        'delivery_mode' => DeliveryMode::InCampus,
        'capacity' => 10,
    ], $sectionOverrides));

    return [$batch, $course, $offering, $section];
}

function smsRoom(string $code = null, ?int $capacity = 30): Room
{
    $code ??= Str::upper(Str::random(6));

    return Room::create([
        'code' => 'R'.$code,
        'name' => 'Room '.$code,
        'capacity' => $capacity,
        'is_active' => true,
    ]);
}

function smsSession(ClassSection $section, Teacher $teacher, string $date, string $start = '09:00', string $end = '10:00', SessionStatus $status = SessionStatus::Completed): ClassSession
{
    return ClassSession::create([
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'session_date' => $date,
        'start_time' => $start,
        'end_time' => $end,
        'delivery_mode' => DeliveryMode::InCampus,
        'status' => $status,
    ]);
}

it('rejects overlapping grade scale bands and resolves legacy overlaps deterministically', function () {
    $admin = smsAdmin();
    GradeScale::create(['name' => 'Low', 'min_percentage' => 0, 'max_percentage' => 60, 'grade_letter' => 'F', 'is_passing' => false]);

    $this->actingAs($admin)->post('/admin/grade-scales', [
        'name' => 'Mid',
        'min_percentage' => 60,
        'max_percentage' => 75,
        'grade_letter' => 'C',
    ])->assertSessionHasErrors('min_percentage');

    expect(GradeScale::count())->toBe(1);

    GradeScale::create(['name' => 'Wide', 'min_percentage' => 50, 'max_percentage' => 100, 'grade_letter' => 'B']);
    $rare = GradeScale::create(['name' => 'Narrow', 'min_percentage' => 50, 'max_percentage' => 90, 'grade_letter' => 'C']);

    $resolved = app(GradeScaleService::class)->resolve(75);
    expect($resolved->grade_letter)->toBe('B');
    expect($resolved->id)->not->toBe($rare->id);
});

it('enforces exam workflow, passing marks, recalculation guard, and absent exam averaging', function () {
    Notification::fake();
    $admin = smsAdmin();
    $student = smsStudent();
    $student2 = smsStudent();
    [$batch, $course, $offering, $section] = smsSection();

    foreach ([$student, $student2] as $s) {
        Enrollment::create(['student_id' => $s->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);
    }

    $exam = Examination::create([
        'class_section_id' => $section->id,
        'batch_id' => $batch->id,
        'title' => 'Final',
        'exam_type' => 'final',
        'exam_date' => today()->toDateString(),
        'max_marks' => 100,
    ]);

    $grading = app(ExamGradingService::class);

    expect(fn () => $grading->publish($exam, $admin))->toThrow(DomainException::class);

    $fail = $grading->recordResult($exam, $student->id, 30, false, $admin);
    expect($fail->result_status)->toBe('fail');

    $pass = $grading->recordResult($exam, $student2->id, 40, false, $admin);
    expect($pass->result_status)->toBe('pass');

    $grading->submitForReview($exam, $admin);

    expect(fn () => $grading->updateExamination($exam->fresh(), ['max_marks' => 20, 'passing_marks' => 30], $admin, true))->toThrow(DomainException::class);
    expect(fn () => $grading->updateExamination($exam->fresh(), ['max_marks' => 20, 'passing_marks' => 8], $admin))->toThrow(DomainException::class);
    $grading->updateExamination($exam->fresh(), ['max_marks' => 20, 'passing_marks' => 8], $admin, true);
    expect($pass->fresh()->obtained_marks)->toBe(20.0);
    expect($pass->fresh()->result_status)->toBe('pass');

    $grading->publish($exam, $admin);
    $grading->publish($exam->fresh(), $admin);

    expect($exam->fresh()->status)->toBe(ExamStatus::Published);
    expect(\App\Models\AuditLog::where('action', 'examination_published')->count())->toBe(1);
    Notification::assertSentToTimes($student->user, ExamResultsPublishedNotification::class, 1);
    expect(fn () => $grading->updateExamination($exam->fresh(), ['max_marks' => 30, 'passing_marks' => 10], $admin, true))->toThrow(DomainException::class);

    $absent = Examination::create([
        'class_section_id' => $section->id,
        'batch_id' => $batch->id,
        'title' => 'Quiz',
        'exam_type' => 'quiz',
        'exam_date' => today()->toDateString(),
        'max_marks' => 10,
    ]);
    $grading->recordResult($absent, $student->id, null, true, $admin);
    expect($student->examResults()->where('examination_id', $absent->id)->value('result_status'))->toBe('absent');
    $absent->update(['status' => ExamStatus::Published]);

    $progress = app(AcademicProgressService::class)->evaluate($student2, $section);
    expect($progress['average_exam_percentage'])->toBe(50.0);
});

it('validates enrollment prerequisites, windows, timetable conflicts, and approval after window closes', function () {
    $service = app(EnrollmentService::class);
    $student = smsStudent();

    [$prereqBatch, $prereqCourse, , $prereqSection] = smsSection();
    [$batch, $course, $offering, $section] = smsSection();
    app(CoursePrerequisiteService::class)->sync($course, [$prereqCourse->id]);

    expect(fn () => $service->enroll($student, $section))->toThrow(DomainException::class);

    Enrollment::create([
        'student_id' => $student->id,
        'class_section_id' => $prereqSection->id,
        'status' => EnrollmentStatus::Completed,
    ]);
    expect($service->enroll($student, $section)->status)->toBe(EnrollmentStatus::Confirmed);

    $otherStudent = smsStudent();
    $closedOffering = CourseOffering::create([
        'course_id' => $course->id,
        'batch_id' => $batch->id,
        'title' => 'Closed',
        'approval_mode' => 'auto',
        'is_published' => true,
        'enrollment_closes_at' => now()->subMinute(),
    ]);
    $closedSection = ClassSection::create([
        'course_offering_id' => $closedOffering->id,
        'name' => 'Closed A',
        'delivery_mode' => DeliveryMode::Online,
        'capacity' => 5,
    ]);
    expect(fn () => $service->enroll($otherStudent, $closedSection))->toThrow(DomainException::class);

    $roomA = smsRoom();
    $roomB = smsRoom();
    $tUser = smsTeacher()[1];
    [$b1, , $o1, $s1] = smsSection([], ['delivery_mode' => DeliveryMode::InCampus, 'room_id' => $roomA->id]);
    [$b2, , $o2, $s2] = smsSection([], ['delivery_mode' => DeliveryMode::InCampus, 'room_id' => $roomB->id]);
    $day = today()->addDay()->dayOfWeek;
    TimetableEntry::create([
        'class_section_id' => $s1->id, 'teacher_id' => $tUser->id, 'day_of_week' => $day,
        'start_time' => '09:00', 'end_time' => '10:00', 'room_id' => $roomA->id,
        'effective_from' => today()->toDateString(), 'effective_until' => today()->addWeek()->toDateString(),
        'is_published' => true,
    ]);
    TimetableEntry::create([
        'class_section_id' => $s2->id, 'teacher_id' => $tUser->id, 'day_of_week' => $day,
        'start_time' => '09:30', 'end_time' => '10:30', 'room_id' => $roomB->id,
        'effective_from' => today()->toDateString(), 'effective_until' => today()->addWeek()->toDateString(),
        'is_published' => true,
    ]);

    $conflictStudent = smsStudent();
    $service->enroll($conflictStudent, $s1);
    expect(fn () => $service->enroll($conflictStudent, $s2))->toThrow(DomainException::class);

    $pendingOffering = CourseOffering::create([
        'course_id' => $prereqCourse->id,
        'batch_id' => $b1->id,
        'title' => 'Approval Mode',
        'approval_mode' => 'admin',
        'is_published' => true,
    ]);
    $pendingSection = ClassSection::create([
        'course_offering_id' => $pendingOffering->id,
        'name' => 'Pending A',
        'delivery_mode' => DeliveryMode::Online,
        'capacity' => 5,
    ]);
    $pendingStudent = smsStudent();
    $pending = $service->enroll($pendingStudent, $pendingSection);
    expect($pending->status)->toBe(EnrollmentStatus::Pending);

    $pendingOffering->update(['enrollment_closes_at' => now()->subMinute()]);
    $admin = smsAdmin();
    expect(fn () => $service->approve($pending, $admin))->toThrow(DomainException::class);

    $pendingOffering->update(['enrollment_closes_at' => null]);
    expect($service->approve($pending, $admin)->status)->toBe(EnrollmentStatus::Confirmed);
});

it('promotes waitlisted students on withdrawal and dispatches access jobs', function () {
    Queue::fake();
    [$batch, $course, $offering, $section] = smsSection([], ['capacity' => 1, 'delivery_mode' => DeliveryMode::Online]);
    $s1 = smsStudent();
    $s2 = smsStudent();
    $admin = smsAdmin();
    $service = app(EnrollmentService::class);

    $e1 = $service->enroll($s1, $section);
    $e2 = $service->enroll($s2, $section);
    expect($e1->status)->toBe(EnrollmentStatus::Confirmed);
    expect($e2->status)->toBe(EnrollmentStatus::Waitlisted);

    $service->withdraw($e1, 'Drop', $admin);
    expect($e2->fresh()->status)->toBe(EnrollmentStatus::Confirmed);
    Queue::assertPushed(GrantDriveVideoAccessJob::class);
    Queue::assertPushed(SyncClassroomRosterJob::class);
});

it('calculates excused, missing, future sessions and available videos correctly', function () {
    $policyBatch = Batch::create(['code' => 'BPOL', 'name' => 'Policy Batch', 'start_date' => today()->toDateString()]);
    AttendancePolicy::create(['batch_id' => $policyBatch->id, 'late_weight' => 0.5, 'excused_counts_as' => 'exclude', 'min_attendance_percentage' => 75]);
    [, $teacher] = smsTeacher();
    $student = smsStudent();

    $course = Course::create(['code' => 'AT100', 'title' => 'Attendance', 'slug' => 'attendance', 'short_description' => 'T']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $policyBatch->id, 'title' => 'AT', 'is_published' => true]);
    $section = ClassSection::create(['course_offering_id' => $offering->id, 'name' => 'A', 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 10]);

    $calc = app(AttendanceCalculatorService::class);
    expect($calc->calculateLiveAttendancePercentage($student, $section))->toBe(0.0);

    $past1 = smsSession($section, $teacher, today()->subDays(2)->toDateString());
    $past2 = smsSession($section, $teacher, today()->subDay()->toDateString());
    smsSession($section, $teacher, today()->addDay()->toDateString(), status: SessionStatus::Scheduled);

    AttendanceRecord::create(['class_session_id' => $past1->id, 'student_id' => $student->id, 'status' => AttendanceStatus::Excused]);
    AttendanceRecord::create(['class_session_id' => $past2->id, 'student_id' => $student->id, 'status' => AttendanceStatus::Excused]);
    expect($calc->calculateLiveAttendancePercentage($student, $section))->toBe(100.0);

    $past3 = smsSession($section, $teacher, today()->subDays(3)->toDateString());
    AttendanceRecord::create(['class_session_id' => $past3->id, 'student_id' => $student->id, 'status' => AttendanceStatus::Present]);
    expect($calc->calculateLiveAttendancePercentage($student, $section))->toBe(100.0);
    AttendanceRecord::where('class_session_id', $past2->id)->update(['status' => AttendanceStatus::Unmarked]);
    expect($calc->calculateLiveAttendancePercentage($student, $section))->toBe(50.0);

    $available = VideoLesson::create([
        'class_section_id' => $section->id, 'title' => 'Available', 'drive_file_id' => 'd1',
        'available_from' => now()->subDay(), 'available_until' => now()->addDay(), 'is_required' => true, 'is_published' => true,
    ]);
    VideoLesson::create([
        'class_section_id' => $section->id, 'title' => 'Future', 'drive_file_id' => 'd2',
        'available_from' => now()->addDay(), 'available_until' => now()->addDays(2), 'is_required' => true,
    ]);
    VideoLesson::create([
        'class_section_id' => $section->id, 'title' => 'Draft', 'drive_file_id' => 'd3',
        'available_from' => now()->subDay(), 'available_until' => now()->addDay(), 'is_required' => true, 'is_published' => false,
    ]);
    VideoLessonProgress::create(['video_lesson_id' => $available->id, 'student_id' => $student->id, 'status' => VideoProgressStatus::Completed]);

    expect($calc->calculateVideoCompletionPercentage($student, $section))->toBe(100.0);
});

it('enforces attendance edit windows, admin overrides, and active enrollment', function () {
    [$batch, $course, $offering, $section] = smsSection([], ['delivery_mode' => DeliveryMode::Online]);
    AttendancePolicy::create(['batch_id' => $batch->id, 'teacher_edit_window_hours' => 1]);
    [$teacherUser, $teacher] = smsTeacher();
    $student = smsStudent();
    TeachingAssignment::create(['teacher_id' => $teacher->id, 'class_section_id' => $section->id, 'assigned_at' => now()]);
    Enrollment::create(['student_id' => $student->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);

    $oldSession = smsSession($section, $teacher, today()->subDays(2)->toDateString());
    AttendanceRecord::create(['class_session_id' => $oldSession->id, 'student_id' => $student->id, 'status' => AttendanceStatus::Present]);
    $this->actingAs($teacherUser)->post("/teacher/attendance/{$oldSession->id}", [
        'records' => [['student_id' => $student->id, 'status' => 'absent']],
    ])->assertSessionHasErrors('attendance');

    $admin = smsAdmin();
    $futureSession = smsSession($section, $teacher, today()->addDay()->toDateString(), status: SessionStatus::Scheduled);
    $this->actingAs($admin)->post("/admin/sessions/{$futureSession->id}/override-attendance", [
        'student_id' => $student->id, 'status' => 'present', 'reason' => 'Test',
    ])->assertSessionHasErrors('attendance');

    $nonEnrolled = smsStudent();
    $this->actingAs($admin)->post("/admin/sessions/{$oldSession->id}/override-attendance", [
        'student_id' => $nonEnrolled->id, 'status' => 'present', 'reason' => 'Test',
    ])->assertSessionHasErrors('attendance');

    $this->actingAs($admin)->post("/admin/sessions/{$oldSession->id}/override-attendance", [
        'student_id' => $student->id, 'status' => 'excused', 'reason' => 'Medical',
    ])->assertRedirect();
    expect($oldSession->attendanceRecords()->where('student_id', $student->id)->first()->status)->toBe(AttendanceStatus::Excused);
});

it('validates rooms, timetable conflicts, holiday cancellation, and rescheduling rules', function () {
    $admin = smsAdmin();
    $smallRoom = smsRoom('SMALL', 5);
    [$batch, $course, $offering, $section] = smsSection();
    $bigOffering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'Big', 'is_published' => true]);
    [, $teacher] = smsTeacher();

    $this->actingAs($admin)->post('/admin/sections', [
        'course_offering_id' => $bigOffering->id,
        'name' => 'In Campus No Room',
        'delivery_mode' => 'in_campus',
        'capacity' => 10,
    ])->assertSessionHasErrors('room_id');

    $this->actingAs($admin)->post('/admin/sections', [
        'course_offering_id' => $bigOffering->id,
        'name' => 'Too Big',
        'delivery_mode' => 'in_campus',
        'capacity' => 10,
        'room_id' => $smallRoom->id,
    ])->assertSessionHasErrors('room_id');

    $roomA = smsRoom('A', 30);
    $roomB = smsRoom('B', 30);
    $section->update(['room_id' => $roomA->id]);
    $date = today()->addDays(10);
    $day = $date->dayOfWeek;

    $this->actingAs($admin)->post('/admin/timetables', [
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'day_of_week' => $day,
        'start_time' => '09:00',
        'end_time' => '10:00',
        'room_id' => $roomB->id,
        'effective_from' => $date->toDateString(),
        'effective_until' => $date->toDateString(),
        'is_published' => true,
    ])->assertSessionHasErrors('room_id');

    $this->actingAs($admin)->post('/admin/timetables', [
        'class_section_id' => $section->id,
        'teacher_id' => $teacher->id,
        'day_of_week' => $day,
        'start_time' => '09:00',
        'end_time' => '10:00',
        'room_id' => $roomA->id,
        'effective_from' => $date->toDateString(),
        'effective_until' => $date->toDateString(),
        'is_published' => true,
    ])->assertRedirect();

    $session = ClassSession::where('class_section_id', $section->id)->whereDate('session_date', $date->toDateString())->firstOrFail();

    $this->actingAs($admin)->post('/admin/holidays', [
        'batch_id' => $batch->id,
        'date' => $date->toDateString(),
        'title' => 'Founders Day',
    ])->assertRedirect();

    expect($session->fresh()->status)->toBe(SessionStatus::Cancelled);
    expect($session->fresh()->cancellation_reason)->toBe(HolidayService::CANCELLATION_REASON);

    $holiday = SchoolHoliday::firstOrFail();
    $this->actingAs($admin)->delete("/admin/holidays/{$holiday->id}")->assertRedirect();
    expect($session->fresh()->status)->toBe(SessionStatus::Scheduled);

    $otherSection = smsSection([], ['delivery_mode' => DeliveryMode::Online])[3];
    smsSession($otherSection, $teacher, $date->toDateString(), '09:30', '10:30', SessionStatus::Scheduled);
    $scheduling = app(SessionSchedulingService::class);
    expect(fn () => $scheduling->update($session->fresh(), [
        'status' => 'scheduled', 'session_date' => $date->toDateString(), 'start_time' => '09:30', 'end_time' => '10:30',
    ], $admin))->toThrow(DomainException::class);

    $holidayDate = today()->addDays(12);
    SchoolHoliday::create(['date' => $holidayDate->toDateString(), 'title' => 'Holiday']);
    expect(fn () => $scheduling->update($session->fresh(), [
        'status' => 'scheduled', 'session_date' => $holidayDate->toDateString(),
    ], $admin))->toThrow(DomainException::class);
});

it('enforces resource availability, sync status honesty, and retries', function () {
    Queue::fake();
    $admin = smsAdmin();
    $student = smsStudent();
    [, , $offering, $section] = smsSection([], ['delivery_mode' => DeliveryMode::Video]);
    Enrollment::create(['student_id' => $student->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);

    $futureLesson = VideoLesson::create([
        'class_section_id' => $section->id, 'title' => 'Future', 'drive_file_id' => 'd-future',
        'available_from' => now()->addDay(), 'available_until' => now()->addDays(2), 'is_published' => true,
    ]);
    $availableLesson = VideoLesson::create([
        'class_section_id' => $section->id, 'title' => 'Now', 'drive_file_id' => 'd-now',
        'available_from' => now()->subDay(), 'available_until' => now()->addDay(), 'is_published' => true,
    ]);
    $unpublished = VideoLesson::create([
        'class_section_id' => $section->id, 'title' => 'Hidden', 'drive_file_id' => 'd-hidden',
        'available_from' => now()->subDay(), 'available_until' => now()->addDay(), 'is_published' => false,
    ]);
    $futureMaterial = ClassMaterial::create([
        'class_section_id' => $section->id, 'title' => 'Future Material', 'material_type' => 'pdf',
        'published_at' => now()->addDay(),
    ]);

    expect($availableLesson->isAvailableNow())->toBeTrue();
    expect($futureLesson->isAvailableNow())->toBeFalse();
    expect($unpublished->isAvailableNow())->toBeFalse();
    $this->actingAs($student->user)->get("/student/video-lessons/{$futureLesson->id}")->assertNotFound();
    $this->actingAs($student->user)->get("/student/video-lessons/{$unpublished->id}")->assertNotFound();
    $this->actingAs($student->user)->post("/student/video-lessons/{$futureLesson->id}/complete")->assertNotFound();
    $this->actingAs($student->user)->post("/student/video-lessons/{$availableLesson->id}/complete")->assertRedirect();
    expect(VideoLessonProgress::where('video_lesson_id', $availableLesson->id)->where('student_id', $student->id)->first()->status)->toBe(VideoProgressStatus::Completed);
    $this->actingAs($student->user)->get("/student/materials/{$futureMaterial->id}")->assertNotFound();

    $drive = app(DriveService::class);
    $classroom = app(ClassroomService::class);
    $drive->grantVideoAccess($student, $availableLesson);
    $classroom->syncSectionRoster($section);
    expect(SyncLog::where('status', 'not_configured')->count())->toBe(2);
    expect(SyncLog::where('status', 'success')->count())->toBe(0);

    ExternalIntegration::create(['provider' => 'google_drive', 'config_json' => ['x' => 1], 'is_active' => true]);
    $drive->grantVideoAccess($student, $availableLesson);
    expect(SyncLog::latest('id')->first()->status)->toBe('pending');
    expect(SyncLog::latest('id')->first()->synced_at)->toBeNull();

    $log = SyncLog::where('provider', 'google_drive')->where('status', 'not_configured')->firstOrFail();
    $this->actingAs($admin)->post("/admin/reports/sync-logs/{$log->id}/retry")->assertRedirect();
    Queue::assertPushed(GrantDriveVideoAccessJob::class);

    SyncLog::query()->delete();
    ExternalIntegration::create(['provider' => 'google_classroom', 'config_json' => [], 'is_active' => true]);
    (new GrantDriveVideoAccessJob($student->id, $section->id))->handle($drive);
    expect(SyncLog::count())->toBe(2);
    expect(SyncLog::all()->contains(fn (SyncLog $item) => ($item->payload['drive_file_id'] ?? null) === 'd-hidden'))->toBeFalse();
});

it('handles activity registration rules and registered-only attendance', function () {
    $admin = smsAdmin();
    $student = smsStudent();
    $student2 = smsStudent();

    $activity = Activity::create([
        'title' => 'Robotics',
        'slug' => 'robotics',
        'description' => 'Workshop',
        'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Private,
        'start_at' => now()->addDay(),
        'registration_deadline' => now()->addHours(12),
        'max_participants' => 1,
        'target_audience' => 'students',
        'is_published' => true,
    ]);

    $this->actingAs($student->user)->post("/student/activities/{$activity->id}/register")->assertRedirect();
    $this->actingAs($student->user)->post("/student/activities/{$activity->id}/register")->assertRedirect();
    expect(ActivityRegistration::where('activity_id', $activity->id)->count())->toBe(1);

    $this->actingAs($student2->user)->post("/student/activities/{$activity->id}/register")->assertSessionHasErrors('activity');

    $closed = Activity::create([
        'title' => 'Closed', 'slug' => 'closed', 'description' => 'Closed', 'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Private, 'start_at' => now()->subDays(2),
        'registration_deadline' => now()->subDay(), 'target_audience' => 'students', 'is_published' => true,
    ]);
    $this->actingAs($student2->user)->post("/student/activities/{$closed->id}/register")->assertSessionHasErrors('activity');

    $postStage = Activity::create([
        'title' => 'Post', 'slug' => 'post', 'description' => 'Post', 'stage' => ActivityStage::Post,
        'visibility' => ContentVisibility::Private, 'start_at' => now()->subDays(2),
        'target_audience' => 'students', 'is_published' => true,
    ]);
    $this->actingAs($student2->user)->post("/student/activities/{$postStage->id}/register")->assertSessionHasErrors('activity');

    $teachersOnly = Activity::create([
        'title' => 'Teachers', 'slug' => 'teachers-act', 'description' => 'T', 'stage' => ActivityStage::Pre,
        'visibility' => ContentVisibility::Private, 'start_at' => now()->addDay(),
        'target_audience' => 'teachers', 'is_published' => true,
    ]);
    $this->actingAs($student2->user)->post("/student/activities/{$teachersOnly->id}/register")->assertSessionHasErrors('activity');

    $this->actingAs($admin)->post("/admin/activities/{$activity->id}/attendance", [
        'attendance' => [['student_id' => $student2->id, 'attended' => true]],
    ])->assertSessionHasErrors('attendance');

    $activity->update(['start_at' => now()->subHour()]);
    $this->actingAs($admin)->post("/admin/activities/{$activity->id}/attendance", [
        'attendance' => [['student_id' => $student->id, 'attended' => true]],
    ])->assertRedirect();
    expect(ActivityRegistration::where('activity_id', $activity->id)->value('attended'))->toBeTrue();
});

it('enforces post visibility windows and audiences and achievement publication windows', function () {
    $admin = smsAdmin();
    $batchA = Batch::create(['code' => 'BA1', 'name' => 'A', 'start_date' => today()->toDateString()]);
    $batchB = Batch::create(['code' => 'BB1', 'name' => 'B', 'start_date' => today()->toDateString()]);
    $studentA = smsStudent();
    $studentA->update(['batch_id' => $batchA->id]);
    $studentB = smsStudent();
    $studentB->update(['batch_id' => $batchB->id]);

    Post::create(['type' => PostType::Announcement, 'title' => 'Batch A', 'slug' => 'batch-a', 'body' => 'A',
        'visibility' => ContentVisibility::Private, 'audience_type' => 'batch', 'audience_id' => $batchA->id,
        'is_published' => true, 'created_by' => $admin->id]);
    Post::create(['type' => PostType::Announcement, 'title' => 'All Auth', 'slug' => 'all-auth', 'body' => 'All',
        'visibility' => ContentVisibility::Private, 'audience_type' => 'all', 'is_published' => true, 'created_by' => $admin->id]);
    Post::create(['type' => PostType::Announcement, 'title' => 'Future', 'slug' => 'future', 'body' => 'Future',
        'visibility' => ContentVisibility::Public, 'audience_type' => 'all', 'publish_at' => now()->addDay(),
        'is_published' => true, 'created_by' => $admin->id]);
    Post::create(['type' => PostType::News, 'title' => 'Expired', 'slug' => 'expired', 'body' => 'Expired',
        'visibility' => ContentVisibility::Public, 'audience_type' => 'all', 'expires_at' => now()->subDay(),
        'is_published' => true, 'created_by' => $admin->id]);
    Post::create(['type' => PostType::News, 'title' => 'Public', 'slug' => 'public-post', 'body' => 'Public',
        'visibility' => ContentVisibility::Public, 'audience_type' => 'all', 'is_published' => true, 'created_by' => $admin->id]);
    Post::create(['type' => PostType::Announcement, 'title' => 'Teachers', 'slug' => 'teachers-post', 'body' => 'T',
        'visibility' => ContentVisibility::Private, 'audience_type' => 'teachers', 'is_published' => true, 'created_by' => $admin->id]);

    expect(Post::publishedPublic()->pluck('title')->all())->toBe(['Public']);
    expect(Post::visibleTo($studentA->user)->pluck('title')->all())->toContain('Batch A');
    expect(Post::visibleTo($studentA->user)->pluck('title')->all())->toContain('All Auth');
    expect(Post::visibleTo($studentB->user)->pluck('title')->all())->not->toContain('Batch A');
    expect(Post::visibleTo($studentA->user)->pluck('title')->all())->not->toContain('Teachers');

    $achievement = Achievement::create([
        'title' => 'Future Award', 'slug' => 'future-award', 'description' => 'Award',
        'visibility' => ContentVisibility::Public, 'is_published' => true, 'published_at' => now()->addDay(),
    ]);
    expect(Achievement::publishedPublic()->where('id', $achievement->id)->exists())->toBeFalse();
});

it('blocks inactive password resets and clears must_change_password on reset', function () {
    $inactive = User::factory()->create([
        'email' => 'inactive@example.com',
        'status' => UserStatus::Inactive,
        'must_change_password' => true,
    ]);
    $token = Password::createToken($inactive);

    $this->post('/reset-password', [
        'token' => $token,
        'email' => $inactive->email,
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])->assertSessionHasErrors('email');

    $active = User::factory()->create([
        'email' => 'active@example.com',
        'status' => UserStatus::Active,
        'must_change_password' => true,
    ]);
    $token = Password::createToken($active);

    $this->post('/reset-password', [
        'token' => $token,
        'email' => $active->email,
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])->assertRedirect();

    expect($active->fresh()->must_change_password)->toBeFalse();
});

it('safely offboards students and teachers without orphaning records', function () {
    $admin = smsAdmin();
    [$batch, $course, $offering, $section] = smsSection([], ['delivery_mode' => DeliveryMode::Online, 'capacity' => 1]);
    $s1 = smsStudent();
    $s2 = smsStudent();
    $service = app(EnrollmentService::class);
    $e1 = $service->enroll($s1, $section);
    $e2 = $service->enroll($s2, $section);

    $this->actingAs($admin)->put("/admin/students/{$s1->id}", [
        'name' => $s1->user->name,
        'academic_status' => 'withdrawn',
        'account_status' => 'inactive',
    ])->assertRedirect();

    expect($s1->user->fresh()->isActive())->toBeFalse();
    expect($s1->fresh()->academic_status)->toBe('withdrawn');
    expect($e1->fresh()->status)->toBe(EnrollmentStatus::Withdrawn);
    expect($e2->fresh()->status)->toBe(EnrollmentStatus::Confirmed);

    [$user, $teacher] = smsTeacher();
    TeachingAssignment::create(['teacher_id' => $teacher->id, 'class_section_id' => $section->id, 'assigned_at' => now()]);
    $this->actingAs($admin)->delete("/admin/teachers/{$teacher->id}")->assertSessionHasErrors('teacher');
    expect($teacher->fresh()->employment_status)->toBe('active');
    expect($user->fresh()->isActive())->toBeTrue();
});

it('rejects circular course prerequisites and supports profile self-deactivation', function () {
    $admin = smsAdmin();
    $this->actingAs($admin)->post('/admin/courses', [
        'code' => 'C1', 'title' => 'Course One', 'short_description' => 'One', 'is_published' => true,
    ])->assertRedirect();
    $this->actingAs($admin)->post('/admin/courses', [
        'code' => 'C2', 'title' => 'Course Two', 'short_description' => 'Two', 'is_published' => true,
    ])->assertRedirect();
    $c1 = Course::where('code', 'C1')->firstOrFail();
    $c2 = Course::where('code', 'C2')->firstOrFail();

    $this->actingAs($admin)->put("/admin/courses/{$c1->id}", [
        'code' => 'C1', 'title' => 'Course One', 'short_description' => 'One', 'prerequisite_ids' => [$c2->id],
    ])->assertRedirect();
    $this->actingAs($admin)->put("/admin/courses/{$c2->id}", [
        'code' => 'C2', 'title' => 'Course Two', 'short_description' => 'Two', 'prerequisite_ids' => [$c1->id],
    ])->assertSessionHasErrors('prerequisite_ids');

    $student = smsStudent();
    $this->actingAs($student->user)->delete('/profile', ['password' => 'password'])->assertRedirect('/');
    expect($student->user->fresh()->isActive())->toBeFalse();
    expect($student->fresh()->academic_status)->toBe('withdrawn');
});
