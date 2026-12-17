<x-admin-layout title="CMS Pages">
    <x-admin.page-header title="CMS Pages" subtitle="Manage About Us, Mission, Vision, History, and custom website pages.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.cms-pages.create')">+ New Page</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$pages">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Slug</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($pages as $page)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $page->title }}</td>
                    <td class="px-6 py-4 text-xs font-mono text-slate-600">/pages/{{ $page->slug }}</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$page->is_published ? 'success' : 'neutral'">{{ $page->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.cms-pages.show', $page) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.cms-pages.edit', $page) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.cms-pages.destroy', $page) }}" class="inline" onsubmit="return confirm('Delete this page?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-500">No CMS pages found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
