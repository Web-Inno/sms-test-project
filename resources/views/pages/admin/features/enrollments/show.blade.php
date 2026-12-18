<x-admin-layout title="Enrollment Details">
    <x-admin.page-header title="Enrollment Details" :subtitle="$enrollment->student?->user?->name . ' → ' . $enrollment->classSection?->courseOffering?->course?->title" :backRoute="route('admin.enrollments.index')" backLabel="All Enrollments">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.enrollments.edit', $enrollment)">Manage Decision</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-admin.card class="space-y-4 text-sm">
            <h2 class="text-base font-bold text-slate-900">Record Overview</h2>
            <dl class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-400">Student</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $enrollment->student?->user?->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-400">Section</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $enrollment->classSection?->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-400">Status</dt>
                    <dd class="mt-1">
                        <x-admin.badge tone="info">{{ ucfirst($enrollment->status?->value ?? 'pending') }}</x-admin.badge>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-400">Approved By</dt>
                    <dd class="mt-1 text-slate-700">{{ $enrollment->approver?->name ?? '—' }}</dd>
                </div>
                @if ($enrollment->rejection_reason)
                    <div class="col-span-2">
                        <dt class="text-xs font-semibold uppercase text-slate-400">Reason / Notes</dt>
                        <dd class="mt-1 text-slate-700">{{ $enrollment->rejection_reason }}</dd>
                    </div>
                @endif
            </dl>
        </x-admin.card>

        <x-admin.card class="space-y-4">
            <h2 class="text-base font-bold text-slate-900">Quick Decision</h2>
            <div class="flex flex-wrap gap-2.5">
                <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="action" value="approve">
                    <x-admin.button type="submit">Approve</x-admin.button>
                </form>

                <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="action" value="reject">
                    <x-admin.button variant="secondary" type="submit">Reject</x-admin.button>
                </form>

                <form method="POST" action="{{ route('admin.enrollments.destroy', $enrollment) }}" onsubmit="return confirm('Withdraw this enrollment?')">
                    @csrf
                    @method('DELETE')
                    <x-admin.button variant="danger" type="submit">Withdraw</x-admin.button>
                </form>
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
