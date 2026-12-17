<x-admin-layout title="CMS Page Details">
    <x-admin.page-header :title="$cmsPage->title" :subtitle="'Slug: ' . $cmsPage->slug" :backRoute="route('admin.cms-pages.index')" backLabel="All CMS Pages">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.cms-pages.edit', $cmsPage)">Edit Page</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-3xl space-y-4">
        <x-admin.badge :tone="$cmsPage->is_published ? 'success' : 'neutral'">{{ $cmsPage->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
        @if ($cmsPage->meta_description)
            <p class="text-xs text-slate-500">{{ $cmsPage->meta_description }}</p>
        @endif
        <div class="text-sm text-slate-800 whitespace-pre-line leading-relaxed pt-2 border-t border-white/70">
            {{ $cmsPage->content }}
        </div>
    </x-admin.card>
</x-admin-layout>
