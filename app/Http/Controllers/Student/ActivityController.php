<?php

namespace App\Http\Controllers\Student;

use App\Enums\ActivityStage;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityRegistration;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;

        $query = Activity::visibleTo($request->user())
            ->where('stage', ActivityStage::Pre)
            ->withCount('registrations')
            ->when($student, fn ($q) => $q->with([
                'registrations' => fn ($rq) => $rq->where('student_id', $student->id),
            ]));

        $activities = $this->applySort($query, $request, 'title', 'start_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        $registrationStates = $student
            ? $activities->getCollection()->mapWithKeys(fn (Activity $activity) => [
                $activity->id => $activity->registrationEligibility($student),
            ])
            : collect();

        return view('clients.students.activities.index', compact('activities', 'registrationStates'));
    }

    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $student = $request->user()->student;
        if (! $student || ! $request->user()->isActive()) {
            abort(403, 'Student profile required.');
        }

        $alreadyRegistered = false;

        try {
            DB::transaction(function () use ($activity, $student, &$alreadyRegistered): void {
                $activity = Activity::query()->lockForUpdate()->findOrFail($activity->id);

                $eligibility = $activity->registrationEligibility($student);

                if ($eligibility['registered']) {
                    $alreadyRegistered = true;

                    return;
                }

                if (! $eligibility['allowed']) {
                    throw new DomainException($eligibility['reason'] ?? 'Registration is not available for this activity.');
                }

                ActivityRegistration::create([
                    'activity_id' => $activity->id,
                    'student_id' => $student->id,
                    'registered_at' => now(),
                ]);
            });
        } catch (DomainException $e) {
            return back()->withErrors(['activity' => $e->getMessage()]);
        }

        return redirect()
            ->route('student.activities.index')
            ->with('status', $alreadyRegistered ? 'already-registered' : 'activity-registered');
    }

    public function destroy(Request $request, Activity $activity): RedirectResponse
    {
        $student = $request->user()->student;
        if (! $student || ! $request->user()->isActive()) {
            abort(403, 'Student profile required.');
        }

        if ($activity->start_at && $activity->start_at->isPast()) {
            return back()->withErrors(['activity' => 'Cannot cancel registration after the activity has started.']);
        }

        $deleted = ActivityRegistration::query()
            ->where('activity_id', $activity->id)
            ->where('student_id', $student->id)
            ->delete();

        if (! $deleted) {
            return back()->withErrors(['activity' => 'You are not registered for this activity.']);
        }

        return redirect()->route('student.activities.index')->with('status', 'activity-unregistered');
    }
}
