@props(['plink' => false, 'letter' => '', 'compact' => false])

@php
$classes = $plink
    ? 'border-2 border-emerald-400 bg-emerald-500/20 text-emerald-100 shadow-lg shadow-emerald-500/20 ring-2 ring-emerald-400/20 animate-pulse'
    : 'border border-white/15 bg-white/5 hover:bg-white/10 text-white';
$badgeClasses = $plink
    ? 'bg-emerald-500 text-slate-950'
    : 'bg-amber-400/20 text-amber-300 border border-amber-400/30';
$boxSizing = $compact
    ? 'rounded-xl px-3.5 py-2 gap-3'
    : 'rounded-2xl p-4 sm:p-5 gap-4';
$badgeSizing = $compact
    ? 'w-8 h-8 sm:w-9 sm:h-9 rounded-lg text-base sm:text-lg'
    : 'w-12 h-12 sm:w-14 sm:h-14 rounded-xl text-xl sm:text-2xl';
$textSizing = $compact
    ? 'text-base sm:text-xl font-bold leading-snug'
    : 'text-xl sm:text-3xl font-bold leading-snug';
@endphp

<div {{ $attributes->merge(['class' => "w-full flex items-center transition duration-200 $boxSizing $classes"]) }}>
    <span class="shrink-0 font-black flex items-center justify-center {{ $badgeSizing }} {{ $badgeClasses }}">
        {{ $letter }}
    </span>
    <span class="{{ $textSizing }}">
        {{ $slot }}
    </span>
</div>
