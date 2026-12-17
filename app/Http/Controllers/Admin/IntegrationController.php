<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExternalIntegration;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IntegrationController extends Controller
{
    public function index(): View
    {
        $integrations = ExternalIntegration::all()->keyBy('provider');

        return view('pages.admin.features.integrations.index', compact('integrations'));
    }

    public function update(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, ['google_classroom', 'google_drive'], true), 404);

        $validated = $request->validate([
            'is_active' => ['boolean'],
            'config_json' => ['required', 'array'],
        ]);

        $integration = ExternalIntegration::updateOrCreate(
            ['provider' => $provider],
            [
                'is_active' => $validated['is_active'] ?? false,
                'config_json' => $validated['config_json'],
            ]
        );

        AuditLogger::log('integration_updated', $integration, null, ['provider' => $provider, 'is_active' => $integration->is_active]);

        return redirect()->route('admin.integrations.index')->with('status', 'integration-updated');
    }
}
