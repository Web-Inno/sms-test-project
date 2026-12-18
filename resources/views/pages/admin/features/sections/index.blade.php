<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Class Sections</h2></x-slot>
    <div class="p-6">
        <a href="{{ route('admin.sections.create') }}">Create section</a>
        <table class="mt-4 w-full text-left">
            <thead><tr><th>Name</th><th>Course</th><th>Room</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($sections as $section)
                    <tr>
                        <td><a href="{{ route('admin.sections.show', $section) }}">{{ $section->name }}</a></td>
                        <td>{{ $section->courseOffering->course->title }}</td>
                        <td>{{ $section->room?->code }}{{ $section->room ? ' — '.$section->room->name : 'No room' }}</td>
                        <td>{{ $section->is_active ? 'Active' : 'Inactive' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No class sections found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $sections->links() }}
    </div>
</x-app-layout>
