<?php
require __DIR__ . '/auth.php';

use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\WebsiteController;
use App\Http\Controllers\Student;
use App\Http\Controllers\ThemePreferenceController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Route;

// Public School Website Routes
Route::name('public.')->group(function () {
    Route::get('/', [WebsiteController::class, 'index'])->name('home');
    Route::get('/about', [WebsiteController::class, 'about'])->name('about');
    Route::get('/courses', [WebsiteController::class, 'courses'])->name('courses');
    Route::get('/teachers', [WebsiteController::class, 'teachers'])->name('teachers');
    Route::get('/activities', [WebsiteController::class, 'activities'])->name('activities');
    Route::get('/achievements', [WebsiteController::class, 'achievements'])->name('achievements');
    Route::get('/news', [WebsiteController::class, 'news'])->name('news');
    Route::get('/faqs', [WebsiteController::class, 'faqs'])->name('faqs');
    Route::get('/contact', [WebsiteController::class, 'contact'])->name('contact');
    Route::post('/contact', [WebsiteController::class, 'submitContact'])->middleware('throttle:5,1')->name('contact.store');
    Route::get('/pages/{slug}', [WebsiteController::class, 'page'])->name('page');
});

Route::get('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('public.home');
})->middleware('auth')->name('logout.get');

Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    return redirect()->route($request->user()->role->dashboardRouteName());
})->middleware(['auth', 'active', 'password.changed'])->name('dashboard');

Route::middleware(['auth', 'active', 'password.changed'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/preferences/theme', [ThemePreferenceController::class, 'update'])->name('preferences.theme.update');

    // Shared Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Admin Routes
    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
            Route::resource('levels', Admin\LevelController::class);
            Route::resource('batches', Admin\BatchController::class);
            Route::resource('students', Admin\StudentController::class);
            Route::resource('teachers', Admin\TeacherController::class);
            Route::resource('courses', Admin\CourseController::class);
            Route::resource('offerings', Admin\CourseOfferingController::class);
            Route::resource('sections', Admin\ClassSectionController::class);
            Route::resource('rooms', Admin\RoomController::class);
            Route::resource('enrollments', Admin\EnrollmentController::class);
            Route::resource('timetables', Admin\TimetableController::class);
            Route::resource('examinations', Admin\ExaminationController::class);
            Route::resource('posts', Admin\PostController::class);
            Route::resource('activities', Admin\ActivityController::class);
            Route::resource('achievements', Admin\AchievementController::class);
            Route::resource('cms-pages', Admin\CmsPageController::class);
            Route::get('site-settings', [Admin\SiteSettingController::class, 'edit'])->name('site-settings.edit');
            Route::put('site-settings', [Admin\SiteSettingController::class, 'update'])->name('site-settings.update');
            Route::resource('holidays', Admin\SchoolHolidayController::class);
            Route::resource('attendance-policies', Admin\AttendancePolicyController::class);
            Route::resource('grade-scales', Admin\GradeScaleController::class);
            Route::resource('teaching-assignments', Admin\TeachingAssignmentController::class);
            Route::resource('video-lessons', Admin\VideoLessonController::class);
            Route::resource('faqs', Admin\FaqController::class);
            Route::resource('contact-messages', Admin\ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);
            Route::resource('materials', Admin\ClassMaterialController::class);
            Route::post('/activities/{activity}/attendance', [Admin\ActivityController::class, 'markAttendance'])->name('activities.attendance');
            Route::get('/sessions', [Admin\ClassSessionController::class, 'index'])->name('sessions.index');
            Route::get('/sessions/{session}', [Admin\ClassSessionController::class, 'show'])->name('sessions.show');
            Route::patch('/sessions/{session}', [Admin\ClassSessionController::class, 'update'])->name('sessions.update');
            Route::post('/sessions/{session}/override-attendance', [Admin\ClassSessionController::class, 'overrideAttendance'])->name('sessions.override-attendance');
            Route::get('/reports/progress', [Admin\ReportController::class, 'progress'])->name('reports.progress');
            Route::get('/reports/audit-logs', [Admin\ReportController::class, 'auditLogs'])->name('reports.audit-logs');
            Route::get('/reports/sync-logs', [Admin\ReportController::class, 'syncLogs'])->name('reports.sync-logs');
            Route::post('/reports/sync-logs/{syncLog}/retry', [Admin\ReportController::class, 'retrySync'])->name('reports.sync-logs.retry');
            Route::get('/integrations', [Admin\IntegrationController::class, 'index'])->name('integrations.index');
            Route::put('/integrations/{provider}', [Admin\IntegrationController::class, 'update'])->name('integrations.update');
        });

    // Teacher Routes
    Route::middleware(['role:teacher'])
        ->prefix('teacher')
        ->name('teacher.')
        ->group(function () {
            Route::get('/dashboard', [Teacher\DashboardController::class, 'index'])->name('dashboard');
            Route::get('/attendance', [Teacher\AttendanceController::class, 'index'])->name('attendance.index');
            Route::get('/attendance/{session}', [Teacher\AttendanceController::class, 'show'])->name('attendance.show');
            Route::post('/attendance/{session}', [Teacher\AttendanceController::class, 'store'])->name('attendance.store');
            Route::get('/examinations', [Teacher\ExaminationController::class, 'index'])->name('examinations.index');
            Route::get('/examinations/{examination}', [Teacher\ExaminationController::class, 'show'])->name('examinations.show');
            Route::post('/examinations/{examination}', [Teacher\ExaminationController::class, 'store'])->name('examinations.store');
            Route::get('/timetable', [Teacher\TimetableController::class, 'index'])->name('timetable.index');
            Route::get('/sections', [Teacher\SectionController::class, 'index'])->name('sections.index');
            Route::get('/sections/{section}', [Teacher\SectionController::class, 'show'])->name('sections.show');
            Route::resource('materials', Teacher\ClassMaterialController::class)->only(['index', 'create', 'store', 'destroy']);
        });

    // Student Routes
    Route::middleware(['role:student'])
        ->prefix('student')
        ->name('student.')
        ->group(function () {
            Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('dashboard');
            Route::get('/courses', [Student\CourseEnrollmentController::class, 'index'])->name('courses.index');
            Route::get('/courses/{offering}', [Student\CourseEnrollmentController::class, 'show'])->name('courses.show');
            Route::post('/sections/{section}/enroll', [Student\CourseEnrollmentController::class, 'store'])->name('courses.enroll');
            Route::delete('/enrollments/{enrollment}', [Student\CourseEnrollmentController::class, 'destroy'])->name('enrollments.destroy');
            Route::get('/results', [Student\ResultController::class, 'index'])->name('results.index');
            Route::get('/results/{result}', [Student\ResultController::class, 'show'])->name('results.show');
            Route::get('/results/{result}/download', [Student\ResultController::class, 'download'])->name('results.download');
            Route::get('/timetable', [Student\TimetableController::class, 'index'])->name('timetable.index');
            Route::resource('materials', Student\ClassMaterialController::class)->only(['index', 'show']);
            Route::get('/activities', [Student\ActivityController::class, 'index'])->name('activities.index');
            Route::post('/activities/{activity}/register', [Student\ActivityController::class, 'store'])->name('activities.register');
            Route::delete('/activities/{activity}/register', [Student\ActivityController::class, 'destroy'])->name('activities.unregister');
            Route::get('/video-lessons', [Student\VideoLessonController::class, 'index'])->name('video-lessons.index');
            Route::get('/video-lessons/{videoLesson}', [Student\VideoLessonController::class, 'show'])->name('video-lessons.show');
            Route::post('/video-lessons/{videoLesson}/complete', [Student\VideoLessonController::class, 'store'])->name('video-lessons.complete');
        });
});

require __DIR__ . '/auth.php';
