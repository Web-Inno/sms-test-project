<x-admin-layout title="Post Details">
    <x-admin.page-header :title="$post->title" :subtitle="ucfirst($post->type?->value ?? 'post') . ' · ' . ucfirst($post->visibility?->value ?? 'public')" :backRoute="route('admin.posts.index')" backLabel="All Posts">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.posts.edit', $post)">Edit Post</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-3xl space-y-4">
        <div class="flex flex-wrap gap-2">
            <x-admin.badge :tone="$post->is_published ? 'success' : 'neutral'">{{ $post->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
            <x-admin.badge tone="info">Audience: {{ ucfirst(str_replace('_', ' ', $post->audience_type)) }}</x-admin.badge>
            <x-admin.badge tone="warning">Priority: {{ ucfirst($post->priority) }}</x-admin.badge>
        </div>
        @if ($post->summary)
            <p class="text-sm font-medium text-slate-600">{{ $post->summary }}</p>
        @endif
        <div class="text-sm text-slate-800 whitespace-pre-line leading-relaxed pt-2 border-t border-white/70">
            {{ $post->body }}
        </div>
    </x-admin.card>
</x-admin-layout>
