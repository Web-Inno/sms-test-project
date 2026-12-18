<x-admin-layout title="Batches">
    <x-admin.page-header title="Batches" subtitle="Manage academic cohorts and intake periods.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.batches.create')">+ New Batch</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$batches">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Code</th>
                <th class="px-6 py-3.5">Name</th>
                <th class="px-6 py-3.5">Duration</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($batches as $batch)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $batch->code }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $batch->name }}</td>
                    <td class="px-6 py-4 text-slate-600">
                        {{ $batch->start_date?->format('M d, Y') }}
                        @if ($batch->end_date)
                            &ndash; {{ $batch->end_date->format('M d, Y') }}
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$batch->is_active ? 'success' : 'neutral'">
                            {{ $batch->is_active ? 'Active' : 'Inactive' }}
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.batches.show', $batch) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.batches.edit', $batch) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.batches.destroy', $batch) }}" class="inline" onsubmit="return confirm('Delete this batch?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No batches found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
