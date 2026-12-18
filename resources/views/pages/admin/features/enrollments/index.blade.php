<x-admin-layout title="Enrollments">
    <x-admin.page-header title="Enrollments" subtitle="Review section enrollments, waitlist positions, and approvals.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.enrollments.create')">+ Enroll Student</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$enrollments">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Student</th>
                <th class="px-6 py-3.5">Course &amp; Section</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5">Enrolled</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($enrollments as $enrollment)
                @php
                    $statusVal = $enrollment->status?->value ?? 'pending';
                    $tone = match ($statusVal) {
                        'confirmed' => 'success',
                        'pending', 'waitlisted' => 'warning',
                        'rejected', 'withdrawn' => 'danger',
                        default => 'neutral',
                    };
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $enrollment->student?->user?->name }}</p>
                        <p class="text-xs text-slate-500">{{ $enrollment->student?->student_code }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $enrollment->classSection?->courseOffering?->course?->title ?? 'Course' }}
                        <span class="text-xs text-slate-400">({{ $enrollment->classSection?->name }})</span>
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$tone">{{ ucfirst($statusVal) }}</x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $enrollment->enrolled_at?->format('M d, Y') ?? '—' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.enrollments.show', $enrollment) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.enrollments.edit', $enrollment) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Manage</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No enrollments found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
