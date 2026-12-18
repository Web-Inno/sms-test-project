<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendancePolicy;
use App\Models\Batch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendancePolicyController extends Controller
{
    public function index(): View
    {
        $policies = AttendancePolicy::with('batch')->latest()->paginate(20);

        return view('pages.admin.features.attendance_policies.index', compact('policies'));
    }

    public function create(): View
    {
        $batches = Batch::latest('start_date')->get();

        return view('pages.admin.features.attendance_policies.create', compact('batches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'batch_id' => ['nullable', 'exists:batches,id', 'unique:attendance_policies,batch_id'],
            'late_weight' => ['required', 'numeric', 'between:0,1'],
            'excused_counts_as' => ['required', 'in:exclude,present,absent'],
            'teacher_edit_window_hours' => ['required', 'integer', 'between:1,65535'],
            'min_attendance_percentage' => ['required', 'numeric', 'between:0,100'],
        ]);

        $policy = AttendancePolicy::create($validated);

        return redirect()->route('admin.attendance-policies.show', $policy)->with('status', 'policy-created');
    }

    public function show(AttendancePolicy $attendancePolicy): View
    {
        return view('pages.admin.features.attendance_policies.show', compact('attendancePolicy'));
    }

    public function edit(AttendancePolicy $attendancePolicy): View
    {
        return view('pages.admin.features.attendance_policies.edit', compact('attendancePolicy'));
    }

    public function update(Request $request, AttendancePolicy $attendancePolicy): RedirectResponse
    {
        $validated = $request->validate([
            'late_weight' => ['required', 'numeric', 'between:0,1'],
            'excused_counts_as' => ['required', 'in:exclude,present,absent'],
            'teacher_edit_window_hours' => ['required', 'integer', 'between:1,65535'],
            'min_attendance_percentage' => ['required', 'numeric', 'between:0,100'],
        ]);

        $attendancePolicy->update($validated);

        return redirect()->route('admin.attendance-policies.show', $attendancePolicy)->with('status', 'policy-updated');
    }

    public function destroy(AttendancePolicy $attendancePolicy): RedirectResponse
    {
        $attendancePolicy->delete();

        return redirect()->route('admin.attendance-policies.index')->with('status', 'policy-deleted');
    }
}
