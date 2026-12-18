<x-admin-layout title="Edit CMS Page">
    <x-admin.page-header :title="'Edit ' . $cmsPage->title" :backRoute="route('admin.cms-pages.show', $cmsPage)" backLabel="Page Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.cms-pages.update', $cmsPage) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title', $cmsPage->title) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Slug" name="slug" required>
                    <x-admin.input id="slug" name="slug" value="{{ old('slug', $cmsPage->slug) }}" required />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Meta Description" name="meta_description">
                <x-admin.input id="meta_description" name="meta_description" value="{{ old('meta_description', $cmsPage->meta_description) }}" />
            </x-admin.form-field>

            <x-admin.form-field label="Content" name="content" required>
                <x-admin.textarea id="content" name="content" rows="8" required>{{ old('content', $cmsPage->content) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Published" :checked="$cmsPage->is_published" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.cms-pages.show', $cmsPage)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Page</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
