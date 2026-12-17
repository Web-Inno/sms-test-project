<x-public-layout title="Achievements" description="Celebrating student milestones, competition awards, and academic honors.">
    <x-public-page-header
        eyebrow="Hall of Excellence"
        title="Achievements"
        subtitle="Celebrating student awards, national competitions, and notable academic milestones."
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($achievements->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <h2 class="text-lg font-semibold text-slate-900">No achievements published yet</h2>
                <p class="mt-1 text-sm text-slate-500">Awards and recognitions will appear here once published.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($achievements as $achievement)
                    <article class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    {{ $achievement->category ?: 'Recognition' }}
                                </span>
                                <span class="text-xs text-slate-500">
                                    {{ $achievement->achieved_on?->format('M d, Y') }}
                                </span>
                            </div>

                            <h2 class="text-lg font-bold text-slate-900 leading-snug">
                                {{ $achievement->title }}
                            </h2>

                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">
                                {{ $achievement->description }}
                            </p>
                        </div>

                        @if ($achievement->activity)
                            <div class="mt-5 pt-4 border-t border-slate-100 text-xs text-slate-500">
                                Related Activity: <span class="font-medium text-slate-700">{{ $achievement->activity->title }}</span>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $achievements->links() }}
            </div>
        @endif
    </section>
</x-public-layout>
