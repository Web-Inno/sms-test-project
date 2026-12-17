<?php

namespace App\Http\Controllers\Student;

use App\Enums\ActivityStage;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = Activity::visibleTo($request->user())
            ->where('stage', ActivityStage::Pre)
            ->latest('start_at')
            ->paginate(12);

        return view('pages.client.features.student.activities.index', compact('activities'));
    }

    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $student = $request->user()->student;
        if (! $student) {
            abort(403, 'Student profile required.');
        }

        if ($activity->stage !== ActivityStage::Pre || ! $activity->is_published) {
            return back()->withErrors(['activity' => 'Registration is closed for this activity.']);
        }

        if ($activity->registration_deadline && now()->gt($activity->registration_deadline)) {
            return back()->withErrors(['activity' => 'Registration deadline has passed.']);
        }

        if ($activity->max_participants && $activity->registrations()->count() >= $activity->max_participants) {
            return back()->withErrors(['activity' => 'Activity has reached maximum capacity.']);
        }

        ActivityRegistration::firstOrCreate(
            ['activity_id' => $activity->id, 'student_id' => $student->id],
            ['registered_at' => now()]
        );

        return redirect()->route('student.activities.index')->with('status', 'activity-registered');
    }
}
