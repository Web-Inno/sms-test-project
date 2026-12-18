<x-admin-layout title="Contact Inbox">
    <x-admin.page-header title="Contact Messages" subtitle="Manage visitor and admission inquiries submitted through the public site." />

    <x-admin.table :items="$messages">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Sender</th>
                <th class="px-6 py-3.5">Subject</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5">Received</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($messages as $msg)
                @php
                    $tone = match ($msg->status) {
                        'resolved' => 'success',
                        'in_progress' => 'info',
                        'spam' => 'danger',
                        default => 'warning',
                    };
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $msg->name }}</p>
                        <p class="text-xs text-slate-500">{{ $msg->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-800">{{ $msg->subject }}</td>
                    <td class="px-6 py-4"><x-admin.badge :tone="$tone">{{ ucfirst(str_replace('_', ' ', $msg->status)) }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-slate-600">{{ $msg->created_at?->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.contact-messages.show', $msg) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Open</a>
                        <form method="POST" action="{{ route('admin.contact-messages.destroy', $msg) }}" class="inline" onsubmit="return confirm('Delete this message?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No contact messages yet.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
