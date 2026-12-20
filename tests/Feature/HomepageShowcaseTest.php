<?php

use App\Enums\DeliveryMode;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Batch;
use App\Models\ClassSection;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Teacher;
use App\Models\User;

function makeShowcaseBatch(): Batch
{
    return Batch::create([
        'code' => 'SHW-'.uniqid(),
        'name' => 'Showcase Batch',
        'start_date' => now()->toDateString(),
        'is_active' => true,
    ]);
}

function makeShowcaseCourse(array $courseOverrides = [], array $offeringOverrides = [], bool $createOffering = true, bool $sectionActive = true): Course
{
    $suffix = uniqid();
    $course = Course::create(array_merge([
        'code' => 'C-'.$suffix,
        'title' => 'Course '.$suffix,
        'slug' => 'course-'.$suffix,
        'short_description' => 'Short description for '.$suffix,
        'is_published' => true,
        'is_featured' => true,
        'showcase_order' => 1,
    ], $courseOverrides));

    if ($createOffering) {
        $batch = makeShowcaseBatch();
        $offering = CourseOffering::create(array_merge([
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'title' => 'Offering '.$suffix,
            'approval_mode' => 'admin',
            'enrollment_opens_at' => now()->subDay(),
            'enrollment_closes_at' => now()->addWeek(),
            'is_published' => true,
        ], $offeringOverrides));

        ClassSection::create([
            'course_offering_id' => $offering->id,
            'name' => 'Section A',
            'delivery_mode' => DeliveryMode::Online,
            'capacity' => 25,
            'is_active' => $sectionActive,
        ]);
    }

    return $course;
}

function makeShowcaseTeacher(string $name, array $teacherOverrides = []): Teacher
{
    $suffix = uniqid();
    $user = User::factory()->create([
        'name' => $name,
        'school_id' => 'TCH-'.$suffix,
        'role' => UserRole::Teacher,
        'status' => UserStatus::Active,
        'must_change_password' => false,
    ]);

    return Teacher::create(array_merge([
        'user_id' => $user->id,
        'teacher_code' => 'TCH-'.$suffix,
        'google_email' => 'teacher-'.$suffix.'@example.test',
        'hire_date' => now()->toDateString(),
        'specialization' => 'Computer Science',
        'employment_status' => 'active',
        'is_public' => true,
        'is_featured' => true,
        'showcase_order' => 1,
    ], $teacherOverrides));
}

it('omits empty showcase sections on the homepage without errors', function () {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('Featured Courses')
        ->assertDontSee('Featured Educators');
});

it('shows only eligible featured courses and teachers on the homepage', function () {
    // Eligible
    makeShowcaseCourse(['title' => 'Eligible Computing', 'code' => 'ELIG-1', 'showcase_order' => 1]);
    makeShowcaseTeacher('Dr. Eligible Ada', ['showcase_order' => 1]);

    // Excluded courses
    makeShowcaseCourse(['title' => 'Not Featured Course', 'is_featured' => false, 'showcase_order' => 2]);
    makeShowcaseCourse(['title' => 'Unpublished Draft Course', 'is_published' => false, 'showcase_order' => 2]);
    makeShowcaseCourse(['title' => 'Unpublished Offering Course'], ['is_published' => false]);
    makeShowcaseCourse(['title' => 'Future Offering Course'], ['enrollment_opens_at' => now()->addDay()]);
    makeShowcaseCourse(['title' => 'Closed Offering Course'], ['enrollment_closes_at' => now()->subDay()]);
    makeShowcaseCourse(['title' => 'Inactive Section Course'], [], true, false);
    makeShowcaseCourse(['title' => 'No Offering Course'], [], false);

    // Excluded teachers
    makeShowcaseTeacher('Not Featured Teacher', ['is_featured' => false, 'showcase_order' => 2]);
    makeShowcaseTeacher('Private Teacher', ['is_public' => false, 'showcase_order' => 2]);
    makeShowcaseTeacher('On Leave Teacher', ['employment_status' => 'on_leave', 'showcase_order' => 2]);
    makeShowcaseTeacher('Resigned Teacher', ['employment_status' => 'resigned', 'showcase_order' => 2]);

    $response = $this->get('/')->assertOk();
    $html = $response->getContent();
    $featuredCoursesSection = strstr(strstr($html, 'id="featured-courses"'), '</section>', true);
    $featuredEducatorsSection = strstr(strstr($html, 'id="featured-educators"'), '</section>', true);

    expect($featuredCoursesSection)
        ->toContain('Eligible Computing')
        ->not->toContain('Not Featured Course')
        ->not->toContain('Unpublished Draft Course')
        ->not->toContain('Unpublished Offering Course')
        ->not->toContain('Future Offering Course')
        ->not->toContain('Closed Offering Course')
        ->not->toContain('Inactive Section Course')
        ->not->toContain('No Offering Course');

    expect($featuredEducatorsSection)
        ->toContain('Dr. Eligible Ada')
        ->not->toContain('Not Featured Teacher')
        ->not->toContain('Private Teacher')
        ->not->toContain('On Leave Teacher')
        ->not->toContain('Resigned Teacher');

    $response
        ->assertSee('Featured Courses')
        ->assertSee('Featured Educators')
        ->assertDontSee('Unpublished Draft Course')
        ->assertDontSee('Unpublished Offering Course')
        ->assertDontSee('Future Offering Course')
        ->assertDontSee('Closed Offering Course')
        ->assertDontSee('Inactive Section Course')
        ->assertDontSee('No Offering Course')
        ->assertDontSee('Private Teacher')
        ->assertDontSee('On Leave Teacher')
        ->assertDontSee('Resigned Teacher');
});

it('orders featured courses and teachers by showcase_order with stable tie-breaker and limits to four', function () {
    $cThird = makeShowcaseCourse(['title' => 'Course Third', 'showcase_order' => 3]);
    $cFirstA = makeShowcaseCourse(['title' => 'Course First A', 'showcase_order' => 1]);
    $cFirstB = makeShowcaseCourse(['title' => 'Course First B', 'showcase_order' => 1]);
    $cSecond = makeShowcaseCourse(['title' => 'Course Second', 'showcase_order' => 2]);
    $cFifth = makeShowcaseCourse(['title' => 'Course Fifth', 'showcase_order' => 5]);

    $tThird = makeShowcaseTeacher('Teacher Third', ['showcase_order' => 3]);
    $tFirstA = makeShowcaseTeacher('Teacher First A', ['showcase_order' => 1]);
    $tFirstB = makeShowcaseTeacher('Teacher First B', ['showcase_order' => 1]);
    $tSecond = makeShowcaseTeacher('Teacher Second', ['showcase_order' => 2]);
    $tFifth = makeShowcaseTeacher('Teacher Fifth', ['showcase_order' => 5]);

    $response = $this->get('/')->assertOk();

    $html = $response->getContent();
    $featuredCoursesSection = strstr(strstr($html, 'id="featured-courses"'), '</section>', true);
    $featuredEducatorsSection = strstr(strstr($html, 'id="featured-educators"'), '</section>', true);

    expect($featuredCoursesSection)->toContain($cFirstA->title)
        ->and($featuredCoursesSection)->toContain($cFirstB->title)
        ->and($featuredCoursesSection)->toContain($cSecond->title)
        ->and($featuredCoursesSection)->toContain($cThird->title)
        ->and($featuredCoursesSection)->not->toContain($cFifth->title);

    $response->assertSeeInOrder([
        $cFirstA->title,
        $cFirstB->title,
        $cSecond->title,
        $cThird->title,
    ]);

    expect($featuredEducatorsSection)->toContain($tFirstA->user->name)
        ->and($featuredEducatorsSection)->toContain($tFirstB->user->name)
        ->and($featuredEducatorsSection)->toContain($tSecond->user->name)
        ->and($featuredEducatorsSection)->toContain($tThird->user->name)
        ->and($featuredEducatorsSection)->not->toContain($tFifth->user->name);

    $response->assertSeeInOrder([
        $tFirstA->user->name,
        $tFirstB->user->name,
        $tSecond->user->name,
        $tThird->user->name,
    ]);
    $response->assertDontSee($tFifth->user->name);
});

it('allows admins to manage featured flags and orders and validates order values', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Admin,
        'status' => UserStatus::Active,
        'must_change_password' => false,
    ]);

    // Course: reject missing order when featured
    $this->actingAs($admin)->post(route('admin.courses.store'), [
        'code' => 'SHW101',
        'title' => 'Showcase Course 101',
        'short_description' => 'Intro',
        'is_published' => 0,
        'is_featured' => 1,
        'showcase_order' => '',
    ])->assertSessionHasErrors('showcase_order');

    // Course: reject invalid order values
    foreach ([0, -1, 'abc', 70000] as $badOrder) {
        $this->actingAs($admin)->post(route('admin.courses.store'), [
            'code' => 'SHW101',
            'title' => 'Showcase Course 101',
            'short_description' => 'Intro',
            'is_published' => 0,
            'is_featured' => 1,
            'showcase_order' => $badOrder,
        ])->assertSessionHasErrors('showcase_order');
    }

    // Course: valid create does NOT force publish
    $this->actingAs($admin)->post(route('admin.courses.store'), [
        'code' => 'SHW101',
        'title' => 'Showcase Course 101',
        'short_description' => 'Intro',
        'is_published' => 0,
        'is_featured' => 1,
        'showcase_order' => 2,
    ])->assertRedirect();

    $course = Course::where('code', 'SHW101')->firstOrFail();
    expect($course->is_featured)->toBeTrue()
        ->and($course->showcase_order)->toBe(2)
        ->and($course->is_published)->toBeFalse();

    $this->actingAs($admin)->get(route('admin.courses.index'))
        ->assertOk()
        ->assertSee('Featured #2');

    // Course: update unfeature and clear order
    $this->actingAs($admin)->put(route('admin.courses.update', $course), [
        'code' => 'SHW101',
        'title' => 'Showcase Course 101',
        'short_description' => 'Intro',
        'is_published' => 1,
        'is_featured' => 0,
        'showcase_order' => '',
    ])->assertRedirect();

    $course->refresh();
    expect($course->is_featured)->toBeFalse()
        ->and($course->showcase_order)->toBeNull()
        ->and($course->is_published)->toBeTrue();

    // Teacher: reject missing order when featured
    $this->actingAs($admin)->post(route('admin.teachers.store'), [
        'name' => 'Showcase Teacher',
        'google_email' => 'showcase-teacher@example.test',
        'hire_date' => now()->toDateString(),
        'is_public' => 0,
        'is_featured' => 1,
        'showcase_order' => '',
    ])->assertSessionHasErrors('showcase_order');

    // Teacher: valid create does NOT force is_public
    $this->actingAs($admin)->post(route('admin.teachers.store'), [
        'name' => 'Showcase Teacher',
        'google_email' => 'showcase-teacher@example.test',
        'hire_date' => now()->toDateString(),
        'is_public' => 0,
        'is_featured' => 1,
        'showcase_order' => 3,
    ])->assertRedirect();

    $teacher = Teacher::where('google_email', 'showcase-teacher@example.test')->firstOrFail();
    expect($teacher->is_featured)->toBeTrue()
        ->and($teacher->showcase_order)->toBe(3)
        ->and($teacher->is_public)->toBeFalse();

    $this->actingAs($admin)->get(route('admin.teachers.index'))
        ->assertOk()
        ->assertSee('Featured #3');

    // Teacher: update order and preserve employment status
    $this->actingAs($admin)->put(route('admin.teachers.update', $teacher), [
        'name' => 'Showcase Teacher Updated',
        'google_email' => 'showcase-teacher@example.test',
        'employment_status' => 'active',
        'account_status' => 'active',
        'is_public' => 1,
        'is_featured' => 1,
        'showcase_order' => 1,
    ])->assertRedirect();

    $teacher->refresh();
    expect($teacher->is_featured)->toBeTrue()
        ->and($teacher->showcase_order)->toBe(1)
        ->and($teacher->is_public)->toBeTrue();
});
