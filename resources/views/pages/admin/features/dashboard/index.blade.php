<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Admin Dashboard</h2></x-slot>
    <div class="p-6 space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                'Active students' => $stats['active_students'],
                'Active teachers' => $stats['active_teachers'],
                'Published offerings' => $stats['active_offerings'],
                "Today's sessions" => $stats['today_sessions'],
                'Pending enrollments' => $stats['pending_enrollments'],
                'Results awaiting approval' => $stats['results_awaiting_approval'],
                'Sync errors' => $stats['sync_errors'],
            ] as $label => $value)
                <article class="rounded-lg bg-white p-4 shadow">
                    <h3 class="text-sm text-gray-600">{{ $label }}</h3>
                    <p class="mt-2 text-2xl font-semibold">{{ $value }}</p>
                </article>
            @endforeach
        </div>
        <nav class="flex flex-wrap gap-4" aria-label="Admin management">
            <a href="{{ route('admin.rooms.index') }}">Manage rooms</a>
            <a href="{{ route('admin.site-settings.edit') }}">Site settings</a>
            <a href="{{ route('admin.sections.index') }}">Class sections</a>
            <a href="{{ route('admin.timetables.index') }}">Timetable</a>
        </nav>
    </div>
</x-app-layout>
