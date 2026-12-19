<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\PostAuthenticationRedirector;
use App\Services\TwoFactorOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function __construct(private readonly TwoFactorOtpService $otpService) {}

    public function create(Request $request): View|RedirectResponse
    {
        $userId = $request->session()->get('login.id');
        $user = $userId ? User::find($userId) : null;

        if (! $user || ! $user->isActive()) {
            $request->session()->forget(['login.id', 'login.remember']);

            return redirect()->route('login');
        }

        return view('pages.client.features.auth.two_factor_challenge');
    }

    public function store(Request $request, PostAuthenticationRedirector $redirector): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $userId = $request->session()->get('login.id');
        $user = $userId ? User::find($userId) : null;

        if (! $user) {
            return redirect()->route('login')->withErrors(['school_id' => 'Session expired. Please log in again.']);
        }

        if (! $user->isActive()) {
            $request->session()->forget(['login.id', 'login.remember']);

            return redirect()->route('login')->withErrors(['school_id' => 'Your account is inactive. Please contact administration.']);
        }

        if (! $this->otpService->verify($user, $validated['code'])) {
            return back()->withErrors(['code' => 'The verification code is invalid or expired.']);
        }

        $remember = (bool) $request->session()->pull('login.remember', false);
        $request->session()->forget('login.id');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        AuditLogger::log('two_factor_verified', $user);

        return $redirector->redirect($request, $user);
    }

    public function resend(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('login.id');
        $user = $userId ? User::find($userId) : null;

        if (! $user || ! $user->isActive()) {
            $request->session()->forget(['login.id', 'login.remember']);

            return redirect()->route('login');
        }

        $this->otpService->issue($user);

        return back()->with('status', 'otp-resent');
    }

    public function toggle(Request $request): RedirectResponse
    {
        $user = $request->user();
        $enabled = ! $user->two_factor_enabled;
        $user->update(['two_factor_enabled' => $enabled]);

        AuditLogger::log('two_factor_toggled', $user, null, ['two_factor_enabled' => $enabled]);

        return back()->with('status', $enabled ? 'two-factor-enabled' : 'two-factor-disabled');
    }
}
