@props(['plink' => false, 'letter' => ''])

@php
$classes = $plink
    ? 'border-2 border-emerald-400 bg-emerald-500/20 text-emerald-100 shadow-lg shadow-emerald-500/20 ring-4 ring-emerald-400/20 animate-pulse'
    : 'border border-white/15 bg-white/5 hover:bg-white/10 text-white';
$badgeClasses = $plink
    ? 'bg-emerald-500 text-slate-950'
    : 'bg-amber-400/20 text-amber-300 border border-amber-400/30';
@endphp

<div {{ $attributes->merge(['class' => "w-full rounded-2xl p-4 sm:p-5 flex items-center gap-4 transition duration-200 $classes"]) }}>
    <span class="shrink-0 w-12 h-12 sm:w-14 sm:h-14 rounded-xl font-black text-xl sm:text-2xl flex items-center justify-center {{ $badgeClasses }}">
        {{ $letter }}
    </span>
    <span class="text-xl sm:text-3xl font-bold leading-snug">
        {{ $slot }}
    </span>
</div>
