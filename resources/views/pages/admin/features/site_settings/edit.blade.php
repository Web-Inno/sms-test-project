<x-app-layout><x-slot name="header"><h2>Site Settings</h2></x-slot><div class="p-6"><form method="POST" action="{{ route('admin.site-settings.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
<div><label>Site name <input name="site_name" value="{{ old('site_name', $settings?->site_name ?? config('app.name')) }}" required></label></div>
<div><label>Tagline <input name="tagline" value="{{ old('tagline', $settings?->tagline) }}"></label></div>
<div><label>Email <input type="email" name="contact_email" value="{{ old('contact_email', $settings?->contact_email) }}"></label></div>
<div><label>Phone <input name="contact_phone" value="{{ old('contact_phone', $settings?->contact_phone) }}"></label></div>
<div><label>Address <textarea name="contact_address">{{ old('contact_address', $settings?->contact_address) }}</textarea></label></div>
@if($settings?->logo_path)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings->logo_path) }}" alt="Current logo" class="h-16"><label><input type="checkbox" name="remove_logo" value="1"> Remove current logo</label>@endif
<div><label>Replace logo <input type="file" name="logo" accept="image/png,image/jpeg,image/webp"></label></div>
@if($errors->any())<div>{{ $errors->first() }}</div>@endif <button type="submit">Save settings</button></form></div></x-app-layout>
