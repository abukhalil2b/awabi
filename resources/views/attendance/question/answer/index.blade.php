@extends('layouts.attendance')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 space-y-2.5">
        {{-- صندوق السؤال بحجم مضغوط وواضح للجمهور --}}
        <div class="w-full rounded-2xl bg-gradient-to-l from-indigo-900/90 via-slate-900/95 to-indigo-950/90 border border-amber-400/30 shadow-xl px-5 py-3 text-center">
            <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold leading-snug text-white">
                {{ $question->content }}
            </div>
        </div>

        {{-- الخيارات الأربعة مضغوطة لتوفير مساحة واسعة للمتسابقين --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <x-question-option :compact="true" :plink="$question->ans == 'A'" letter="A">{{ $question->A }}</x-question-option>
            <x-question-option :compact="true" :plink="$question->ans == 'B'" letter="B">{{ $question->B }}</x-question-option>
            <x-question-option :compact="true" :plink="$question->ans == 'C'" letter="C">{{ $question->C }}</x-question-option>
            <x-question-option :compact="true" :plink="$question->ans == 'D'" letter="D">{{ $question->D }}</x-question-option>
        </div>

        {{-- إجابات المشاركين (تسع ٤ متسابقين وأكثر بارتياح دون تمرير) --}}
        <div class="pt-1 space-y-2">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm sm:text-base font-extrabold text-amber-300">إجابات المشاركين ({{ $answers->count() }})</h2>
                @if ($question->cate_id)
                    <a href="{{ route('attendance.question.index', $question->cate_id) }}" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-amber-300 text-xs font-bold transition">
                        ← أسئلة التصنيف
                    </a>
                @endif
            </div>

            <div class="space-y-2">
                @forelse ($answers as $answer)
                    <x-answer-result>
                        <x-slot name="participant_name">{{ $answer->participant?->name ?: ($answer->participant?->phone ?: 'مشارك') }}</x-slot>
                        <x-slot name="participant_option">{{ $answer->content ?? '' }}</x-slot>
                        <x-slot name="ans">{{ $answer->ans }}</x-slot>
                        <x-slot name="resutl">{{ $answer->correct }}</x-slot>
                        <x-slot name="time">{{ $answer->created_at?->format('H:i:s') }}</x-slot>
                    </x-answer-result>
                @empty
                    <div class="rounded-xl bg-white/5 border border-white/10 p-4 text-center text-sm text-slate-400">
                        لم يتم تسجيل أي إجابات لهذا السؤال في الجولة الحالية.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
