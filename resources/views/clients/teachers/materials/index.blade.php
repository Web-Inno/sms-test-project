{{-- Teacher class materials list: GET /teacher/materials (teacher.materials.index). Lists materials for the teacher's assigned sections with a link to add a new material and delete actions. --}}
<x-portal-layout role="teacher" title="Class Materials">
    <x-admin.page-header
        title="Class Materials"
        subtitle="Materials for your assigned sections."
    >
        <x-slot name="actions">
            <x-admin.button :href="route('teacher.materials.create')">+ Add Material</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$materials">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Course &amp; Section</th>
                <th class="px-6 py-3.5">Type</th>
                <th class="px-6 py-3.5">Published</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($materials as $material)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $material->title }}</p>
                        @if ($material->description)
                            <p class="text-xs text-slate-500 line-clamp-1">{{ $material->description }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $material->classSection?->courseOffering?->course?->title ?? 'Course' }}
                        <span class="block text-xs text-slate-400">{{ $material->classSection?->name }}</span>
                    </td>
                    <td class="px-6 py-4"><x-admin.badge tone="info">{{ strtoupper($material->material_type ?? 'file') }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-slate-600">{{ $material->published_at?->format('d M Y H:i') ?? 'Immediate' }}</td>
                    <td class="px-6 py-4 text-right">
                        <form method="POST" action="{{ route('teacher.materials.destroy', $material) }}" class="inline" onsubmit="return confirm('Delete this material?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No materials added yet.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>

    @if (method_exists($materials, 'links'))
        <div class="mt-6">{{ $materials->links() }}</div>
    @endif
</x-portal-layout>
