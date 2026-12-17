<x-admin-layout title="Video Lessons">
    <x-admin.page-header title="Video Lessons" subtitle="Gated Google Drive video lessons with completion tracking.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.video-lessons.create')">+ Add Video Lesson</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$lessons">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Order</th>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Section</th>
                <th class="px-6 py-3.5">Availability</th>
                <th class="px-6 py-3.5">Required</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($lessons as $lesson)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 text-slate-600">#{{ $lesson->sort_order ?? 0 }}</td>
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $lesson->title }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $lesson->classSection?->courseOffering?->course?->title }} ({{ $lesson->classSection?->name }})</td>
                    <td class="px-6 py-4 text-xs text-slate-600">
                        {{ $lesson->available_from?->format('M d') }} &ndash; {{ $lesson->available_until?->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$lesson->is_required ? 'info' : 'neutral'">
                            {{ $lesson->is_required ? 'Required' : 'Optional' }}
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.video-lessons.show', $lesson) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.video-lessons.edit', $lesson) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.video-lessons.destroy', $lesson) }}" class="inline" onsubmit="return confirm('Delete this video lesson?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No video lessons found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
