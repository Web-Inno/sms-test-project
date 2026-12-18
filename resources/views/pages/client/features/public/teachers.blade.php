<x-public-layout title="Faculty Directory" description="Meet our active faculty members, qualifications, and areas of specialization.">
    <x-public-page-header
        eyebrow="Faculty Directory"
        title="Our Teachers"
        subtitle="Dedicated educators and industry practitioners mentoring students across academic levels."
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($teachers->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <h2 class="text-lg font-semibold text-slate-900">No public teacher profiles available</h2>
                <p class="mt-1 text-sm text-slate-500">Faculty profiles will appear here once published.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($teachers as $teacher)
                    <article class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-4">
                                @if ($teacher->photo_path)
                                    <img src="{{ asset('storage/' . $teacher->photo_path) }}"
                                         alt="{{ $teacher->user?->name }}"
                                         class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shrink-0">
                                @else
                                    @php
                                        $initials = collect(explode(' ', $teacher->user?->name ?? 'T'))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                            ->implode('');
                                    @endphp
                                    <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-700 border border-indigo-100 flex items-center justify-center text-lg font-bold shrink-0">
                                        {{ $initials }}
                                    </div>
                                @endif

                                <div>
                                    <h2 class="text-lg font-bold text-slate-900">{{ $teacher->user?->name }}</h2>
                                    <p class="text-sm font-medium text-indigo-600">
                                        {{ $teacher->specialization ?: 'Faculty Instructor' }}
                                    </p>
                                    @if ($teacher->qualifications)
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $teacher->qualifications }}</p>
                                    @endif
                                </div>
                            </div>

                            @if ($teacher->bio)
                                <p class="mt-4 text-sm text-slate-600 leading-relaxed">
                                    {{ $teacher->bio }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span class="font-mono">{{ $teacher->teacher_code }}</span>
                            @if ($teacher->hire_date)
                                <span>Joined {{ $teacher->hire_date->format('Y') }}</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $teachers->links() }}
            </div>
        @endif
    </section>
</x-public-layout>
