@csrf
<div><label>Code <input name="code" value="{{ old('code', $room->code ?? '') }}" required></label></div>
<div><label>Name <input name="name" value="{{ old('name', $room->name ?? '') }}" required></label></div>
<div><label>Building / location <input name="location" value="{{ old('location', $room->location ?? '') }}"></label></div>
<div><label>Capacity <input type="number" min="1" name="capacity" value="{{ old('capacity', $room->capacity ?? '') }}"></label></div>
<div><label>Description <textarea name="description">{{ old('description', $room->description ?? '') }}</textarea></label></div>
<div><label><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $room->is_active ?? true))> Active</label></div>
@if($errors->any())<div>{{ $errors->first() }}</div>@endif
<button type="submit">Save room</button>
