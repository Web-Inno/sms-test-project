<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Timetable entry</h2></x-slot>
    <div class="p-6 space-y-3">
        <p>Section: {{ $timetable->classSection->name }}</p>
        <p>Teacher: {{ $timetable->teacher->user->name }}</p>
        <p>Room: {{ $timetable->room?->code }}{{ $timetable->room ? ' — '.$timetable->room->name : 'No room assigned' }}</p>
        <p>Day: {{ ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$timetable->day_of_week] }}</p>
        <p>Time: {{ substr($timetable->start_time, 0, 5) }}–{{ substr($timetable->end_time, 0, 5) }}</p>
        <p>Effective: {{ $timetable->effective_from->format('M d, Y') }} – {{ $timetable->effective_until->format('M d, Y') }}</p>
        <p>Status: {{ $timetable->is_published ? 'Published' : 'Draft' }}</p>
        <a href="{{ route('admin.timetables.edit', $timetable) }}">Edit timetable entry</a>
        <a href="{{ route('admin.timetables.index') }}">Back to timetable</a>
        <h3 class="font-semibold">Generated sessions</h3>
        <ul>
            @forelse ($timetable->classSessions as $session)
                <li>{{ $session->session_date->format('M d, Y') }} — {{ $session->room_name ?: 'No room' }}</li>
            @empty
                <li>No sessions generated.</li>
            @endforelse
        </ul>
    </div>
</x-app-layout>
