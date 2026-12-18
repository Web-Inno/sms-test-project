@props(['disabled' => false, 'rows' => 4])

<textarea rows="{{ $rows }}" @disabled($disabled) {{ $attributes->merge([
    'class' => 'w-full rounded-2xl bg-white/75 border border-white/90 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 shadow-xs focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 transition',
]) }}>{{ $slot }}</textarea>
