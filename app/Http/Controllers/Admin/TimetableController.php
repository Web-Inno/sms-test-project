<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DeliveryMode;
use App\Enums\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Room;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use App\Services\AuditLogger;
use App\Services\RoomAssignmentService;
use App\Services\TimetableConflictService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TimetableController extends Controller
{
    public function __construct(
        private readonly TimetableConflictService $conflictService,
        private readonly RoomAssignmentService $rooms,
    ) {}

    public function index(): View
    {
        $entries = TimetableEntry::with(['classSection.courseOffering.course', 'teacher.user', 'room'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(30);

        return view('pages.admin.features.timetables.index', compact('entries'));
    }

    public function create(): View
    {
        return view('pages.admin.features.timetables.create', [
            'rooms' => Room::where('is_active', true)->orderBy('code')->get(),
            'sections' => ClassSection::with('courseOffering.course')->where('is_active', true)->get(),
            'teachers' => Teacher::with('user')->where('employment_status', 'active')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_section_id' => ['required', 'exists:class_sections,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'meeting_url' => ['nullable', 'url'],
            'effective_from' => ['required', 'date', 'after_or_equal:today'],
            'effective_until' => ['required', 'date', 'after_or_equal:effective_from'],
            'is_published' => ['boolean'],
        ]);

        $this->prepareRoom($validated);

        try {
            $this->conflictService->validateEntry($validated);
        } catch (DomainException $e) {
            return back()->withErrors(['schedule' => $e->getMessage()])->withInput();
        }

        $entry = DB::transaction(function () use ($validated): TimetableEntry {
            $entry = TimetableEntry::create($validated);
            AuditLogger::log('timetable_created', $entry);

            if ($entry->is_published) {
                $this->conflictService->generateSessionsForEntry($entry);
            }

            return $entry;
        });

        return redirect()->route('admin.timetables.show', $entry)->with('status', 'timetable-created');
    }

    public function show(TimetableEntry $timetable): View
    {
        $timetable->load(['classSection', 'teacher.user', 'room', 'classSessions.room']);

        return view('pages.admin.features.timetables.show', compact('timetable'));
    }

    public function edit(TimetableEntry $timetable): View
    {
        $rooms = Room::query()
            ->where('is_active', true)
            ->when($timetable->room_id, fn ($query, $roomId) => $query->orWhere('id', $roomId))
            ->orderBy('code')
            ->get();
        $sections = ClassSection::with('courseOffering.course')
            ->where(fn ($query) => $query->where('is_active', true)->orWhere('id', $timetable->class_section_id))
            ->get();
        $teachers = Teacher::with('user')
            ->where(fn ($query) => $query->where('employment_status', 'active')->orWhere('id', $timetable->teacher_id))
            ->get();

        return view('pages.admin.features.timetables.edit', compact('timetable', 'rooms', 'sections', 'teachers'));
    }

    public function update(Request $request, TimetableEntry $timetable): RedirectResponse
    {
        $validated = $request->validate([
            'class_section_id' => ['required', 'exists:class_sections,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'meeting_url' => ['nullable', 'url'],
            'effective_from' => ['required', 'date'],
            'effective_until' => ['required', 'date', 'after_or_equal:effective_from'],
            'is_published' => ['boolean'],
        ]);

        $this->prepareRoom($validated, $timetable->room_id);

        try {
            $this->conflictService->validateEntry($validated, $timetable->id);
        } catch (DomainException $e) {
            return back()->withErrors(['schedule' => $e->getMessage()])->withInput();
        }

        DB::transaction(function () use ($timetable, $validated): void {
            $old = $timetable->only(['class_section_id', 'teacher_id', 'day_of_week', 'start_time', 'end_time', 'room_id', 'effective_from', 'effective_until']);
            $timetable->update($validated);

            $this->retireFutureSessions($timetable, 'Timetable entry updated');

            if ($timetable->is_published) {
                $this->conflictService->generateSessionsForEntry($timetable);
            }

            AuditLogger::log('timetable_updated', $timetable, $old, $timetable->only(array_keys($old)));
        });

        return redirect()->route('admin.timetables.show', $timetable)->with('status', 'timetable-updated');
    }

    public function destroy(TimetableEntry $timetable): RedirectResponse
    {
        DB::transaction(function () use ($timetable): void {
            $this->retireFutureSessions($timetable, 'Timetable entry deleted');
            $old = $timetable->only(['class_section_id', 'teacher_id', 'day_of_week', 'start_time', 'end_time', 'room_id']);
            $timetable->delete();
            AuditLogger::log('timetable_deleted', $timetable, $old, null);
        });

        return redirect()->route('admin.timetables.index')->with('status', 'timetable-deleted');
    }

    private function retireFutureSessions(TimetableEntry $entry, string $reason): void
    {
        ClassSession::query()
            ->where('timetable_entry_id', $entry->id)
            ->where('status', SessionStatus::Scheduled)
            ->whereDate('session_date', '>=', today())
            ->lockForUpdate()
            ->get()
            ->each(function (ClassSession $session) use ($reason): void {
                if ($session->attendanceRecords()->exists()) {
                    $old = ['status' => $session->status->value];
                    $session->update([
                        'status' => SessionStatus::Cancelled,
                        'cancellation_reason' => $reason,
                    ]);
                    AuditLogger::log('session_cancelled_schedule_change', $session, $old, ['status' => SessionStatus::Cancelled->value], $reason);

                    return;
                }

                $session->delete();
            });
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function prepareRoom(array &$validated, ?int $currentRoomId = null): void
    {
        $section = ClassSection::findOrFail($validated['class_section_id']);

        if ($section->delivery_mode === DeliveryMode::InCampus && empty($validated['room_id']) && $section->room_id) {
            $validated['room_id'] = $section->room_id;
        }

        $this->rooms->assertSectionRoom($section, isset($validated['room_id']) ? (int) $validated['room_id'] : null, $currentRoomId);
        $this->rooms->assertTimetableRoom($section, isset($validated['room_id']) ? (int) $validated['room_id'] : null);
    }
}
