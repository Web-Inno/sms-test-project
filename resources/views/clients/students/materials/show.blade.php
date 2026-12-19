{{-- Student material detail: GET /student/materials/{material} (student.materials.show). Shows a published class material with description and external/file links. --}}
<x-portal-layout role="student" title="{{ $material->title }}">
    <x-admin.page-header
        :title="$material->title"
        :subtitle="$material->classSection?->courseOffering?->course?->title . ' · ' . $material->classSection?->name"
        :backRoute="route('student.materials.index')"
        backLabel="All Materials"
    ></x-admin.page-header>

    <x-admin.card class="max-w-3xl space-y-4 text-sm">
        <div class="flex flex-wrap items-center gap-2">
            <x-admin.badge tone="info">{{ strtoupper($material->material_type ?? 'file') }}</x-admin.badge>
            <span class="text-xs text-slate-500">
                Published {{ $material->published_at?->format('d M Y H:i') ?? 'immediately' }}
            </span>
        </div>

        @if ($material->description)
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Description</h2>
                <p class="mt-1 text-slate-700 whitespace-pre-line">{{ $material->description }}</p>
            </div>
        @endif

        @if ($material->external_url)
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400">External Link</h2>
                <a href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer"
                   class="mt-1 inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-800 font-semibold break-all">
                    Open resource &rarr;
                </a>
            </div>
        @endif

        @if ($material->file_path)
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Attachment</h2>
                <a href="{{ Storage::url($material->file_path) }}" target="_blank" rel="noopener noreferrer"
                   class="mt-1 inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-800 font-semibold break-all">
                    Download {{ basename($material->file_path) }} &darr;
                </a>
            </div>
        @endif

        @if (! $material->description && ! $material->external_url && ! $material->file_path)
            <p class="text-slate-500">No additional content is available for this material.</p>
        @endif
    </x-admin.card>
</x-portal-layout>
