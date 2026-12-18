<x-admin-layout title="Activity Details">
    <x-admin.page-header :title="$activity->title" :subtitle="$activity->start_at?->format('l, M d, Y H:i') . ' · ' . ($activity->venue ?? 'Campus')" :backRoute="route('admin.activities.index')" backLabel="All Activities">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.activities.edit', $activity)">Edit Activity</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="space-y-4 text-sm">
            <div class="flex flex-wrap gap-2">
                <x-admin.badge tone="info">{{ strtoupper($activity->stage?->value ?? 'pre') }}</x-admin.badge>
                <x-admin.badge :tone="$activity->is_published ? 'success' : 'neutral'">{{ $activity->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
            </div>
            <p class="text-slate-700 leading-relaxed">{{ $activity->description }}</p>
            @if ($activity->outcome_summary)
                <div class="pt-3 border-t border-white/70">
                    <span class="text-xs font-semibold uppercase text-slate-400">Outcome Summary</span>
                    <p class="mt-1 text-slate-700">{{ $activity->outcome_summary }}</p>
                </div>
            @endif
        </x-admin.card>

        <x-admin.card class="lg:col-span-2">
            <h2 class="text-base font-bold text-slate-900 mb-4">Registered Participants &amp; Attendance ({{ $activity->registrations->count() }})</h2>
            @if ($activity->registrations->isNotEmpty())
                <form method="POST" action="{{ route('admin.activities.attendance', $activity) }}" class="space-y-4">
                    @csrf
                    <div class="divide-y divide-slate-200/50">
                        @foreach ($activity->registrations as $idx => $reg)
                            <div class="py-3 flex items-center justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $reg->student?->user?->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $reg->student?->student_code }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="hidden" name="attendance[{{ $idx }}][student_id]" value="{{ $reg->student_id }}">
                                    <input type="hidden" name="attendance[{{ $idx }}][attended]" value="0">
                                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                                        <input type="checkbox" name="attendance[{{ $idx }}][attended]" value="1" @checked($reg->attended) class="rounded border-slate-300">
                                        Attended
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex justify-end pt-2">
                        <x-admin.button type="submit">Save Attendance</x-admin.button>
                    </div>
                </form>
            @else
                <p class="py-6 text-sm text-slate-500 text-center">No registrations recorded yet.</p>
            @endif
        </x-admin.card>
    </div>
</x-admin-layout>
