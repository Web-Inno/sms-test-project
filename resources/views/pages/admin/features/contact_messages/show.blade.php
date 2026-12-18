<x-admin-layout title="Contact Message">
    <x-admin.page-header :title="$contactMessage->subject" :subtitle="$contactMessage->name . ' · ' . $contactMessage->email" :backRoute="route('admin.contact-messages.index')" backLabel="Back to Inbox" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="lg:col-span-2 space-y-4">
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                <span>Received {{ $contactMessage->created_at?->format('M d, Y H:i') }}</span>
                @if ($contactMessage->phone)
                    <span>&middot; Phone: {{ $contactMessage->phone }}</span>
                @endif
                @if ($contactMessage->replier)
                    <span>&middot; Last handled by {{ $contactMessage->replier->name }}</span>
                @endif
            </div>
            <div class="p-4 rounded-2xl bg-white/60 text-sm text-slate-800 whitespace-pre-line leading-relaxed">
                {{ $contactMessage->message }}
            </div>
        </x-admin.card>

        <x-admin.card>
            <h2 class="text-base font-bold text-slate-900 mb-4">Update Inquiry</h2>
            <form method="POST" action="{{ route('admin.contact-messages.update', $contactMessage) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-admin.form-field label="Status" name="status" required>
                    <x-admin.select id="status" name="status" required>
                        @foreach (['new', 'in_progress', 'resolved', 'spam'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $contactMessage->status) === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Admin Notes" name="admin_notes">
                    <x-admin.textarea id="admin_notes" name="admin_notes" rows="4">{{ old('admin_notes', $contactMessage->admin_notes) }}</x-admin.textarea>
                </x-admin.form-field>

                <x-admin.button type="submit" class="w-full">Save Status</x-admin.button>
            </form>
        </x-admin.card>
    </div>
</x-admin-layout>
