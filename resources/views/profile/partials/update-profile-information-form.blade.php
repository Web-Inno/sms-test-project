<section>
    <header class="border-b border-slate-200/60 pb-4">
        <h2 class="text-base font-bold text-slate-900">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <!-- Profile Image Upload -->
        <div x-data="{ preview: @js($user->avatarUrl()) }" class="flex flex-col sm:flex-row sm:items-center gap-4 rounded-2xl border border-slate-200/70 bg-slate-50/50 p-3.5">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-500 text-lg font-extrabold text-white shadow-sm">
                <template x-if="preview">
                    <img :src="preview" alt="{{ $user->name }}" class="h-full w-full object-cover">
                </template>
                <template x-if="!preview">
                    <span>{{ \Illuminate\Support\Str::of($user->name ?? 'U')->explode(' ')->filter()->take(2)->map(fn (string $part): string => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))->implode('') }}</span>
                </template>
            </div>

            <div class="min-w-0 flex-1 space-y-1.5">
                <label for="avatar" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">
                    {{ __('Profile Photo') }}
                </label>
                <input id="avatar"
                       name="avatar"
                       type="file"
                       accept="image/jpeg,image/png,image/webp"
                       @change="const file = $event.target.files[0]; if (file) { preview = URL.createObjectURL(file); }"
                       class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-500/15 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-sky-700 hover:file:bg-sky-500/25 cursor-pointer" />
                <p class="text-[11px] text-slate-500">{{ __('JPG, PNG, or WebP up to 2 MB.') }}</p>
                <x-input-error class="mt-1" :messages="$errors->get('avatar')" />

                @if ($user->avatar_path)
                    <label class="inline-flex items-center gap-2 pt-0.5 text-xs font-medium text-rose-600 cursor-pointer">
                        <input type="checkbox" name="remove_avatar" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        <span>{{ __('Remove current photo') }}</span>
                    </label>
                @endif
            </div>
        </div>

        <div>
            <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">
                {{ __('Name') }}
            </label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                   class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-slate-50/75 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-300/40" />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">
                {{ __('Email') }}
            </label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                   class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-slate-50/75 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-300/40" />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 rounded-xl bg-amber-50/80 px-3 py-2 text-xs text-amber-800">
                    <p>
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="font-semibold underline hover:text-amber-900 focus:outline-none">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1 font-semibold text-emerald-700">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-sky-400/50">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)"
                   class="text-xs font-semibold text-emerald-600">
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
