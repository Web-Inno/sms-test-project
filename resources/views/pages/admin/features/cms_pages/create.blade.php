<x-admin-layout title="Create CMS Page">
    <x-admin.page-header title="Create CMS Page" :backRoute="route('admin.cms-pages.index')" backLabel="All CMS Pages" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.cms-pages.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Slug" name="slug" required hint="e.g. about-us, mission, vision, history">
                    <x-admin.input id="slug" name="slug" value="{{ old('slug') }}" required />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Meta Description" name="meta_description">
                <x-admin.input id="meta_description" name="meta_description" value="{{ old('meta_description') }}" />
            </x-admin.form-field>

            <x-admin.form-field label="Content" name="content" required>
                <x-admin.textarea id="content" name="content" rows="8" required>{{ old('content') }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Published" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.cms-pages.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Page</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
