<x-admin-layout title="Edit FAQ">
    <x-admin.page-header title="Edit FAQ" :backRoute="route('admin.faqs.show', $faq)" backLabel="FAQ Details" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Category" name="category" required>
                    <x-admin.input id="category" name="category" value="{{ old('category', $faq->category) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Sort Order" name="sort_order">
                    <x-admin.input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $faq->sort_order) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Question" name="question" required>
                <x-admin.input id="question" name="question" value="{{ old('question', $faq->question) }}" required />
            </x-admin.form-field>

            <x-admin.form-field label="Answer" name="answer" required>
                <x-admin.textarea id="answer" name="answer" rows="4" required>{{ old('answer', $faq->answer) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Published" :checked="$faq->is_published" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.faqs.show', $faq)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update FAQ</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
