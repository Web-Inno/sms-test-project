<x-admin-layout title="Edit Class Material">
    <x-admin.page-header :title="'Edit ' . $material->title" :backRoute="route('admin.materials.show', $material)" backLabel="Material Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.materials.update', $material) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title', $material->title) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Material Type" name="material_type" required>
                    <x-admin.select id="material_type" name="material_type" required>
                        @foreach (['pdf' => 'PDF', 'document' => 'Document', 'link' => 'External Link', 'classroom_post' => 'Classroom Post'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('material_type', $material->material_type) === $val)>{{ $label }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Description" name="description">
                <x-admin.textarea id="description" name="description" rows="3">{{ old('description', $material->description) }}</x-admin.textarea>
            </x-admin.form-field>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="External URL" name="external_url">
                    <x-admin.input id="external_url" name="external_url" type="url" value="{{ old('external_url', $material->external_url) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="File Path" name="file_path">
                    <x-admin.input id="file_path" name="file_path" value="{{ old('file_path', $material->file_path) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Published At" name="published_at">
                    <x-admin.input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $material->published_at?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.materials.show', $material)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Material</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
