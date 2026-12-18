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

        return view('pages.client.features.student.activities.index', compact('activities'));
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

                if ($activity->stage !== ActivityStage::Pre || ! $activity->is_published) {
                    throw new DomainException('Registration is closed for this activity.');
                }

                if (! in_array($activity->target_audience, ['all', 'students'], true)) {
                    throw new DomainException('You are not eligible to register for this activity.');
                }

                $alreadyRegistered = ActivityRegistration::query()
                    ->where('activity_id', $activity->id)
                    ->where('student_id', $student->id)
                    ->exists();

                if ($alreadyRegistered) {
                    return;
                }

                $deadline = $activity->registration_deadline ?? $activity->start_at;
                if ($deadline && now()->greaterThan($deadline)) {
                    throw new DomainException('Registration deadline has passed.');
                }

                if ($activity->max_participants !== null) {
                    $registeredCount = ActivityRegistration::query()
                        ->where('activity_id', $activity->id)
                        ->count();

                    if ($registeredCount >= $activity->max_participants) {
                        throw new DomainException('Activity has reached maximum capacity.');
                    }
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
