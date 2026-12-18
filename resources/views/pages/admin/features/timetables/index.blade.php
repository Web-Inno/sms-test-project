<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Timetable</h2></x-slot>
    <div class="p-6">
        <a href="{{ route('admin.timetables.create') }}">Create timetable entry</a>
        <table class="mt-4 w-full text-left">
            <thead><tr><th>Section</th><th>Teacher</th><th>Day</th><th>Time</th><th>Room</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($entries as $entry)
                    <tr>
                        <td><a href="{{ route('admin.timetables.show', $entry) }}">{{ $entry->classSection->name }}</a></td>
                        <td>{{ $entry->teacher->user->name }}</td>
                        <td>{{ ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$entry->day_of_week] }}</td>
                        <td>{{ substr($entry->start_time, 0, 5) }}–{{ substr($entry->end_time, 0, 5) }}</td>
                        <td>{{ $entry->room?->code }}{{ $entry->room ? ' — '.$entry->room->name : 'No room' }}</td>
                        <td>{{ $entry->is_published ? 'Published' : 'Draft' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No timetable entries found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $entries->links() }}
    </div>
</x-app-layout>
