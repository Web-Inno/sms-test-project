<x-admin-layout title="Class Materials">
    <x-admin.page-header title="Class Materials" subtitle="Manage PDFs, documents, external links, and classroom posts.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.materials.create')">+ Add Material</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$materials">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Section</th>
                <th class="px-6 py-3.5">Type</th>
                <th class="px-6 py-3.5">Published</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($materials as $material)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $material->title }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $material->classSection?->courseOffering?->course?->title }} ({{ $material->classSection?->name }})</td>
                    <td class="px-6 py-4"><x-admin.badge tone="info">{{ strtoupper($material->material_type) }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-slate-600">{{ $material->published_at?->format('M d, Y') ?? 'Immediate' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.materials.show', $material) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.materials.edit', $material) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.materials.destroy', $material) }}" class="inline" onsubmit="return confirm('Delete this material?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No class materials found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
