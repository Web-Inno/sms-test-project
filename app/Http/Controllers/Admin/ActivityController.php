<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = $this->applySort(Activity::query(), $request, 'title', 'start_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.features.activities.index', compact('activities'));
    }

    public function create(): View
    {
        return view('pages.admin.features.activities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:50'],
            'stage' => ['required', 'in:pre,post'],
            'visibility' => ['required', 'in:private,public'],
            'start_at' => array_filter([
                'required',
                'date',
                $request->input('stage') === 'pre' ? 'after_or_equal:today' : null,
            ]),
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'venue' => ['nullable', 'string', 'max:255'],
            'registration_deadline' => ['nullable', 'date', 'before_or_equal:start_at'],
            'max_participants' => ['nullable', 'integer', 'between:1,100000'],
            'target_audience' => ['required', 'in:all,students,teachers'],
            'outcome_summary' => ['nullable', 'string'],
            'is_published' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.Str::lower(Str::random(6));
        $activity = Activity::create($validated);

        return redirect()->route('admin.activities.show', $activity)->with('status', 'activity-created');
    }

    public function show(Activity $activity): View
    {
        $activity->load('registrations.student.user');

        return view('pages.admin.features.activities.show', compact('activity'));
    }

    public function edit(Activity $activity): View
    {
        return view('pages.admin.features.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:50'],
            'stage' => ['required', 'in:pre,post'],
            'visibility' => ['required', 'in:private,public'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'venue' => ['nullable', 'string', 'max:255'],
            'registration_deadline' => ['nullable', 'date', 'before_or_equal:start_at'],
            'max_participants' => ['nullable', 'integer', 'between:1,100000'],
            'target_audience' => ['required', 'in:all,students,teachers'],
            'outcome_summary' => ['nullable', 'string'],
            'is_published' => ['boolean'],
        ]);

        $registeredCount = $activity->registrations()->count();
        if ($validated['max_participants'] !== null && (int) $validated['max_participants'] < $registeredCount) {
            return back()
                ->withErrors(['max_participants' => "Maximum participants cannot be lower than the {$registeredCount} existing registration(s)."])
                ->withInput();
        }

        $activity->update($validated);

        return redirect()->route('admin.activities.show', $activity)->with('status', 'activity-updated');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return redirect()->route('admin.activities.index')->with('status', 'activity-deleted');
    }

    public function markAttendance(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'attendance' => ['required', 'array'],
            'attendance.*.student_id' => ['required', 'exists:students,id'],
            'attendance.*.attended' => ['required', 'boolean'],
        ]);

        $studentIds = collect($validated['attendance'])->pluck('student_id')->map(fn ($id) => (int) $id)->all();

        $registeredIds = ActivityRegistration::query()
            ->where('activity_id', $activity->id)
            ->whereIn('student_id', $studentIds)
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count(array_diff($studentIds, $registeredIds)) > 0) {
            return back()->withErrors(['attendance' => 'Attendance can only be marked for registered participants.']);
        }

        if ($activity->start_at && $activity->start_at->isFuture()) {
            return back()->withErrors(['attendance' => 'Attendance cannot be marked before the activity starts.']);
        }

        foreach ($validated['attendance'] as $row) {
            ActivityRegistration::where('activity_id', $activity->id)
                ->where('student_id', $row['student_id'])
                ->update(['attended' => $row['attended']]);
        }

        AuditLogger::log('activity_attendance_marked', $activity, null, [
            'count' => count($validated['attendance']),
        ]);

        return redirect()->route('admin.activities.show', $activity)->with('status', 'activity-attendance-updated');
    }
}
