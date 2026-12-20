<section class="space-y-4">
    <header class="border-b border-slate-200/60 pb-4">
        <h2 class="text-base font-bold text-rose-600">
            {{ __('Delete Account') }}
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            {{ __('Once your account is deleted or deactivated, access to your portal will be revoked. Academic profiles are safely deactivated to preserve institutional records.') }}
        </p>
    </header>

    <div class="pt-1">
        <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="inline-flex items-center justify-center rounded-xl bg-rose-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-400/50">
            {{ __('Delete Account') }}
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="glass-panel rounded-2xl p-6">
            @csrf
            @method('delete')

            <h2 class="text-base font-bold text-slate-900">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                {{ __('Please enter your password to confirm you would like to remove or deactivate your account.') }}
            </p>

            <div class="mt-5">
                <label for="password" class="sr-only">{{ __('Password') }}</label>
                <input id="password"
                       name="password"
                       type="password"
                       placeholder="{{ __('Password') }}"
                       class="block w-full sm:w-3/4 rounded-xl border border-slate-200/80 bg-slate-50/75 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-rose-400 focus:ring-2 focus:ring-rose-300/40" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-6 flex justify-end gap-2.5">
                <button type="button"
                        x-on:click="$dispatch('close')"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200/80 bg-slate-50/80 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                    {{ __('Cancel') }}
                </button>

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-rose-700">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
