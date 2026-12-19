<x-admin-layout title="Courses">
    <x-admin.page-header title="Courses" subtitle="Curriculum catalog, syllabi, and learning outcomes.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.courses.create')">+ New Course</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$courses">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Code</th>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Level</th>
                <th class="px-6 py-3.5">Duration</th>
                <th class="px-6 py-3.5">Published</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($courses as $course)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $course->code }}</td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $course->title }}</p>
                        <p class="text-xs text-slate-500 truncate max-w-xs">{{ $course->short_description }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $course->level?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $course->durationLabel() ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <x-admin.badge :tone="$course->is_published ? 'success' : 'neutral'">
                                {{ $course->is_published ? 'Published' : 'Draft' }}
                            </x-admin.badge>
                            @if ($course->is_featured)
                                <x-admin.badge tone="info">
                                    Featured{{ $course->showcase_order ? ' #'.$course->showcase_order : '' }}
                                </x-admin.badge>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.courses.show', $course) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.courses.edit', $course) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="inline" onsubmit="return confirm('Delete this course?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
