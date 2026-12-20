@php
    $isAdmin = $user->role === \App\Enums\UserRole::Admin;
    $portalRole = $user->role === \App\Enums\UserRole::Teacher ? 'teacher' : 'student';
    $layoutComponent = $isAdmin ? 'admin-layout' : 'portal-layout';
    $initials = \Illuminate\Support\Str::of($user->name ?? 'U')
        ->explode(' ')
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
        ->implode('');
@endphp

<x-dynamic-component :component="$layoutComponent" :role="$isAdmin ? null : $portalRole" title="Profile">
    <div class="space-y-6">
        <!-- Profile Overview Hero Card -->
        <section class="glass-panel rounded-3xl p-6 sm:p-7">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-500 text-xl font-extrabold text-white shadow-md">
                    @if ($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                    @else
                        {{ $initials }}
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="truncate text-2xl font-extrabold tracking-tight text-slate-900">
                            {{ $user->name }}
                        </h1>
                        <span class="inline-flex items-center rounded-full bg-sky-500/15 px-3 py-0.5 text-xs font-bold capitalize text-sky-700 dark:text-cyan-300">
                            {{ $user->role?->value ?? 'user' }}
                        </span>
                    </div>
                    <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-medium text-slate-500">
                        @if ($user->school_id)
                            <span>ID: <strong class="text-slate-700">{{ $user->school_id }}</strong></span>
                        @endif
                        @if ($user->email)
                            <span>{{ $user->email }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- Forms Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <div class="glass-panel rounded-3xl p-6 sm:p-7">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="glass-panel rounded-3xl p-6 sm:p-7">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Account Removal / Deactivation -->
        <div class="glass-panel rounded-3xl border-rose-200/70 p-6 sm:p-7">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-dynamic-component>
