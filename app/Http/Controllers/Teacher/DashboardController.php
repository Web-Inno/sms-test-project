<?php

namespace App\Http\Controllers\Teacher;

use App\Enums\ExamStatus;
use App\Enums\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\ClassMaterial;
use App\Models\ClassSession;
use App\Models\Examination;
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
                ->with(['classSection.courseOffering.course', 'teacher.user'])
                ->orderBy('start_time')
                ->get()
            : collect();

        $assignedSections = $teacher
            ? $teacher->classSections()->with('courseOffering.course')->get()
            : collect();

        $sectionIds = $assignedSections->pluck('id');

        $upcomingSessions = $teacher
            ? ClassSession::query()
                ->where('teacher_id', $teacher->id)
                ->whereDate('session_date', '>=', today())
                ->where('status', '!=', SessionStatus::Cancelled)
                ->with(['classSection.courseOffering.course'])
                ->orderBy('session_date')
                ->orderBy('start_time')
                ->limit(6)
                ->get()
            : collect();

        $upcomingExams = $sectionIds->isEmpty()
            ? collect()
            : Examination::query()
                ->whereIn('class_section_id', $sectionIds)
                ->whereIn('status', [ExamStatus::Draft, ExamStatus::Submitted])
                ->with('classSection.courseOffering.course')
                ->orderBy('exam_date')
                ->limit(6)
                ->get();

        $recentMaterials = $sectionIds->isEmpty()
            ? collect()
            : ClassMaterial::query()
                ->whereIn('class_section_id', $sectionIds)
                ->with('classSection.courseOffering.course')
                ->latest()
                ->limit(5)
                ->get();

        return view('clients.teachers.dashboard.index', compact(
            'teacher',
            'todaySessions',
            'assignedSections',
            'upcomingSessions',
            'upcomingExams',
            'recentMaterials',
        ));
    }
}
