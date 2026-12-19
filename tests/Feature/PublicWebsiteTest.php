<?php

use App\Enums\ActivityStage;
use App\Enums\ContentVisibility;
use App\Enums\PostType;
use App\Enums\UserRole;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\CmsPage;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Level;
use App\Models\Post;
use App\Models\Teacher;
use App\Models\User;

it('renders all public school website pages, unified about page, and handles contact submissions', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $teacherUser = User::factory()->create(['role' => UserRole::Teacher, 'name' => 'Dr. Ada Lovelace']);
    Teacher::create([
        'user_id' => $teacherUser->id,
        'teacher_code' => 'TCH-PUB-1',
        'specialization' => 'Computer Science',
        'qualifications' => 'Ph.D.',
        'bio' => 'Pioneer in computing.',
        'hire_date' => '2026-01-01',
        'employment_status' => 'active',
        'is_public' => true,
    ]);

    $level = Level::create(['code' => 'LVL-PUB', 'name' => 'Level 1']);
    Course::create([
        'level_id' => $level->id,
        'code' => 'CS-101',
        'title' => 'Foundations of Computing',
        'slug' => 'foundations-of-computing',
        'short_description' => 'Core programming and logic.',
        'duration_value' => 12,
        'duration_unit' => 'week',
        'is_published' => true,
    ]);

    Post::create([
        'type' => PostType::News,
        'title' => 'Spring Semester Open',
        'slug' => 'spring-semester-open',
        'summary' => 'Applications open soon.',
        'body' => 'Full details for Spring Semester.',
        'visibility' => ContentVisibility::Public,
        'is_published' => true,
        'publish_at' => now()->subDay(),
        'created_by' => $admin->id,
    ]);

    $activity = Activity::create([
        'title' => 'Annual Science Fair',
        'slug' => 'annual-science-fair',
        'description' => 'Student showcase.',
        'category' => 'STEM',
        'stage' => ActivityStage::Post,
        'visibility' => ContentVisibility::Public,
        'start_at' => now()->subWeek(),
        'venue' => 'Main Hall',
        'outcome_summary' => 'Over 40 projects presented.',
        'is_published' => true,
    ]);

    Achievement::create([
        'activity_id' => $activity->id,
        'title' => 'Best Robotics Project',
        'slug' => 'best-robotics-project',
        'category' => 'Competition',
        'description' => 'First place in regional robotics.',
        'achieved_on' => now()->subDays(5)->toDateString(),
        'visibility' => ContentVisibility::Public,
        'is_published' => true,
        'published_at' => now()->subDays(5),
    ]);

    CmsPage::create([
        'slug' => 'about-us',
        'title' => 'About Us',
        'content' => 'About our school.',
        'is_published' => true,
        'published_at' => now(),
    ]);
    CmsPage::create([
        'slug' => 'mission',
        'title' => 'Our Mission',
        'content' => 'Educate every learner.',
        'is_published' => true,
        'published_at' => now(),
    ]);
    CmsPage::create([
        'slug' => 'vision',
        'title' => 'Our Vision',
        'content' => 'Lead future-ready education.',
        'is_published' => true,
        'published_at' => now(),
    ]);
    CmsPage::create([
        'slug' => 'history',
        'title' => 'School History',
        'content' => 'Founded in 2020.',
        'is_published' => true,
        'published_at' => now(),
    ]);

    Faq::create([
        'category' => 'Admissions',
        'question' => 'How do I apply?',
        'answer' => 'Contact admissions via our form.',
        'sort_order' => 1,
        'is_published' => true,
    ]);

    $this->get('/')->assertOk()->assertSee('Spring Semester Open');
    $this->get('/courses')->assertOk()->assertSee('Foundations of Computing');
    $this->get('/teachers')->assertOk()->assertSee('Dr. Ada Lovelace');
    $this->get('/activities')->assertOk()->assertSee('Annual Science Fair');
    $this->get('/news')->assertOk()->assertSee('Spring Semester Open');
    $this->get('/about')
        ->assertOk()
        ->assertSee('About our school.')
        ->assertSee('Educate every learner.')
        ->assertSee('Lead future-ready education.')
        ->assertSee('Founded in 2020.')
        ->assertSee('Best Robotics Project')
        ->assertSee('How do I apply?');

    $this->get('/pages/about-us')->assertRedirect(route('public.about'));
    $this->get('/pages/history')->assertRedirect(route('public.about').'#history');
    $this->get('/achievements')->assertRedirect(route('public.about').'#achievements');
    $this->get('/faqs')->assertRedirect(route('public.about').'#faqs');
    $this->get('/contact')->assertOk()->assertSee('Send Us a Message');

    $this->post('/contact', [
        'name' => 'Visitor Name',
        'email' => 'visitor@example.com',
        'phone' => '555-1234',
        'subject' => 'Course Inquiry',
        'message' => 'Please share Batch 2027 dates.',
    ])->assertRedirect(route('public.contact'))
        ->assertSessionHas('status', 'contact-sent');

    $this->assertDatabaseHas('contact_messages', [
        'email' => 'visitor@example.com',
        'subject' => 'Course Inquiry',
    ]);
});
