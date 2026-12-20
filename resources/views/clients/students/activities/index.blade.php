{{-- Student activities: GET /student/activities (student.activities.index). Lists published Pre-stage activities visible to students with registration state derived from Activity::registrationEligibility and registration forms for eligible activities. --}}
<x-portal-layout role="student" title="Activities">
    <x-admin.page-header
        title="Activities"
        subtitle="Upcoming and open activities available to students."
    ></x-admin.page-header>

    @if ($activities->isEmpty())
        <x-admin.card class="text-center py-12">
            <h2 class="text-lg font-bold text-slate-900">No activities available</h2>
            <p class="mt-1 text-sm text-slate-500">Check back soon for upcoming activities and events.</p>
        </x-admin.card>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($activities as $activity)
                @php
                    $state = $registrationStates->get($activity->id, [
                        'allowed' => false,
                        'reason' => 'Registration is not available for this activity.',
                        'registered' => false,
                    ]);
                    $deadline = $activity->registration_deadline ?? $activity->start_at;
                @endphp
                <x-admin.card class="flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($activity->category)
                                <span class="text-xs font-semibold text-indigo-700">{{ $activity->category }}</span>
                            @endif
                            @if ($state['registered'])
                                <x-admin.badge tone="success">Registered</x-admin.badge>
                            @elseif ($state['allowed'])
                                <x-admin.badge tone="info">Registration Open</x-admin.badge>
                            @else
                                <x-admin.badge tone="neutral">Registration Closed</x-admin.badge>
                            @endif
                        </div>
                        <h2 class="mt-1.5 text-lg font-bold text-slate-900">{{ $activity->title }}</h2>
                        @if ($activity->description)
                            <p class="mt-1.5 text-sm text-slate-600 line-clamp-3">{{ $activity->description }}</p>
                        @endif
                        <dl class="mt-3 space-y-1 text-xs text-slate-500">
                            <div class="flex justify-between gap-2">
                                <dt>Starts</dt>
                                <dd class="font-medium text-slate-700">{{ $activity->start_at?->format('D, d M Y · H:i') ?? '—' }}</dd>
                            </div>
                            @if ($activity->end_at)
                                <div class="flex justify-between gap-2">
                                    <dt>Ends</dt>
                                    <dd class="font-medium text-slate-700">{{ $activity->end_at?->format('D, d M Y · H:i') }}</dd>
                                </div>
                            @endif
                            @if ($activity->venue)
                                <div class="flex justify-between gap-2">
                                    <dt>Venue</dt>
                                    <dd class="font-medium text-slate-700">{{ $activity->venue }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between gap-2">
                                <dt>Registration Deadline</dt>
                                <dd class="font-medium text-slate-700">{{ $deadline?->format('D, d M Y · H:i') ?? 'Open' }}</dd>
                            </div>
                            @if ($activity->max_participants !== null)
                                <div class="flex justify-between gap-2">
                                    <dt>Capacity</dt>
                                    <dd class="font-medium text-slate-700">{{ $activity->max_participants }} participants</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <div>
                        @if ($state['registered'])
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-xs font-semibold text-emerald-700">You are registered for this activity.</p>
                                @if (! $activity->start_at || $activity->start_at->isFuture())
                                    <form method="POST" action="{{ route('student.activities.unregister', $activity) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs font-semibold text-rose-600 hover:text-rose-700 transition">
                                            Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @elseif ($state['allowed'])
                            <form method="POST" action="{{ route('student.activities.register', $activity) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10 transition">
                                    Register
                                </button>
                            </form>
                        @else
                            <p class="text-xs text-slate-500">{{ $state['reason'] ?? 'Registration is not available for this activity.' }}</p>
                        @endif
                    </div>
                </x-admin.card>
            @endforeach
        </div>

        @if (method_exists($activities, 'links'))
            <div class="mt-6">{{ $activities->links() }}</div>
        @endif
    @endif
</x-portal-layout>
