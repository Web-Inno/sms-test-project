<?php

use App\Enums\DeliveryMode;
use App\Enums\UserRole;
use App\Models\Batch;
use App\Models\ClassSection;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Room;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use App\Models\User;
use App\Services\TimetableConflictService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

function roomTestSection(string $name = 'A'): ClassSection
{
    $batch = Batch::create(['code' => 'B-'.uniqid(), 'name' => 'Batch', 'start_date' => '2027-01-01']);
    $course = Course::create(['code' => 'C-'.uniqid(), 'title' => 'Course', 'slug' => 'course-'.uniqid(), 'short_description' => 'Test']);
    $offering = CourseOffering::create(['course_id' => $course->id, 'batch_id' => $batch->id, 'title' => 'Offering']);
    return ClassSection::create(['course_offering_id' => $offering->id, 'name' => $name, 'delivery_mode' => DeliveryMode::InCampus, 'capacity' => 20]);
}

it('limits room management to admins and prevents deletion of a referenced room', function () {
    $student = User::factory()->create(['role' => UserRole::Student, 'must_change_password' => false]);
    $this->actingAs($student)->post('/admin/rooms', [])->assertForbidden();

    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('Manage rooms')->assertSee('Site settings');
    $this->actingAs($admin)->post('/admin/rooms', [
        'code' => 'LAB-101', 'name' => 'Science Lab', 'location' => 'Block A', 'capacity' => 32, 'is_active' => true,
    ])->assertRedirect();
    $this->get('/admin/site-settings')->assertOk()->assertSee('Rooms')->assertSee('Site Settings');
    $room = Room::where('code', 'LAB-101')->firstOrFail();
    $this->assertDatabaseHas('rooms', ['id' => $room->id, 'is_active' => true]);

    roomTestSection()->update(['room_id' => $room->id]);
    $this->actingAs($admin)->delete("/admin/rooms/{$room->id}")->assertSessionHasErrors('room');
    expect($room->fresh())->not->toBeNull();
});

it('uses room ids for conflicts and snapshots the selected room on generated sessions', function () {
    $room = Room::create(['code' => 'R-1', 'name' => 'Original Room', 'is_active' => true]);
    $first = roomTestSection('A');
    $second = roomTestSection('B');
    $u1 = User::factory()->create(['role' => UserRole::Teacher]);
    $u2 = User::factory()->create(['role' => UserRole::Teacher]);
    $teacher1 = Teacher::create(['user_id' => $u1->id, 'teacher_code' => $u1->school_id, 'hire_date' => '2027-01-01']);
    $teacher2 = Teacher::create(['user_id' => $u2->id, 'teacher_code' => $u2->school_id, 'hire_date' => '2027-01-01']);
    $entry = TimetableEntry::create([
        'class_section_id' => $first->id, 'teacher_id' => $teacher1->id, 'room_id' => $room->id,
        'day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '10:00',
        'effective_from' => '2027-01-04', 'effective_until' => '2027-01-04', 'is_published' => true,
    ]);
    $service = app(TimetableConflictService::class);
    expect(fn () => $service->validateEntry([
        'class_section_id' => $second->id, 'teacher_id' => $teacher2->id, 'room_id' => $room->id,
        'day_of_week' => 1, 'start_time' => '09:30', 'end_time' => '10:30',
        'effective_from' => '2027-01-04', 'effective_until' => '2027-01-04',
    ]))->toThrow(DomainException::class);

    $service->generateSessionsForEntry($entry);
    $session = $entry->classSessions()->firstOrFail();
    expect($session->room_id)->toBe($room->id)->and($session->room_name)->toBe('Original Room');
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $this->actingAs($admin)->get('/admin/timetables')->assertOk()->assertSee('Original Room');
    $this->get("/admin/timetables/{$entry->id}")->assertOk()->assertSee('Original Room');
    $room->update(['name' => 'Renamed Room']);
    expect($session->fresh()->room_name)->toBe('Original Room');
});

it('allows admins to configure public branding and safely replace logos', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $this->actingAs($admin)->put('/admin/site-settings', [
        'site_name' => 'Northstar School', 'tagline' => 'Learn boldly', 'contact_email' => 'hello@example.test',
        'contact_phone' => '+12345', 'contact_address' => '1 Main Street', 'logo' => UploadedFile::fake()->image('logo.png'),
    ])->assertRedirect();
    $settings = SiteSetting::firstOrFail();
    Storage::disk('public')->assertExists($settings->logo_path);
    $oldPath = $settings->logo_path;

    $this->actingAs($admin)->put('/admin/site-settings', [
        'site_name' => 'Northstar School', 'logo' => UploadedFile::fake()->image('new-logo.png'),
    ])->assertRedirect();
    Storage::disk('public')->assertMissing($oldPath);

    $this->get('/contact')->assertOk()->assertSee('Northstar School')->assertSee('hello@example.test')->assertSee('+12345')->assertSee('1 Main Street');
    $newLogoPath = $settings->fresh()->logo_path;
    $this->get('/contact')->assertSee(Storage::disk('public')->url($newLogoPath), false);

    $this->actingAs($admin)->put('/admin/site-settings', [
        'site_name' => 'Northstar School', 'remove_logo' => true,
    ])->assertRedirect();
    Storage::disk('public')->assertMissing($newLogoPath);
});

it('validates site setting uploads and keeps the module admin-only', function () {
    $student = User::factory()->create(['role' => UserRole::Student, 'must_change_password' => false]);
    $this->actingAs($student)->get('/admin/site-settings')->assertForbidden();
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $this->actingAs($admin)->put('/admin/site-settings', [
        'site_name' => 'Safe School', 'logo' => UploadedFile::fake()->create('not-an-image.php', 10, 'application/x-php'),
    ])->assertSessionHasErrors('logo');
});

it('keeps existing inactive room assignments editable but blocks new assignments', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin, 'must_change_password' => false]);
    $inactiveRoom = Room::create(['code' => 'OLD-1', 'name' => 'Old Room', 'is_active' => false]);
    $anotherInactiveRoom = Room::create(['code' => 'OLD-2', 'name' => 'Another Old Room', 'is_active' => false]);
    $section = roomTestSection();
    $section->update(['room_id' => $inactiveRoom->id]);

    $this->actingAs($admin)->put("/admin/sections/{$section->id}", [
        'name' => $section->name,
        'delivery_mode' => 'in_campus',
        'capacity' => $section->capacity,
        'room_id' => $inactiveRoom->id,
    ])->assertRedirect();
    $this->get('/admin/sections')->assertOk()->assertSee('Old Room');
    $this->get("/admin/sections/{$section->id}")->assertOk()->assertSee('Old Room');

    $this->put("/admin/sections/{$section->id}", [
        'name' => $section->name,
        'delivery_mode' => 'in_campus',
        'capacity' => $section->capacity,
        'room_id' => $anotherInactiveRoom->id,
    ])->assertSessionHasErrors('room_id');

    $this->put("/admin/sections/{$section->id}", [
        'name' => $section->name,
        'delivery_mode' => 'in_campus',
        'capacity' => $section->capacity,
        'room_id' => '',
    ])->assertSessionHasErrors('room_id');
});

it('backfills exact legacy room labels without merging case variants', function () {
    $connectionName = 'room_migration_test';
    config(['database.connections.'.$connectionName => config('database.connections.sqlite')]);
    config(['database.connections.'.$connectionName.'.database' => ':memory:']);
    DB::purge($connectionName);

    $previousConnection = DB::getDefaultConnection();
    DB::setDefaultConnection($connectionName);

    try {
        Schema::create('class_sections', function ($table): void {
            $table->id();
            $table->string('room_name')->nullable();
        });
        Schema::create('timetable_entries', function ($table): void {
            $table->id();
            $table->foreignId('class_section_id')->constrained()->cascadeOnDelete();
            $table->string('room_name')->nullable();
        });
        Schema::create('class_sessions', function ($table): void {
            $table->id();
            $table->foreignId('timetable_entry_id')->nullable()->constrained()->nullOnDelete();
            $table->string('room_name')->nullable();
        });

        $sectionId = DB::table('class_sections')->insertGetId(['room_name' => 'Lab A']);
        $entryId = DB::table('timetable_entries')->insertGetId([
            'class_section_id' => $sectionId,
            'room_name' => 'lab a',
        ]);
        DB::table('class_sessions')->insert([
            'timetable_entry_id' => $entryId,
            'room_name' => 'Lab A',
        ]);

        $migration = require database_path('migrations/2026_12_18_000013_add_rooms_and_room_references.php');
        $migration->up();

        expect(DB::table('rooms')->orderBy('id')->pluck('name')->all())->toBe(['Lab A', 'lab a']);
        expect(DB::table('class_sections')->where('id', $sectionId)->value('room_id'))
            ->toBe(DB::table('class_sessions')->where('timetable_entry_id', $entryId)->value('room_id'));
        expect(DB::table('timetable_entries')->where('id', $entryId)->value('room_id'))
            ->not->toBe(DB::table('class_sections')->where('id', $sectionId)->value('room_id'));
        expect(DB::table('class_sessions')->where('timetable_entry_id', $entryId)->value('room_name'))->toBe('Lab A');
        expect(DB::select('PRAGMA foreign_key_check'))->toBeEmpty();

        $migration->down();

        expect(DB::table('class_sections')->where('id', $sectionId)->value('room_name'))->toBe('Lab A');
        expect(DB::table('timetable_entries')->where('id', $entryId)->value('room_name'))->toBe('lab a');
        expect(DB::table('class_sessions')->where('timetable_entry_id', $entryId)->value('room_name'))->toBe('Lab A');
    } finally {
        DB::setDefaultConnection($previousConnection);
        DB::purge($connectionName);
    }
});
