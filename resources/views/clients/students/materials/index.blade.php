{{-- Student class materials list: GET /student/materials (student.materials.index). Lists published materials for the student's confirmed sections with links to view details. --}}
<x-portal-layout role="student" title="Class Materials">
    <x-admin.page-header
        title="Class Materials"
        subtitle="Published learning materials for your confirmed sections."
    ></x-admin.page-header>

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
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $material->title }}</td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $material->classSection?->courseOffering?->course?->title ?? 'Course' }}
                        <span class="block text-xs text-slate-400">{{ $material->classSection?->name }}</span>
                    </td>
                    <td class="px-6 py-4"><x-admin.badge tone="info">{{ strtoupper($material->material_type ?? 'file') }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-slate-600">{{ $material->published_at?->format('d M Y') ?? 'Immediate' }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('student.materials.show', $material) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No class materials available yet.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>

    @if (method_exists($materials, 'links'))
        <div class="mt-6">{{ $materials->links() }}</div>
    @endif
</x-portal-layout>
