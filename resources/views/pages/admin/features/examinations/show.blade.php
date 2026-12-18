<x-admin-layout title="Examination Details">
    <x-admin.page-header :title="$examination->title" :subtitle="ucfirst($examination->exam_type) . ' · ' . $examination->exam_date?->format('M d, Y')" :backRoute="route('admin.examinations.index')" backLabel="All Examinations">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.examinations.edit', $examination)">Edit</x-admin.button>
            @if ($examination->status?->value !== 'published')
                <form method="POST" action="{{ route('admin.examinations.update', $examination) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="action" value="publish">
                    <x-admin.button type="submit">Publish Results</x-admin.button>
                </form>
            @endif
        </x-slot>
    </x-admin.page-header>

    <x-admin.card>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">Student Results ({{ $examination->results->count() }})</h2>
            <x-admin.badge tone="info">{{ ucfirst($examination->status?->value ?? 'draft') }}</x-admin.badge>
        </div>
        <div class="divide-y divide-slate-200/50">
            @forelse ($examination->results as $result)
                <div class="py-3 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $result->student?->user?->name }}</p>
                        <p class="text-xs text-slate-500">{{ $result->student?->student_code }}</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-slate-900">{{ $result->obtained_marks }} / {{ $examination->max_marks }}</span>
                        <span class="ml-2 text-xs font-semibold text-indigo-600">{{ $result->grade }}</span>
                    </div>
                </div>
            @empty
                <p class="py-6 text-sm text-slate-500 text-center">No results entered yet.</p>
            @endforelse
        </div>
    </x-admin.card>
</x-admin-layout>
