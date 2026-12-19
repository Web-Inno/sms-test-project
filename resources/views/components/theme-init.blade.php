@props([
    'portal',
    'preference' => 'system',
    'updateUrl' => null,
])

@php
    $allowedPortals = ['admin', 'student', 'teacher'];
    $allowedPreferences = ['light', 'dark', 'system'];
    $portal = in_array($portal, $allowedPortals, true) ? $portal : null;
    $initialPreference = in_array($preference, $allowedPreferences, true) ? $preference : 'system';
@endphp

@if ($portal)
    <script>
        (function () {
            // Theme initialization is isolated to role portals; public and guest pages stay light.
            var portal = @json($portal);
            var preference = @json($initialPreference);
            var root = document.documentElement;
            var systemDark = typeof window.matchMedia === 'function'
                && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var resolved = preference === 'system' ? (systemDark ? 'dark' : 'light') : preference;

            root.classList.toggle('dark', resolved === 'dark');
            root.style.colorScheme = resolved;
            root.dataset.themePortal = portal;
            root.dataset.themePreference = preference;

            @if ($updateUrl)
                root.dataset.themeUpdateUrl = @json($updateUrl);
            @endif
        })();
    </script>
@endif
