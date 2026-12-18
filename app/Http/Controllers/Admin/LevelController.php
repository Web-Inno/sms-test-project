<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LevelController extends Controller
{
    public function index(Request $request): View
    {
        $levels = $this->applySort(Level::query(), $request, 'name', 'sort_order', 'asc')
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.features.levels.index', compact('levels'));
    }

    public function create(): View
    {
        return view('pages.admin.features.levels.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:levels,code'],
            'name' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'between:0,65535'],
            'is_active' => ['boolean'],
        ]);

        $validated['sort_order'] ??= ((int) Level::max('sort_order')) + 1;

        Level::create($validated);

        return redirect()->route('admin.levels.index')->with('status', 'level-created');
    }

    public function show(Level $level): View
    {
        return view('pages.admin.features.levels.show', compact('level'));
    }

    public function edit(Level $level): View
    {
        return view('pages.admin.features.levels.edit', compact('level'));
    }

    public function update(Request $request, Level $level): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:levels,code,'.$level->id],
            'name' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'between:0,65535'],
            'is_active' => ['boolean'],
        ]);

        $level->update($validated);

        return redirect()->route('admin.levels.index')->with('status', 'level-updated');
    }

    public function destroy(Level $level): RedirectResponse
    {
        $level->delete();

        return redirect()->route('admin.levels.index')->with('status', 'level-deleted');
    }
}
