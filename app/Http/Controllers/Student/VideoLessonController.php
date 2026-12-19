<?php

namespace App\Http\Controllers\Student;

use App\Enums\EnrollmentStatus;
use App\Enums\VideoProgressStatus;
use App\Http\Controllers\Controller;
use App\Models\VideoLesson;
use App\Models\VideoLessonProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoLessonController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        $sectionIds = $student
            ? $student->enrollments()->where('status', EnrollmentStatus::Confirmed)->pluck('class_section_id')
            : collect();

        $lessons = $this->applySort(
            VideoLesson::query()
                ->whereIn('class_section_id', $sectionIds)
                ->where('is_published', true)
                ->where('available_from', '<=', now())
                ->where('available_until', '>=', now())
                ->with('classSection.courseOffering.course'),
            $request,
            'title',
            'sort_order',
            'asc'
        )->paginate(20)->withQueryString();

        return view('clients.students.video_lessons.index', compact('lessons'));
    }

    public function show(Request $request, VideoLesson $videoLesson): View
    {
        $student = $request->user()->student;
        $this->authorize('view', $videoLesson->classSection);
        abort_unless($videoLesson->isAvailableNow(), 404, 'This lesson is not available.');

        $progress = VideoLessonProgress::firstOrCreate(
            ['video_lesson_id' => $videoLesson->id, 'student_id' => $student->id],
            ['status' => VideoProgressStatus::InProgress, 'first_accessed_at' => now()]
        );

        $videoLesson->load('classSection.courseOffering.course');

        return view('clients.students.video_lessons.show', compact('videoLesson', 'progress'));
    }

    public function store(Request $request, VideoLesson $videoLesson): RedirectResponse
    {
        $student = $request->user()->student;
        $this->authorize('view', $videoLesson->classSection);
        abort_unless($videoLesson->isAvailableNow(), 404, 'This lesson is not available.');

        $validated = $request->validate([
            'checkpoint_score' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        VideoLessonProgress::updateOrCreate(
            ['video_lesson_id' => $videoLesson->id, 'student_id' => $student->id],
            [
                'status' => VideoProgressStatus::Completed,
                'first_accessed_at' => now(),
                'completed_at' => now(),
                'checkpoint_score' => $validated['checkpoint_score'] ?? null,
            ]
        );

        return redirect()->route('student.video-lessons.show', $videoLesson)->with('status', 'lesson-completed');
    }
}
