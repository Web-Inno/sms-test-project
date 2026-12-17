<x-admin-layout title="Manage Enrollment">
    <x-admin.page-header title="Manage Enrollment" :backRoute="route('admin.enrollments.show', $enrollment)" backLabel="Enrollment Details" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <x-admin.form-field label="Decision Action" name="action" required>
                <x-admin.select id="action" name="action" required>
                    <option value="approve">Approve Enrollment</option>
                    <option value="reject">Reject Request</option>
                    <option value="withdraw">Withdraw Student</option>
                </x-admin.select>
            </x-admin.form-field>

            <x-admin.form-field label="Reason (Optional)" name="reason">
                <x-admin.input id="reason" name="reason" value="{{ old('reason', $enrollment->rejection_reason) }}" placeholder="Reason for rejection or withdrawal" />
            </x-admin.form-field>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.enrollments.show', $enrollment)">Cancel</x-admin.button>
                <x-admin.button type="submit">Apply Decision</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
