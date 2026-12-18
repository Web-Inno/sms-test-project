@php
    $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
@endphp
<x-admin-layout title="Timetable Details">
    <x-admin.page-header :title="($days[$timetable->day_of_week] ?? 'Day') . ' Schedule'" :subtitle="$timetable->classSection?->courseOffering?->course?->title . ' (' . $timetable->classSection?->name . ')'" :backRoute="route('admin.timetables.index')" backLabel="All Timetables">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.timetables.edit', $timetable)">Edit Schedule</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="space-y-3 text-sm">
            <h2 class="text-base font-bold text-slate-900">Schedule Details</h2>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Instructor</span>
                <p class="font-semibold text-slate-900">{{ $timetable->teacher?->user?->name }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Time Window</span>
                <p class="text-slate-700">{{ substr((string) $timetable->start_time, 0, 5) }} &ndash; {{ substr((string) $timetable->end_time, 0, 5) }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Location</span>
                <p class="text-slate-700">{{ $timetable->room?->name ?? $timetable->meeting_url ?? '—' }}</p>
            </div>
        </x-admin.card>

        <x-admin.card class="lg:col-span-2">
            <h2 class="text-base font-bold text-slate-900 mb-4">Generated Sessions ({{ $timetable->classSessions->count() }})</h2>
            <div class="divide-y divide-slate-200/50">
                @forelse ($timetable->classSessions as $session)
                    <div class="py-2.5 flex items-center justify-between text-sm">
                        <span>{{ $session->session_date?->format('D, M d, Y') }}</span>
                        <div class="flex items-center gap-3">
                            <x-admin.badge tone="info">{{ ucfirst($session->status?->value ?? 'scheduled') }}</x-admin.badge>
                            <a href="{{ route('admin.sessions.show', $session) }}" class="text-xs font-semibold text-indigo-600">Open</a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No sessions generated yet.</p>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
