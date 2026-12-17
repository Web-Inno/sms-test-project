@php
    $classroom = $integrations->get('google_classroom');
    $drive = $integrations->get('google_drive');
@endphp
<x-admin-layout title="External Integrations">
    <x-admin.page-header title="External Integrations" subtitle="Configure Google Classroom roster sync and Google Drive video access." />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Google Classroom -->
        <x-admin.card>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Google Classroom</h2>
                    <p class="text-xs text-slate-500">Roster sync and coursework posting.</p>
                </div>
                <x-admin.badge :tone="$classroom?->is_active ? 'success' : 'neutral'">
                    {{ $classroom?->is_active ? 'Active' : 'Disabled' }}
                </x-admin.badge>
            </div>

            <form method="POST" action="{{ route('admin.integrations.update', 'google_classroom') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-admin.checkbox name="is_active" label="Enable Google Classroom Sync" :checked="$classroom?->is_active ?? false" />

                <x-admin.form-field label="Client ID" name="config_json[client_id]">
                    <x-admin.input id="classroom_client_id" name="config_json[client_id]" value="{{ old('config_json.client_id', $classroom?->config_json['client_id'] ?? '') }}" placeholder="Google OAuth Client ID" />
                </x-admin.form-field>

                <x-admin.form-field label="Client Secret" name="config_json[client_secret]">
                    <x-admin.input id="classroom_client_secret" name="config_json[client_secret]" type="password" value="{{ old('config_json.client_secret', $classroom?->config_json['client_secret'] ?? '') }}" placeholder="Client Secret" />
                </x-admin.form-field>

                <x-admin.form-field label="Service Account / Domain" name="config_json[domain]">
                    <x-admin.input id="classroom_domain" name="config_json[domain]" value="{{ old('config_json.domain', $classroom?->config_json['domain'] ?? '') }}" placeholder="school.edu" />
                </x-admin.form-field>

                <div class="flex justify-end pt-2">
                    <x-admin.button type="submit">Save Classroom Settings</x-admin.button>
                </div>
            </form>
        </x-admin.card>

        <!-- Google Drive -->
        <x-admin.card>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Google Drive</h2>
                    <p class="text-xs text-slate-500">Gated video lesson permissions and folders.</p>
                </div>
                <x-admin.badge :tone="$drive?->is_active ? 'success' : 'neutral'">
                    {{ $drive?->is_active ? 'Active' : 'Disabled' }}
                </x-admin.badge>
            </div>

            <form method="POST" action="{{ route('admin.integrations.update', 'google_drive') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-admin.checkbox name="is_active" label="Enable Google Drive Access Sync" :checked="$drive?->is_active ?? false" />

                <x-admin.form-field label="Client ID" name="config_json[client_id]">
                    <x-admin.input id="drive_client_id" name="config_json[client_id]" value="{{ old('config_json.client_id', $drive?->config_json['client_id'] ?? '') }}" placeholder="Google OAuth Client ID" />
                </x-admin.form-field>

                <x-admin.form-field label="Client Secret" name="config_json[client_secret]">
                    <x-admin.input id="drive_client_secret" name="config_json[client_secret]" type="password" value="{{ old('config_json.client_secret', $drive?->config_json['client_secret'] ?? '') }}" placeholder="Client Secret" />
                </x-admin.form-field>

                <x-admin.form-field label="Root Video Folder ID" name="config_json[root_folder_id]">
                    <x-admin.input id="drive_root_folder_id" name="config_json[root_folder_id]" value="{{ old('config_json.root_folder_id', $drive?->config_json['root_folder_id'] ?? '') }}" placeholder="Drive Folder ID" />
                </x-admin.form-field>

                <div class="flex justify-end pt-2">
                    <x-admin.button type="submit">Save Drive Settings</x-admin.button>
                </div>
            </form>
        </x-admin.card>
    </div>
</x-admin-layout>
