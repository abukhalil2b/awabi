@php
    $isCorrect = trim((string) ($resutl ?? '')) == '1';
@endphp

<div class="grid grid-cols-12 items-center gap-3 px-4 py-3.5 rounded-2xl border {{ $isCorrect ? 'bg-emerald-500/15 border-emerald-400/40' : 'bg-rose-500/10 border-rose-400/30' }} text-white">
    <div class="col-span-5 text-lg sm:text-2xl font-bold truncate">
        {{ $participant_name }}
    </div>

    <div class="col-span-2 text-center">
        <span class="inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-xl font-black text-xl sm:text-2xl {{ $isCorrect ? 'bg-emerald-500 text-slate-950' : 'bg-white/10 text-white' }}">
            {{ $ans }}
        </span>
    </div>

    <div class="col-span-2 text-center">
        @if($isCorrect)
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs sm:text-sm font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/40">✓ صحيح</span>
        @else
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs sm:text-sm font-bold bg-rose-500/20 text-rose-300 border border-rose-400/40">✗ خطأ</span>
        @endif
    </div>

    <div class="col-span-3 text-left text-xs sm:text-base font-mono text-slate-300">
        {{ $time }}
    </div>
</div>
