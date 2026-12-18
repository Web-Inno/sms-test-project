<x-admin-layout title="FAQs">
    <x-admin.page-header title="FAQs" subtitle="Manage frequently asked questions displayed on the public About page.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.faqs.create')">+ Add FAQ</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$faqs">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Category</th>
                <th class="px-6 py-3.5">Question</th>
                <th class="px-6 py-3.5">Order</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($faqs as $faq)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4"><x-admin.badge tone="info">{{ $faq->category }}</x-admin.badge></td>
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $faq->question }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $faq->sort_order ?? 0 }}</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$faq->is_published ? 'success' : 'neutral'">{{ $faq->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.faqs.show', $faq) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="inline" onsubmit="return confirm('Delete this FAQ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No FAQs found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
