<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\SchoolHoliday;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolHolidayController extends Controller
{
    public function index(): View
    {
        $holidays = SchoolHoliday::with('batch')->latest('date')->paginate(20);

        return view('pages.admin.features.holidays.index', compact('holidays'));
    }

    public function create(): View
    {
        $batches = Batch::latest('start_date')->get();

        return view('pages.admin.features.holidays.create', compact('batches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'batch_id' => ['nullable', 'exists:batches,id'],
            'date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $holiday = SchoolHoliday::create($validated);

        return redirect()->route('admin.holidays.show', $holiday)->with('status', 'holiday-created');
    }

    public function show(SchoolHoliday $holiday): View
    {
        return view('pages.admin.features.holidays.show', compact('holiday'));
    }

    public function edit(SchoolHoliday $holiday): View
    {
        $batches = Batch::latest('start_date')->get();

        return view('pages.admin.features.holidays.edit', compact('holiday', 'batches'));
    }

    public function update(Request $request, SchoolHoliday $holiday): RedirectResponse
    {
        $validated = $request->validate([
            'batch_id' => ['nullable', 'exists:batches,id'],
            'date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $holiday->update($validated);

        return redirect()->route('admin.holidays.show', $holiday)->with('status', 'holiday-updated');
    }

    public function destroy(SchoolHoliday $holiday): RedirectResponse
    {
        $holiday->delete();

        return redirect()->route('admin.holidays.index')->with('status', 'holiday-deleted');
    }
}
