<x-admin-layout title="Audit Logs">
    <x-admin.page-header title="Audit Logs" subtitle="Immutable trail of administrative overrides, account updates, and system actions." />

    <x-admin.table :items="$logs">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Timestamp</th>
                <th class="px-6 py-3.5">Actor</th>
                <th class="px-6 py-3.5">Action</th>
                <th class="px-6 py-3.5">Target</th>
                <th class="px-6 py-3.5">Reason</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($logs as $log)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 text-xs text-slate-600">{{ $log->created_at?->format('M d, Y H:i') }}</td>
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $log->user?->name ?? 'System' }}</td>
                    <td class="px-6 py-4"><x-admin.badge tone="info">{{ $log->action }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-xs text-slate-600">{{ class_basename((string) $log->auditable_type) }} #{{ $log->auditable_id }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $log->reason ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No audit logs recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
