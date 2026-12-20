@php
    $logoUrl = $settings?->logo_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($settings->logo_path)
        : null;
    $initialSiteName = old('site_name', $settings?->site_name ?? config('app.name', 'SchoolMS'));
    $initialTagline = old('tagline', $settings?->tagline ?? '');
    $initialEmail = old('contact_email', $settings?->contact_email ?? '');
    $initialPhone = old('contact_phone', $settings?->contact_phone ?? '');
@endphp

<x-admin-layout title="Site Settings">
    <x-admin.page-header
        title="Site Settings"
        subtitle="Configure school branding, logo, and public contact information displayed across every portal and website page."
        :backRoute="route('admin.dashboard')"
        backLabel="Dashboard"
    />

    <form method="POST"
          action="{{ route('admin.site-settings.update') }}"
          enctype="multipart/form-data"
          x-data="{
              preview: @js($logoUrl),
              removeLogo: false,
              siteName: @js($initialSiteName),
              tagline: @js($initialTagline),
              contactEmail: @js($initialEmail),
              contactPhone: @js($initialPhone),
              fileName: ''
          }"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @method('PUT')

        <!-- Main Form Column -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Brand Identity Section -->
            <section class="glass-panel rounded-3xl p-6 sm:p-7 space-y-5">
                <header class="border-b border-slate-200/60 pb-4">
                    <h2 class="text-base font-bold text-slate-900">Brand Identity</h2>
                    <p class="mt-0.5 text-xs text-slate-500">These values appear in the public navbar, login screen, browser title, and all role portals.</p>
                </header>

                <!-- Logo Upload Card -->
                <div class="rounded-2xl border border-dashed border-sky-400/50 bg-slate-50/50 p-4 sm:p-5 transition hover:border-sky-500/70">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-500 text-white shadow-md">
                            <template x-if="preview && !removeLogo">
                                <img :src="preview" alt="Current logo" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!preview || removeLogo">
                                <svg viewBox="0 0 24 24" fill="none" class="h-9 w-9" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="m3 9 9-5 9 5-9 5-9-5Z" fill="currentColor" />
                                    <path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </template>
                        </div>

                        <div class="min-w-0 flex-1 space-y-2">
                            <div>
                                <label for="logo" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    School Logo
                                </label>
                                <p class="text-[11px] text-slate-500">Recommended square image (JPG, PNG, or WebP, max 2 MB).</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <input id="logo"
                                       name="logo"
                                       type="file"
                                       accept="image/png,image/jpeg,image/webp"
                                       @change="const file = $event.target.files[0]; if (file) { preview = URL.createObjectURL(file); fileName = file.name; removeLogo = false; }"
                                       class="block w-full sm:w-auto text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-sky-500/15 file:px-3.5 file:py-2 file:text-xs file:font-bold file:text-sky-700 hover:file:bg-sky-500/25 cursor-pointer" />
                                <span x-show="fileName" x-cloak x-text="fileName" class="truncate max-w-[180px] text-[11px] font-medium text-sky-600"></span>
                            </div>

                            <x-input-error class="mt-1" :messages="$errors->get('logo')" />

                            @if ($settings?->logo_path)
                                <label class="inline-flex items-center gap-2 pt-0.5 text-xs font-medium text-rose-600 cursor-pointer">
                                    <input type="checkbox"
                                           name="remove_logo"
                                           value="1"
                                           x-model="removeLogo"
                                           class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    <span>Remove current logo</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Site Name & Tagline -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-admin.form-field label="Site Name" name="site_name" required>
                        <x-admin.input id="site_name"
                                       name="site_name"
                                       x-model="siteName"
                                       value="{{ $initialSiteName }}"
                                       placeholder="e.g. Northstar Academy"
                                       required />
                    </x-admin.form-field>

                    <x-admin.form-field label="Tagline" name="tagline">
                        <x-admin.input id="tagline"
                                       name="tagline"
                                       x-model="tagline"
                                       value="{{ $initialTagline }}"
                                       placeholder="Short motto or subtitle" />
                    </x-admin.form-field>
                </div>
            </section>

            <!-- Public Contact Section -->
            <section class="glass-panel rounded-3xl p-6 sm:p-7 space-y-5">
                <header class="border-b border-slate-200/60 pb-4">
                    <h2 class="text-base font-bold text-slate-900">Contact Information</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Shown on the public Contact page and utility footer.</p>
                </header>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-admin.form-field label="Contact Email" name="contact_email">
                        <x-admin.input id="contact_email"
                                       name="contact_email"
                                       type="email"
                                       x-model="contactEmail"
                                       value="{{ $initialEmail }}"
                                       placeholder="info@school.edu" />
                    </x-admin.form-field>

                    <x-admin.form-field label="Contact Phone" name="contact_phone">
                        <x-admin.input id="contact_phone"
                                       name="contact_phone"
                                       x-model="contactPhone"
                                       value="{{ $initialPhone }}"
                                       placeholder="+95 9 ..." />
                    </x-admin.form-field>
                </div>

                <x-admin.form-field label="Campus Address" name="contact_address">
                    <x-admin.textarea id="contact_address"
                                      name="contact_address"
                                      rows="3"
                                      placeholder="Building, street address, city, postal code">{{ old('contact_address', $settings?->contact_address) }}</x-admin.textarea>
                </x-admin.form-field>
            </section>

            <!-- Actions Bar -->
            <div class="glass-panel rounded-2xl px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-500">Changes take effect immediately across all pages after saving.</p>
                <div class="flex items-center gap-3">
                    <x-admin.button variant="secondary" :href="route('admin.dashboard')">Cancel</x-admin.button>
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-sky-400/50">
                        Save Settings
                    </button>
                </div>
            </div>
        </div>

        <!-- Live Preview Column -->
        <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
            <div class="glass-panel rounded-3xl p-6 space-y-5">
                <header class="border-b border-slate-200/60 pb-3">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-sky-600 dark:text-cyan-300">Live Preview</p>
                    <h3 class="mt-0.5 text-sm font-bold text-slate-900">How your brand appears</h3>
                </header>

                <!-- Navbar Pill Preview -->
                <div class="space-y-1.5">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Navbar &amp; Portal Brand</p>
                    <div class="inline-flex max-w-full items-center gap-2.5 rounded-full border border-slate-200/80 bg-slate-50/80 px-4 py-2 shadow-sm">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white shadow-sm">
                            <template x-if="preview && !removeLogo">
                                <img :src="preview" alt="Preview logo" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!preview || removeLogo">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="m3 9 9-5 9 5-9 5-9-5Z" fill="currentColor" />
                                    <path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </template>
                        </span>
                        <span class="truncate bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 dark:from-cyan-300 dark:via-sky-400 dark:to-indigo-400 bg-clip-text text-transparent text-base font-extrabold tracking-tight"
                              x-text="siteName || 'School Name'"></span>
                    </div>
                </div>

                <!-- Tagline & Contact Preview -->
                <div class="space-y-2 rounded-2xl border border-slate-200/60 bg-slate-50/50 p-4 text-xs text-slate-600">
                    <p class="font-medium text-slate-700" x-text="tagline || 'Your school tagline will appear here.'"></p>
                    <div class="pt-2 border-t border-slate-200/60 space-y-1">
                        <p class="truncate" x-show="contactEmail" x-text="contactEmail"></p>
                        <p class="truncate" x-show="contactPhone" x-text="contactPhone"></p>
                        <p class="text-slate-400 italic" x-show="!contactEmail && !contactPhone">No contact details entered yet.</p>
                    </div>
                </div>
            </div>
        </aside>
    </form>
</x-admin-layout>
