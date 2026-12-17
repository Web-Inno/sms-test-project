<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $todaySessions = $teacher
            ? ClassSession::where('teacher_id', $teacher->id)
                ->whereDate('session_date', today())
                ->with('classSection.courseOffering.course')
                ->orderBy('start_time')
                ->get()
            : collect();

        $assignedSections = $teacher ? $teacher->classSections()->with('courseOffering.course')->get() : collect();

        return view('pages.client.features.teacher.dashboard.index', compact('teacher', 'todaySessions', 'assignedSections'));
    }
}
