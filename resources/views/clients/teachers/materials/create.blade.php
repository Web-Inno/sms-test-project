{{-- Teacher add material: GET /teacher/materials/create and POST /teacher/materials (teacher.materials.create/store). Form to publish a PDF, document, link, or classroom post to one of the teacher's sections. --}}
<x-portal-layout role="teacher" title="Add Material">
    <x-admin.page-header
        title="Add Material"
        subtitle="Share a resource with one of your assigned sections."
        :backRoute="route('teacher.materials.index')"
        backLabel="All Materials"
    ></x-admin.page-header>

    @if ($sections->isEmpty())
        <x-admin.card class="text-center py-10">
            <p class="text-sm text-slate-500">You have no assigned sections, so materials cannot be created yet.</p>
        </x-admin.card>
    @else
        <form method="POST" action="{{ route('teacher.materials.store') }}">
            @csrf
            <x-admin.card class="max-w-3xl space-y-5">
                <div>
                    <label for="class_section_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Section</label>
                    <select id="class_section_id" name="class_section_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60">
                        <option value="">Select a section</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" @selected((string) old('class_section_id') === (string) $section->id)>
                                {{ $section->courseOffering?->course?->title ?? 'Course' }} — {{ $section->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_section_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Title</label>
                    <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title') }}"
                           placeholder="e.g. Week 3 Lecture Notes"
                           class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60">
                    @error('title')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Description</label>
                    <textarea id="description" name="description" rows="4"
                              placeholder="Optional details for students"
                              class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="material_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Type</label>
                        <select id="material_type" name="material_type" required
                                class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60">
                            @foreach (['pdf' => 'PDF', 'document' => 'Document', 'link' => 'External Link', 'classroom_post' => 'Classroom Post'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('material_type', 'pdf') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('material_type')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="published_at" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Publish At (optional)</label>
                        <input id="published_at" name="published_at" type="datetime-local"
                               value="{{ old('published_at') }}"
                               class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60">
                        <p class="mt-1 text-xs text-slate-500">Leave blank to publish immediately.</p>
                        @error('published_at')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="external_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">External URL (optional)</label>
                        <input id="external_url" name="external_url" type="url" value="{{ old('external_url') }}"
                               placeholder="https://..."
                               class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60">
                        @error('external_url')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="file_path" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">File Path (optional)</label>
                        <input id="file_path" name="file_path" type="text" maxlength="255" value="{{ old('file_path') }}"
                               placeholder="materials/notes.pdf"
                               class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60">
                        @error('file_path')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('teacher.materials.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Cancel</a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10 transition">
                        Create Material
                    </button>
                </div>
            </x-admin.card>
        </form>
    @endif
</x-portal-layout>
