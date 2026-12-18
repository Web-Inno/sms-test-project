@csrf
<div><label>Name <input name="name" value="{{ old('name', $section->name ?? '') }}" required></label></div>
<div><label>Delivery <select name="delivery_mode"><option value="in_campus" @selected(old('delivery_mode', $section->delivery_mode->value ?? '') === 'in_campus')>In campus</option><option value="online" @selected(old('delivery_mode', $section->delivery_mode->value ?? '') === 'online')>Online</option><option value="video" @selected(old('delivery_mode', $section->delivery_mode->value ?? '') === 'video')>Video</option></select></label></div>
<div><label>Capacity <input type="number" min="1" name="capacity" value="{{ old('capacity', $section->capacity ?? '') }}" required></label></div>
<div><label>Room <select name="room_id"><option value="">No physical room</option>@foreach($rooms as $room)<option value="{{ $room->id }}" @selected((string)old('room_id', $section->room_id ?? '') === (string)$room->id)>{{ $room->code }} — {{ $room->name }}{{ $room->is_active ? '' : ' (Inactive)' }}</option>@endforeach</select></label></div>
@error('room_id')<p role="alert">{{ $message }}</p>@enderror
<div><label>Meeting URL <input name="meeting_url" value="{{ old('meeting_url', $section->meeting_url ?? '') }}"></label></div>
<div><label><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $section->is_active ?? true))> Active</label></div><button>Save section</button>
