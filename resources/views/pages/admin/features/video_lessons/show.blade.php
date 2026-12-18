<x-admin-layout title="Video Lesson Details">
    <x-admin.page-header :title="$videoLesson->title" :subtitle="'Drive File ID: ' . $videoLesson->drive_file_id" :backRoute="route('admin.video-lessons.index')" backLabel="All Video Lessons">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.video-lessons.edit', $videoLesson)">Edit Lesson</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card>
        <h2 class="text-base font-bold text-slate-900 mb-4">Student Progress ({{ $videoLesson->progress->count() }})</h2>
        <div class="divide-y divide-slate-200/50">
            @forelse ($videoLesson->progress as $item)
                <div class="py-3 flex items-center justify-between text-sm">
                    <span class="font-semibold text-slate-900">{{ $item->student?->user?->name }}</span>
                    <x-admin.badge :tone="$item->status?->value === 'completed' ? 'success' : 'warning'">
                        {{ ucfirst($item->status?->value ?? 'not_started') }}
                    </x-admin.badge>
                </div>
            @empty
                <p class="py-6 text-sm text-slate-500 text-center">No student progress tracked yet.</p>
            @endforelse
        </div>
    </x-admin.card>
</x-admin-layout>
