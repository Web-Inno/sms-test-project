<x-admin-layout title="Sync Logs">
    <x-admin.page-header title="Google Sync Logs" subtitle="Monitor Google Classroom and Drive synchronization jobs and retry failures." />

    <x-admin.table :items="$logs">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Provider</th>
                <th class="px-6 py-3.5">Action</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5">Attempts</th>
                <th class="px-6 py-3.5">Error / Synced</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($logs as $log)
                @php
                    $tone = match ($log->status) {
                        'success', 'completed' => 'success',
                        'failed' => 'danger',
                        default => 'warning',
                    };
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ ucwords(str_replace('_', ' ', $log->provider)) }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $log->action }}</td>
                    <td class="px-6 py-4"><x-admin.badge :tone="$tone">{{ ucfirst($log->status) }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-slate-600">{{ $log->attempts }}</td>
                    <td class="px-6 py-4 text-xs text-slate-600 max-w-xs truncate">
                        {{ $log->error_message ?: ($log->synced_at?->format('M d, Y H:i') ?? 'Pending') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if ($log->provider === 'google_classroom' && $log->local_id)
                            <form method="POST" action="{{ route('admin.reports.sync-logs.retry', $log) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Retry Sync</button>
                            </form>
                        @else
                            <span class="text-xs text-slate-400">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No sync logs recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
