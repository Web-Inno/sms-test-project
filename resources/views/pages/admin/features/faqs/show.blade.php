<x-admin-layout title="FAQ Details">
    <x-admin.page-header :title="$faq->question" :subtitle="'Category: ' . $faq->category" :backRoute="route('admin.faqs.index')" backLabel="All FAQs">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.faqs.edit', $faq)">Edit FAQ</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl space-y-4 text-sm">
        <x-admin.badge :tone="$faq->is_published ? 'success' : 'neutral'">{{ $faq->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
        <p class="text-slate-800 leading-relaxed whitespace-pre-line">{{ $faq->answer }}</p>
    </x-admin.card>
</x-admin-layout>
