<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">{{ $section->name }}</h2></x-slot>
    <div class="p-6 space-y-3">
        <p>Course: {{ $section->courseOffering->course->title }}</p>
        <p>Delivery mode: {{ $section->delivery_mode->value }}</p>
        <p>Room: {{ $section->room?->code }}{{ $section->room ? ' — '.$section->room->name : 'No room assigned' }}</p>
        <p>Capacity: {{ $section->capacity }}</p>
        <p>Status: {{ $section->is_active ? 'Active' : 'Inactive' }}</p>
        <a href="{{ route('admin.sections.edit', $section) }}">Edit section</a>
        <a href="{{ route('admin.sections.index') }}">Back to sections</a>
    </div>
</x-app-layout>
