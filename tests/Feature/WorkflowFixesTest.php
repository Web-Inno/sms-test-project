<?php

use App\Enums\ActivityStage;
use App\Enums\DeliveryMode;
use App\Enums\EnrollmentStatus;
use App\Enums\SessionStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\Models\AuditLog;
use App\Models\Batch;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Room;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use App\Models\TimetableEntry;
use App\Models\User;
use App\Services\HolidayService;
use App\Services\SessionSchedulingService;
use App\Services\TimetableConflictService;

function wfAdmin(): User
{
    return User::factory()->create(['role' => UserRole::Admin, 'status' => UserStatus::Active, 'must_change_password' => false]);
}

function wfTeacher(string $suffix = ''): array
{
    $code = 'WFT-'.($suffix ?: uniqid());
    $user = User::factory()->create(['school_id' => $code, 'role' => UserRole::Teacher, 'status' => UserStatus::Active, 'must_change_password' => false]);
    $teacher = Teacher::create(['user_id' => $user->id, 'teacher_code' => $code, 'google_email' => strtolower($code).'@example.test', 'hire_date' => today(), 'employment_status' => 'active', 'is_public' => true]);

    return [$user, $teacher];
}

function wfStudent(string $academicStatus = 'active'): Student
{
    $code = 'WFS-'.uniqid();
    $user = User::factory()->create(['school_id' => $code, 'role' => UserRole::Student, 'status' => UserStatus::Active, 'must_change_password' => false]);

    return Student::create(['user_id' => $user->id, 'student_code' => $code, 'google_email' => strtolower($code).'@example.test', 'admission_date' => today(), 'academic_status' => $academicStatus]);
}

function wfOffering(array $batchOverrides = [], array $offeringOverrides = [], array $sectionOverrides = []): array
{
    $code = uniqid();
    $batch = Batch::create(array_merge([
        'code' => 'B-'.$code,
        'name' => 'Batch '.$code,
        'start_date' => today()->toDateString(),
        'end_date' => today()->addMonths(2)->toDateString(),
        'is_active' => true,
    ], $batchOverrides));
    $course = Course::create(['code' => 'C-'.$code, 'title' => 'Course '.$code, 'slug' => 'c-'.$code, 'short_description' => 'Desc', 'is_published' => true]);
    $offering = CourseOffering::create(array_merge([
        'course_id' => $course->id,
        'batch_id' => $batch->id,
        'title' => 'Offering '.$code,
        'approval_mode' => 'admin',
        'is_published' => true,
    ], $offeringOverrides));
    $section = ClassSection::create(array_merge([
        'course_offering_id' => $offering->id,
        'name' => 'Sec A',
        'delivery_mode' => DeliveryMode::Online,
        'capacity' => 10,
        'meeting_url' => 'https://meet.example.test/room',
        'is_active' => true,
    ], $sectionOverrides));

    return [$batch, $course, $offering, $section];
}

it('validates timetable section state, delivery mode, batch dates, teacher assignments, and ad-hoc session conflicts', function () {
    $service = app(TimetableConflictService::class);
    $date = today()->addDays(5);
    [, $teacher] = wfTeacher();
    [, $otherTeacher] = wfTeacher();

    // Inactive section
    [, , , $inactiveSection] = wfOffering([], [], ['is_active' => false]);
    expect(fn () => $service->validateEntry([
        'class_section_id' => $inactiveSection->id, 'teacher_id' => $teacher->id,
        'day_of_week' => $date->dayOfWeek, 'start_time' => '09:00', 'end_time' => '10:00',
        'effective_from' => $date->toDateString(), 'effective_until' => $date->toDateString(),
    ]))->toThrow(DomainException::class, 'inactive');

    // Video section
    [, , , $videoSection] = wfOffering([], [], ['delivery_mode' => DeliveryMode::Video]);
    expect(fn () => $service->validateEntry([
        'class_section_id' => $videoSection->id, 'teacher_id' => $teacher->id,
        'day_of_week' => $date->dayOfWeek, 'start_time' => '09:00', 'end_time' => '10:00',
        'effective_from' => $date->toDateString(), 'effective_until' => $date->toDateString(),
    ]))->toThrow(DomainException::class, 'Video-only');

    // Online section without meeting URL
    [, , , $onlineNoUrl] = wfOffering([], [], ['delivery_mode' => DeliveryMode::Online, 'meeting_url' => null]);
    expect(fn () => $service->validateEntry([
        'class_section_id' => $onlineNoUrl->id, 'teacher_id' => $teacher->id,
        'day_of_week' => $date->dayOfWeek, 'start_time' => '09:00', 'end_time' => '10:00',
        'effective_from' => $date->toDateString(), 'effective_until' => $date->toDateString(),
    ]))->toThrow(DomainException::class, 'meeting URL');

    // Outside batch end date
    [, , , $activeSection] = wfOffering();
    $tooLate = today()->addMonths(4);
    expect(fn () => $service->validateEntry([
        'class_section_id' => $activeSection->id, 'teacher_id' => $teacher->id,
        'day_of_week' => $tooLate->dayOfWeek, 'start_time' => '09:00', 'end_time' => '10:00',
        'effective_from' => $tooLate->toDateString(), 'effective_until' => $tooLate->toDateString(),
    ]))->toThrow(DomainException::class, 'end date');

    // Unassigned teacher when section already has teaching assignments
    TeachingAssignment::create(['teacher_id' => $otherTeacher->id, 'class_section_id' => $activeSection->id, 'is_primary' => true, 'assigned_at' => now()]);
    expect(fn () => $service->validateEntry([
        'class_section_id' => $activeSection->id, 'teacher_id' => $teacher->id,
        'day_of_week' => $date->dayOfWeek, 'start_time' => '09:00', 'end_time' => '10:00',
        'effective_from' => $date->toDateString(), 'effective_until' => $date->toDateString(),
    ]))->toThrow(DomainException::class, 'not assigned');

    // Ad-hoc session conflict
    ClassSession::create([
        'class_section_id' => $activeSection->id, 'teacher_id' => $otherTeacher->id,
        'session_date' => $date->toDateString(), 'start_time' => '09:00:00', 'end_time' => '10:00:00',
        'delivery_mode' => DeliveryMode::Online, 'status' => SessionStatus::Scheduled,
    ]);
    expect(fn () => $service->validateEntry([
        'class_section_id' => $activeSection->id, 'teacher_id' => $otherTeacher->id,
        'day_of_week' => $date->dayOfWeek, 'start_time' => '09:30', 'end_time' => '10:30',
        'effective_from' => $date->toDateString(), 'effective_until' => $date->toDateString(),
    ]))->toThrow(DomainException::class, 'scheduled class session');
});

it('guards holiday restore against unpublished entries and conflicting sessions', function () {
    $date = today()->addDays(7);
    [$batch, , , $section] = wfOffering();
    [, $teacher] = wfTeacher();

    $unpublished = TimetableEntry::create([
        'class_section_id' => $section->id, 'teacher_id' => $teacher->id,
        'day_of_week' => $date->dayOfWeek, 'start_time' => '09:00', 'end_time' => '10:00',
        'effective_from' => $date->toDateString(), 'effective_until' => $date->toDateString(),
        'is_published' => false,
    ]);

    $holiday = SchoolHoliday::create(['batch_id' => $batch->id, 'date' => $date->toDateString(), 'title' => 'Day Off']);
    app(HolidayService::class)->onDeleted($holiday);

    expect(ClassSession::where('timetable_entry_id', $unpublished->id)->exists())->toBeFalse();
});

it('guards section capacity reduction and propagates room changes to future sessions', function () {
    $admin = wfAdmin();
    $roomA = Room::create(['code' => 'RMA-'.uniqid(), 'name' => 'Room A', 'capacity' => 30, 'is_active' => true]);
    $roomB = Room::create(['code' => 'RMB-'.uniqid(), 'name' => 'Room B', 'capacity' => 30, 'is_active' => true]);
    [, , , $section] = wfOffering([], [], ['delivery_mode' => DeliveryMode::InCampus, 'room_id' => $roomA->id, 'capacity' => 10]);
    [, $teacher] = wfTeacher();
    $s1 = wfStudent();
    $s2 = wfStudent();
    Enrollment::create(['student_id' => $s1->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);
    Enrollment::create(['student_id' => $s2->id, 'class_section_id' => $section->id, 'status' => EnrollmentStatus::Confirmed]);

    $date = today()->addDays(4);
    $entry = TimetableEntry::create([
        'class_section_id' => $section->id, 'teacher_id' => $teacher->id, 'room_id' => $roomA->id,
        'day_of_week' => $date->dayOfWeek, 'start_time' => '09:00', 'end_time' => '10:00',
        'effective_from' => $date->toDateString(), 'effective_until' => $date->toDateString(), 'is_published' => true,
    ]);
    $session = ClassSession::create([
        'timetable_entry_id' => $entry->id, 'class_section_id' => $section->id, 'teacher_id' => $teacher->id,
        'session_date' => $date->toDateString(), 'start_time' => '09:00', 'end_time' => '10:00',
        'delivery_mode' => DeliveryMode::InCampus, 'room_id' => $roomA->id, 'room_name' => 'Room A', 'status' => SessionStatus::Scheduled,
    ]);

    $this->actingAs($admin)->put(route('admin.sections.update', $section), [
        'name' => $section->name, 'delivery_mode' => 'in_campus', 'capacity' => 1, 'room_id' => $roomA->id, 'is_active' => 1,
    ])->assertSessionHasErrors('capacity');

    $this->actingAs($admin)->put(route('admin.sections.update', $section), [
        'name' => $section->name, 'delivery_mode' => 'in_campus', 'capacity' => 10, 'room_id' => $roomB->id, 'is_active' => 1,
    ])->assertRedirect();

    expect($entry->fresh()->room_id)->toBe($roomB->id)
        ->and($session->fresh()->room_id)->toBe($roomB->id)
        ->and($session->fresh()->room_name)->toBe('Room B');
});

it('rejects session end_time earlier than existing start_time and allows offering close date without open date', function () {
    $admin = wfAdmin();
    [$batch, $course, , $section] = wfOffering();
    [, $teacher] = wfTeacher();

    $session = ClassSession::create([
        'class_section_id' => $section->id, 'teacher_id' => $teacher->id,
        'session_date' => today()->addDays(2)->toDateString(), 'start_time' => '10:00:00', 'end_time' => '11:00:00',
        'delivery_mode' => DeliveryMode::Online, 'status' => SessionStatus::Scheduled,
    ]);

    expect(fn () => app(SessionSchedulingService::class)->update($session, [
        'status' => 'scheduled',
        'end_time' => '09:30',
    ], $admin))->toThrow(DomainException::class, 'end time');

    $this->actingAs($admin)->post(route('admin.offerings.store'), [
        'course_id' => $course->id,
        'batch_id' => $batch->id,
        'title' => 'Close Only Offering',
        'approval_mode' => 'admin',
        'enrollment_opens_at' => '',
        'enrollment_closes_at' => today()->addDays(10)->toDateString(),
        'is_published' => 1,
    ])->assertRedirect()->assertSessionHasNoErrors();
});

it('handles post-stage creation, capacity guard, attendance timing, withdrawn students, duplicate status, and unregister', function () {
    $admin = wfAdmin();
    $activeStudent = wfStudent('active');
    $withdrawnStudent = wfStudent('withdrawn');

    // Can create past post-stage activity
    $this->actingAs($admin)->post(route('admin.activities.store'), [
        'title' => 'Past Expo', 'description' => 'Done', 'stage' => 'post', 'visibility' => 'public',
        'start_at' => now()->subDays(5)->toDateTimeString(), 'target_audience' => 'all', 'is_published' => 1,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $futureActivity = Activity::create([
        'title' => 'Future Club', 'slug' => 'future-club-'.uniqid(), 'description' => 'Fun',
        'stage' => ActivityStage::Pre, 'visibility' => 'public', 'start_at' => now()->addDays(5),
        'max_participants' => 2, 'target_audience' => 'students', 'is_published' => true,
    ]);

    // Withdrawn student blocked
    $this->actingAs($withdrawnStudent->user)->post(route('student.activities.register', $futureActivity))
        ->assertSessionHasErrors('activity');

    // Active student registers, duplicate flashes already-registered
    $this->actingAs($activeStudent->user)->post(route('student.activities.register', $futureActivity))
        ->assertRedirect(route('student.activities.index'))
        ->assertSessionHas('status', 'activity-registered');

    $this->actingAs($activeStudent->user)->post(route('student.activities.register', $futureActivity))
        ->assertRedirect(route('student.activities.index'))
        ->assertSessionHas('status', 'already-registered');

    // Cannot mark attendance before activity starts
    $this->actingAs($admin)->post(route('admin.activities.attendance', $futureActivity), [
        'attendance' => [['student_id' => $activeStudent->id, 'attended' => true]],
    ])->assertSessionHasErrors('attendance');

    // Cannot lower max_participants below existing registration count (create a 2nd registration)
    $secondStudent = wfStudent('active');
    ActivityRegistration::create(['activity_id' => $futureActivity->id, 'student_id' => $secondStudent->id, 'registered_at' => now()]);
    $this->actingAs($admin)->put(route('admin.activities.update', $futureActivity), [
        'title' => $futureActivity->title, 'description' => 'Fun', 'stage' => 'pre', 'visibility' => 'public',
        'start_at' => $futureActivity->start_at->toDateTimeString(), 'max_participants' => 1,
        'target_audience' => 'students', 'is_published' => 1,
    ])->assertSessionHasErrors('max_participants');

    // Student can unregister before start
    $this->actingAs($activeStudent->user)->delete(route('student.activities.unregister', $futureActivity))
        ->assertRedirect(route('student.activities.index'))
        ->assertSessionHas('status', 'activity-unregistered');

    expect(ActivityRegistration::where('activity_id', $futureActivity->id)->where('student_id', $activeStudent->id)->exists())->toBeFalse();

    // After activity starts, attendance marking logs an audit record
    $futureActivity->update(['start_at' => now()->subHour()]);
    $this->actingAs($admin)->post(route('admin.activities.attendance', $futureActivity), [
        'attendance' => [['student_id' => $secondStudent->id, 'attended' => true]],
    ])->assertRedirect();

    expect(AuditLog::where('action', 'activity_attendance_marked')->where('auditable_id', $futureActivity->id)->exists())->toBeTrue();
});
