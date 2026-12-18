<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.features.site_settings.edit', ['settings' => SiteSetting::first()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = SiteSetting::first() ?? new SiteSetting();
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_address' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $oldPath = $settings->logo_path;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('site-logos', 'public');
            if ($logoPath === false) {
                throw new RuntimeException('The site logo could not be stored.');
            }
            $validated['logo_path'] = $logoPath;
        } elseif ($request->boolean('remove_logo')) {
            $validated['logo_path'] = null;
        }
        unset($validated['logo'], $validated['remove_logo']);
        $settings->fill($validated)->save();

        $storage = Storage::disk('public');
        if ($oldPath && $oldPath !== $settings->logo_path && $storage->exists($oldPath) && ! $storage->delete($oldPath)) {
            throw new RuntimeException('The previous site logo could not be removed from storage.');
        }

        return back()->with('status', 'site-settings-updated');
    }
}
