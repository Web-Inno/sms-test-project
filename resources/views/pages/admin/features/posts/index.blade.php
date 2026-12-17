<x-admin-layout title="Posts &amp; Announcements">
    <x-admin.page-header title="Posts &amp; News" subtitle="Publish school news, announcements, and targeted audience notices.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.posts.create')">+ New Post</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$posts">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Type &amp; Audience</th>
                <th class="px-6 py-3.5">Visibility</th>
                <th class="px-6 py-3.5">Published</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($posts as $post)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $post->title }}</p>
                        <p class="text-xs text-slate-500">By {{ $post->author?->name ?? 'Admin' }} &middot; Priority: {{ ucfirst($post->priority) }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ ucfirst($post->type?->value ?? 'news') }} &middot; {{ ucfirst(str_replace('_', ' ', $post->audience_type)) }}
                    </td>
                    <td class="px-6 py-4"><x-admin.badge tone="info">{{ ucfirst($post->visibility?->value ?? 'public') }}</x-admin.badge></td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$post->is_published ? 'success' : 'neutral'">{{ $post->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.posts.show', $post) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Delete this post?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No posts found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
