<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\TimetableEntry;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimetableController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user()->teacher;

        $entries = $teacher
            ? TimetableEntry::where('teacher_id', $teacher->id)
                ->where('is_published', true)
                ->with('classSection.courseOffering.course')
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get()
            : collect();

        $upcomingSessions = $teacher
            ? ClassSession::where('teacher_id', $teacher->id)
                ->whereDate('session_date', '>=', today())
                ->with('classSection.courseOffering.course')
                ->orderBy('session_date')
                ->orderBy('start_time')
                ->limit(20)
                ->get()
            : collect();

        return view('pages.client.features.teacher.timetable.index', compact('entries', 'upcomingSessions'));
    }
}
