<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostAuthenticationRedirector
{
    public function redirect(Request $request, User $user): RedirectResponse
    {
        $intended = $request->session()->pull('url.intended');

        if ($user->must_change_password) {
            return redirect()->route('profile.edit')
                ->with('status', 'must-change-password');
        }

        $safeIntendedPath = $this->safeIntendedPath($request, $user, $intended);

        if ($safeIntendedPath !== null) {
            return redirect()->to($safeIntendedPath);
        }

        return redirect()->route($user->role->dashboardRouteName());
    }

    private function safeIntendedPath(Request $request, User $user, mixed $intended): ?string
    {
        if (! is_string($intended) || $intended === '') {
            return null;
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $intended)) {
            return null;
        }

        $parts = parse_url($intended);

        if ($parts === false) {
            return null;
        }

        if (isset($parts['scheme']) || isset($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            if (! isset($parts['scheme'], $parts['host'])) {
                return null;
            }

            $scheme = strtolower($parts['scheme']);

            if (! in_array($scheme, ['http', 'https'], true)) {
                return null;
            }

            if (strtolower($parts['host']) !== strtolower($request->getHost())) {
                return null;
            }

            if ($scheme !== strtolower($request->getScheme())) {
                return null;
            }

            $port = isset($parts['port']) ? (int) $parts['port'] : ($scheme === 'https' ? 443 : 80);

            if ($port !== (int) $request->getPort()) {
                return null;
            }
        }

        $path = $parts['path'] ?? '';

        if ($path === '' || ! str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return null;
        }

        $decodedPath = rawurldecode($path);

        if (
            str_contains($decodedPath, '\\')
            || str_contains($decodedPath, '//')
            || preg_match('/[\x00-\x1F\x7F]/', $decodedPath)
        ) {
            return null;
        }

        $segments = explode('/', $decodedPath);

        if (in_array('..', $segments, true) || in_array('.', $segments, true)) {
            return null;
        }

        $normalizedPath = rtrim($decodedPath, '/') ?: '/';
        $portalPath = '/'.$user->role->portalPrefix();
        $isOwnPortal = $normalizedPath === $portalPath
            || str_starts_with($normalizedPath, $portalPath.'/');
        $isSharedDestination = in_array($normalizedPath, ['/dashboard', '/profile', '/notifications'], true);

        if (! $isOwnPortal && ! $isSharedDestination) {
            return null;
        }

        $query = $parts['query'] ?? null;

        if ($query !== null && preg_match('/[\x00-\x1F\x7F]/', $query)) {
            return null;
        }

        return $path.($query !== null && $query !== '' ? '?'.$query : '');
    }
}
