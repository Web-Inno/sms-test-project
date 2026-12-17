<x-admin-layout title="Edit Post">
    <x-admin.page-header :title="'Edit ' . $post->title" :backRoute="route('admin.posts.show', $post)" backLabel="Post Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.posts.update', $post) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Type" name="type" required>
                    <x-admin.select id="type" name="type" required>
                        <option value="announcement" @selected(old('type', $post->type?->value) === 'announcement')>Announcement</option>
                        <option value="news" @selected(old('type', $post->type?->value) === 'news')>News</option>
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Visibility" name="visibility" required>
                    <x-admin.select id="visibility" name="visibility" required>
                        <option value="public" @selected(old('visibility', $post->visibility?->value) === 'public')>Public</option>
                        <option value="private" @selected(old('visibility', $post->visibility?->value) === 'private')>Private</option>
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Priority" name="priority" required>
                    <x-admin.select id="priority" name="priority" required>
                        @foreach (['normal', 'high', 'urgent'] as $prio)
                            <option value="{{ $prio }}" @selected(old('priority', $post->priority) === $prio)>{{ ucfirst($prio) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Audience Type" name="audience_type" required>
                    <x-admin.select id="audience_type" name="audience_type" required>
                        @foreach (['all' => 'All Users', 'students' => 'Students', 'teachers' => 'Teachers', 'batch' => 'Specific Batch ID', 'course_offering' => 'Specific Offering ID', 'class_section' => 'Specific Section ID'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('audience_type', $post->audience_type) === $val)>{{ $label }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Audience Target ID" name="audience_id">
                    <x-admin.input id="audience_id" name="audience_id" type="number" value="{{ old('audience_id', $post->audience_id) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Title" name="title" required>
                <x-admin.input id="title" name="title" value="{{ old('title', $post->title) }}" required />
            </x-admin.form-field>

            <x-admin.form-field label="Summary" name="summary">
                <x-admin.textarea id="summary" name="summary" rows="2">{{ old('summary', $post->summary) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.form-field label="Body" name="body" required>
                <x-admin.textarea id="body" name="body" rows="6" required>{{ old('body', $post->body) }}</x-admin.textarea>
            </x-admin.form-field>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Publish At" name="publish_at">
                    <x-admin.input id="publish_at" name="publish_at" type="datetime-local" value="{{ old('publish_at', $post->publish_at?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Expires At" name="expires_at">
                    <x-admin.input id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at', $post->expires_at?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.checkbox name="is_pinned" label="Pin Post" :checked="$post->is_pinned" />
                <x-admin.checkbox name="is_published" label="Published" :checked="$post->is_published" />
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.posts.show', $post)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Post</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
