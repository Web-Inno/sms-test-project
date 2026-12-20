@props(['alt' => 'School logo'])

@if ($siteSettings?->logo_path)
    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteSettings->logo_path) }}" alt="{{ $alt }}" {{ $attributes }}>
@else
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
        <path d="m3 9 9-5 9 5-9 5-9-5Z" fill="currentColor" />
        <path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
    </svg>
@endif
