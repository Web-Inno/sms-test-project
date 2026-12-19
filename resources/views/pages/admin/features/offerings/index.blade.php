<x-admin-layout title="Course Offerings">
    <x-admin.page-header title="Course Offerings" subtitle="Connect courses to academic batches and enrollment windows.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.offerings.create')">+ New Offering</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$offerings">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Offering Title</th>
                <th class="px-6 py-3.5">Course</th>
                <th class="px-6 py-3.5">Batch</th>
                <th class="px-6 py-3.5">Schedule</th>
                <th class="px-6 py-3.5">Approval</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($offerings as $offering)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $offering->title }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $offering->course?->title }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $offering->batch?->name }}</td>
                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                        @if ($offering->starts_at || $offering->ends_at)
                            {{ $offering->starts_at?->format('M d, Y') ?? 'TBD' }} &ndash; {{ $offering->ends_at?->format('M d, Y') ?? 'TBD' }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ ucfirst($offering->approval_mode) }}</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$offering->is_published ? 'success' : 'neutral'">
                            {{ $offering->is_published ? 'Published' : 'Draft' }}
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.offerings.show', $offering) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.offerings.edit', $offering) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.offerings.destroy', $offering) }}" class="inline" onsubmit="return confirm('Delete this offering?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-slate-500">No offerings found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
