<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\SchoolHoliday;
use App\Services\AuditLogger;
use App\Services\HolidayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolHolidayController extends Controller
{
    public function __construct(private readonly HolidayService $holidays) {}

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
            'date' => [
                'required',
                'date',
                'after_or_equal:today',
                Rule::unique('school_holidays', 'date')->where(
                    fn ($q) => $request->filled('batch_id')
                        ? $q->where('batch_id', $request->input('batch_id'))
                        : $q->whereNull('batch_id')
                ),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $holiday = DB::transaction(function () use ($validated): SchoolHoliday {
            $holiday = SchoolHoliday::create($validated);
            $this->holidays->onCreated($holiday);
            AuditLogger::log('holiday_created', $holiday);

            return $holiday;
        });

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
            'date' => [
                'required',
                'date',
                Rule::unique('school_holidays', 'date')
                    ->where(fn ($q) => $request->filled('batch_id')
                        ? $q->where('batch_id', $request->input('batch_id'))
                        : $q->whereNull('batch_id'))
                    ->ignore($holiday->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($holiday, $validated): void {
            $original = [
                'date' => $holiday->date?->toDateString(),
                'batch_id' => $holiday->batch_id,
            ];

            $holiday->update($validated);
            $this->holidays->onUpdated($holiday, $original);
            AuditLogger::log('holiday_updated', $holiday, $original, $holiday->only(['date', 'batch_id']));
        });

        return redirect()->route('admin.holidays.show', $holiday)->with('status', 'holiday-updated');
    }

    public function destroy(SchoolHoliday $holiday): RedirectResponse
    {
        DB::transaction(function () use ($holiday): void {
            $holiday->delete();
            $this->holidays->onDeleted($holiday);
            AuditLogger::log('holiday_deleted', $holiday);
        });

        return redirect()->route('admin.holidays.index')->with('status', 'holiday-deleted');
    }
}
