@props(['active' => false])

@php
$classes = ($active ?? false)
    ? 'px-3.5 py-2 rounded-xl text-xs font-bold text-slate-950 bg-amber-400 shadow-sm transition'
    : 'px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-200 bg-white/10 hover:bg-white/20 hover:text-white transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
