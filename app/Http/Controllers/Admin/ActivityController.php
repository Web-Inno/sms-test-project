<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        $activities = Activity::latest('start_at')->paginate(20);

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
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'venue' => ['nullable', 'string', 'max:255'],
            'registration_deadline' => ['nullable', 'date'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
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
            'end_at' => ['nullable', 'date'],
            'venue' => ['nullable', 'string', 'max:255'],
            'registration_deadline' => ['nullable', 'date'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'target_audience' => ['required', 'in:all,students,teachers'],
            'outcome_summary' => ['nullable', 'string'],
            'is_published' => ['boolean'],
        ]);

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

        foreach ($validated['attendance'] as $row) {
            ActivityRegistration::where('activity_id', $activity->id)
                ->where('student_id', $row['student_id'])
                ->update(['attended' => $row['attended']]);
        }

        return redirect()->route('admin.activities.show', $activity)->with('status', 'activity-attendance-updated');
    }
}
