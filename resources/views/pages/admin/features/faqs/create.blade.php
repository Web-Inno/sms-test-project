<x-admin-layout title="Add FAQ">
    <x-admin.page-header title="Add FAQ" :backRoute="route('admin.faqs.index')" backLabel="All FAQs" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.faqs.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Category" name="category" required>
                    <x-admin.input id="category" name="category" value="{{ old('category', 'General') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Sort Order" name="sort_order">
                    <x-admin.input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Question" name="question" required>
                <x-admin.input id="question" name="question" value="{{ old('question') }}" required />
            </x-admin.form-field>

            <x-admin.form-field label="Answer" name="answer" required>
                <x-admin.textarea id="answer" name="answer" rows="4" required>{{ old('answer') }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Published" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.faqs.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save FAQ</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
