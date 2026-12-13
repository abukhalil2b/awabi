@props([
    'text' => 'رمضان مبارك',
    'theme' => 'dark', // dark | light
])

@php
    $styles = $theme === 'light'
        ? 'bg-amber-50 border-amber-300/80 text-amber-900'
        : 'bg-amber-400/15 border-amber-300/35 text-amber-300';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-extrabold {$styles}"]) }}>
    <svg class="w-3.5 h-3.5 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z"/>
    </svg>
    <span>{{ $text }}</span>
</span>
