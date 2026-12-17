<?php

namespace App\Http\Controllers\Student;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\TimetableEntry;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimetableController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        $sectionIds = $student
            ? $student->enrollments()->where('status', EnrollmentStatus::Confirmed)->pluck('class_section_id')
            : collect();

        $entries = TimetableEntry::whereIn('class_section_id', $sectionIds)
            ->where('is_published', true)
            ->with(['classSection.courseOffering.course', 'teacher.user'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $upcomingSessions = ClassSession::whereIn('class_section_id', $sectionIds)
            ->whereDate('session_date', '>=', today())
            ->with(['classSection.courseOffering.course', 'teacher.user'])
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->limit(20)
            ->get();

        return view('pages.client.features.student.timetable.index', compact('entries', 'upcomingSessions'));
    }
}
