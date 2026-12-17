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

        $lessons = VideoLesson::whereIn('class_section_id', $sectionIds)
            ->with('classSection.courseOffering.course')
            ->orderBy('sort_order')
            ->paginate(20);

        return view('pages.client.features.student.video_lessons.index', compact('lessons'));
    }

    public function show(Request $request, VideoLesson $videoLesson): View
    {
        $student = $request->user()->student;
        $this->authorize('view', $videoLesson->classSection);

        $progress = VideoLessonProgress::firstOrCreate(
            ['video_lesson_id' => $videoLesson->id, 'student_id' => $student->id],
            ['status' => VideoProgressStatus::InProgress, 'first_accessed_at' => now()]
        );

        return view('pages.client.features.student.video_lessons.show', compact('videoLesson', 'progress'));
    }

    public function store(Request $request, VideoLesson $videoLesson): RedirectResponse
    {
        $student = $request->user()->student;
        $this->authorize('view', $videoLesson->classSection);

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
