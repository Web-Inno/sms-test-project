<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $achievements = $this->applySort(Achievement::query(), $request, 'title')
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.features.achievements.index', compact('achievements'));
    }

    public function create(): View
    {
        $activities = Activity::latest('start_at')->get();

        return view('pages.admin.features.achievements.create', compact('activities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'activity_id' => ['nullable', 'exists:activities,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'achieved_on' => ['nullable', 'date'],
            'visibility' => ['required', 'in:public,private'],
            'is_published' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.Str::lower(Str::random(6));
        $achievement = Achievement::create($validated);

        return redirect()->route('admin.achievements.show', $achievement)->with('status', 'achievement-created');
    }

    public function show(Achievement $achievement): View
    {
        return view('pages.admin.features.achievements.show', compact('achievement'));
    }

    public function edit(Achievement $achievement): View
    {
        $activities = Activity::latest('start_at')->get();

        return view('pages.admin.features.achievements.edit', compact('achievement', 'activities'));
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $validated = $request->validate([
            'activity_id' => ['nullable', 'exists:activities,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'achieved_on' => ['nullable', 'date'],
            'visibility' => ['required', 'in:public,private'],
            'is_published' => ['boolean'],
        ]);

        $achievement->update($validated);

        return redirect()->route('admin.achievements.show', $achievement)->with('status', 'achievement-updated');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $achievement->delete();

        return redirect()->route('admin.achievements.index')->with('status', 'achievement-deleted');
    }
}
