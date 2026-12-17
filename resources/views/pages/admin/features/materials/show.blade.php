<x-admin-layout title="Material Details">
    <x-admin.page-header :title="$material->title" :subtitle="$material->classSection?->courseOffering?->course?->title . ' (' . $material->classSection?->name . ')'" :backRoute="route('admin.materials.index')" backLabel="All Materials">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.materials.edit', $material)">Edit</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl space-y-4 text-sm">
        <div>
            <span class="text-xs font-semibold uppercase text-slate-400">Type</span>
            <p class="mt-1"><x-admin.badge tone="info">{{ strtoupper($material->material_type) }}</x-admin.badge></p>
        </div>
        @if ($material->description)
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Description</span>
                <p class="mt-1 text-slate-700">{{ $material->description }}</p>
            </div>
        @endif
        @if ($material->external_url)
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">External URL</span>
                <p class="mt-1"><a href="{{ $material->external_url }}" target="_blank" class="text-indigo-600 underline">{{ $material->external_url }}</a></p>
            </div>
        @endif
        @if ($material->file_path)
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">File Path</span>
                <p class="mt-1 text-slate-700">{{ $material->file_path }}</p>
            </div>
        @endif
    </x-admin.card>
</x-admin-layout>
