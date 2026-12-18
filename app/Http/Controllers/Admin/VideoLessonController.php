<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Jobs\GrantDriveVideoAccessJob;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\VideoLesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoLessonController extends Controller
{
    public function index(Request $request): View
    {
        $lessons = $this->applySort(
            VideoLesson::with('classSection.courseOffering.course'),
            $request,
            'title',
            'sort_order',
            'asc'
        )->paginate(20)->withQueryString();

        return view('pages.admin.features.video_lessons.index', compact('lessons'));
    }

    public function create(): View
    {
        $sections = ClassSection::with('courseOffering.course')->where('is_active', true)->get();

        return view('pages.admin.features.video_lessons.create', compact('sections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_section_id' => ['required', 'exists:class_sections,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'drive_file_id' => ['required', 'string', 'max:255'],
            'duration_hours' => ['nullable', 'integer', 'between:0,999'],
            'duration_minutes' => ['nullable', 'integer', 'between:0,59'],
            'available_from' => ['required', 'date', 'after_or_equal:today'],
            'available_until' => ['required', 'date', 'after:available_from'],
            'is_required' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'between:0,65535'],
        ]);

        $validated['sort_order'] ??= ((int) VideoLesson::where('class_section_id', $validated['class_section_id'])->max('sort_order')) + 1;

        $lesson = VideoLesson::create($validated);

        Enrollment::where('class_section_id', $lesson->class_section_id)
            ->where('status', EnrollmentStatus::Confirmed)
            ->pluck('student_id')
            ->each(fn (int $studentId) => GrantDriveVideoAccessJob::dispatch($studentId, $lesson->class_section_id));

        return redirect()->route('admin.video-lessons.show', $lesson)->with('status', 'video-lesson-created');
    }

    public function show(VideoLesson $videoLesson): View
    {
        $videoLesson->load(['classSection', 'progress.student.user']);

        return view('pages.admin.features.video_lessons.show', compact('videoLesson'));
    }

    public function edit(VideoLesson $videoLesson): View
    {
        return view('pages.admin.features.video_lessons.edit', compact('videoLesson'));
    }

    public function update(Request $request, VideoLesson $videoLesson): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'drive_file_id' => ['required', 'string', 'max:255'],
            'duration_hours' => ['nullable', 'integer', 'between:0,999'],
            'duration_minutes' => ['nullable', 'integer', 'between:0,59'],
            'available_from' => ['required', 'date'],
            'available_until' => ['required', 'date', 'after:available_from'],
            'is_required' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'between:0,65535'],
        ]);

        $videoLesson->update($validated);

        return redirect()->route('admin.video-lessons.show', $videoLesson)->with('status', 'video-lesson-updated');
    }

    public function destroy(VideoLesson $videoLesson): RedirectResponse
    {
        $videoLesson->delete();

        return redirect()->route('admin.video-lessons.index')->with('status', 'video-lesson-deleted');
    }
}
