<div {{ $attributes->merge(['class' => 'w-full rounded-3xl bg-gradient-to-l from-indigo-900/90 via-slate-900/95 to-indigo-950/90 border border-amber-400/30 shadow-2xl shadow-black/40 p-6 sm:p-10 text-center']) }}>
    <div class="text-2xl sm:text-4xl lg:text-5xl font-extrabold leading-relaxed text-white">
        {{ $slot }}
    </div>
</div>
