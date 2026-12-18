@props([
    'name',
    'label',
    'checked' => false,
    'description' => null,
])

<label class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/60 border border-white/80 cursor-pointer hover:bg-white/80 transition">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox"
           name="{{ $name }}"
           id="{{ $name }}"
           value="1"
           @checked(old($name, $checked))
           class="mt-0.5 rounded-md border-slate-300 text-slate-900 focus:ring-slate-400">
    <div>
        <span class="block text-sm font-semibold text-slate-800">{{ $label }}</span>
        @if ($description)
            <span class="block text-xs text-slate-500 mt-0.5">{{ $description }}</span>
        @endif
    </div>
</label>
