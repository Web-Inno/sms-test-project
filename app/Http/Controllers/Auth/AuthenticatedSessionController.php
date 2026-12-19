<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\PostAuthenticationRedirector;
use App\Services\TwoFactorOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(
        LoginRequest $request,
        TwoFactorOtpService $otpService,
        PostAuthenticationRedirector $redirector,
    ): RedirectResponse {
        $request->authenticate();

        $user = Auth::user();
        if ($user && $user->two_factor_enabled) {
            Auth::guard('web')->logout();
            $request->session()->put('login.id', $user->id);
            $request->session()->put('login.remember', $request->boolean('remember'));
            $otpService->issue($user);

            return redirect()->route('two-factor.login');
        }

        $request->session()->regenerate();

        return $redirector->redirect($request, $user);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
