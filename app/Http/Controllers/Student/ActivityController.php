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
        $activities = $this->applySort(
            Activity::visibleTo($request->user())->where('stage', ActivityStage::Pre),
            $request,
            'title',
            'start_at',
            'desc'
        )->paginate(12)->withQueryString();

        $student = $request->user()->student;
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

        try {
            DB::transaction(function () use ($activity, $student): void {
                $activity = Activity::query()->lockForUpdate()->findOrFail($activity->id);

                $eligibility = $activity->registrationEligibility($student);

                if ($eligibility['registered']) {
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

        return redirect()->route('student.activities.index')->with('status', 'activity-registered');
    }
}
