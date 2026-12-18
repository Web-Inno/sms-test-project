@props(['padding' => 'p-6'])

<div {{ $attributes->merge(['class' => "glass-panel rounded-3xl {$padding}"]) }}>
    {{ $slot }}
</div>
