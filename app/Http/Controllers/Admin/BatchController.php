<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function index(Request $request): View
    {
        $batches = $this->applySort(Batch::query(), $request, 'name', 'start_date', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.features.batches.index', compact('batches'));
    }

    public function create(): View
    {
        return view('pages.admin.features.batches.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:batches,code'],
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
        ]);

        Batch::create($validated);

        return redirect()->route('admin.batches.index')->with('status', 'batch-created');
    }

    public function show(Batch $batch): View
    {
        return view('pages.admin.features.batches.show', compact('batch'));
    }

    public function edit(Batch $batch): View
    {
        return view('pages.admin.features.batches.edit', compact('batch'));
    }

    public function update(Request $request, Batch $batch): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:batches,code,'.$batch->id],
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
        ]);

        $batch->update($validated);

        return redirect()->route('admin.batches.index')->with('status', 'batch-updated');
    }

    public function destroy(Batch $batch): RedirectResponse
    {
        $batch->delete();

        return redirect()->route('admin.batches.index')->with('status', 'batch-deleted');
    }
}
