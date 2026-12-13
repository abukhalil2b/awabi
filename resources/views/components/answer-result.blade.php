@php
    $isCorrect = trim((string) ($resutl ?? '')) == '1';
@endphp

<div class="grid grid-cols-12 items-center gap-2 sm:gap-3 px-3.5 py-2 rounded-xl border {{ $isCorrect ? 'bg-emerald-500/15 border-emerald-400/40' : 'bg-rose-500/10 border-rose-400/30' }} text-white">
    <div class="col-span-5 text-base sm:text-xl font-extrabold truncate">
        {{ $participant_name }}
    </div>

    <div class="col-span-2 text-center">
        <span class="inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-lg font-black text-base sm:text-lg {{ $isCorrect ? 'bg-emerald-500 text-slate-950' : 'bg-white/10 text-white' }}">
            {{ $ans }}
        </span>
    </div>

    <div class="col-span-2 text-center">
        @if($isCorrect)
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/40">✓ صحيح</span>
        @else
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-400/40">✗ خطأ</span>
        @endif
    </div>

    <div class="col-span-3 text-left text-xs sm:text-sm font-mono text-slate-300">
        {{ $time }}
    </div>
</div>
