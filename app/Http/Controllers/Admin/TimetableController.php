<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use App\Services\TimetableConflictService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimetableController extends Controller
{
    public function __construct(private readonly TimetableConflictService $conflictService) {}

    public function index(): View
    {
        $entries = TimetableEntry::with(['classSection.courseOffering.course', 'teacher.user'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(30);

        return view('pages.admin.features.timetables.index', compact('entries'));
    }

    public function create(): View
    {
        $sections = ClassSection::with('courseOffering.course')->where('is_active', true)->get();
        $teachers = Teacher::with('user')->where('employment_status', 'active')->get();

        return view('pages.admin.features.timetables.create', compact('sections', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_section_id' => ['required', 'exists:class_sections,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room_name' => ['nullable', 'string', 'max:100'],
            'meeting_url' => ['nullable', 'url'],
            'effective_from' => ['required', 'date'],
            'effective_until' => ['required', 'date', 'after_or_equal:effective_from'],
            'is_published' => ['boolean'],
        ]);

        try {
            $this->conflictService->validateEntry($validated);
        } catch (DomainException $e) {
            return back()->withErrors(['schedule' => $e->getMessage()])->withInput();
        }

        $entry = TimetableEntry::create($validated);

        if ($entry->is_published) {
            $this->conflictService->generateSessionsForEntry($entry);
        }

        return redirect()->route('admin.timetables.show', $entry)->with('status', 'timetable-created');
    }

    public function show(TimetableEntry $timetable): View
    {
        $timetable->load(['classSection', 'teacher.user', 'classSessions']);

        return view('pages.admin.features.timetables.show', compact('timetable'));
    }

    public function edit(TimetableEntry $timetable): View
    {
        $sections = ClassSection::with('courseOffering.course')->get();
        $teachers = Teacher::with('user')->get();

        return view('pages.admin.features.timetables.edit', compact('timetable', 'sections', 'teachers'));
    }

    public function update(Request $request, TimetableEntry $timetable): RedirectResponse
    {
        $validated = $request->validate([
            'class_section_id' => ['required', 'exists:class_sections,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room_name' => ['nullable', 'string', 'max:100'],
            'meeting_url' => ['nullable', 'url'],
            'effective_from' => ['required', 'date'],
            'effective_until' => ['required', 'date', 'after_or_equal:effective_from'],
            'is_published' => ['boolean'],
        ]);

        try {
            $this->conflictService->validateEntry($validated, $timetable->id);
        } catch (DomainException $e) {
            return back()->withErrors(['schedule' => $e->getMessage()])->withInput();
        }

        $timetable->update($validated);

        ClassSession::where('timetable_entry_id', $timetable->id)
            ->where('status', SessionStatus::Scheduled)
            ->whereDate('session_date', '>=', today())
            ->delete();

        if ($timetable->is_published) {
            $this->conflictService->generateSessionsForEntry($timetable);
        }

        return redirect()->route('admin.timetables.show', $timetable)->with('status', 'timetable-updated');
    }

    public function destroy(TimetableEntry $timetable): RedirectResponse
    {
        ClassSession::where('timetable_entry_id', $timetable->id)
            ->where('status', SessionStatus::Scheduled)
            ->whereDate('session_date', '>=', today())
            ->delete();

        $timetable->delete();

        return redirect()->route('admin.timetables.index')->with('status', 'timetable-deleted');
    }
}
