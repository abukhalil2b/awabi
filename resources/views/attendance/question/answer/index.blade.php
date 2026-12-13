@extends('layouts.attendance')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('attendance.question.index', $question->cate_id) }}" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-amber-300 text-xs sm:text-sm font-bold transition">
                ← العودة لأسئلة التصنيف
            </a>
            <span class="px-3.5 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-xs font-bold">
                الإجابة الصحيحة: {{ $question->ans }}
            </span>
        </div>

        <x-question-content>
            {{ $question->content }}
        </x-question-content>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-question-option :plink="$question->ans == 'A'" letter="A">{{ $question->A }}</x-question-option>
            <x-question-option :plink="$question->ans == 'B'" letter="B">{{ $question->B }}</x-question-option>
            <x-question-option :plink="$question->ans == 'C'" letter="C">{{ $question->C }}</x-question-option>
            <x-question-option :plink="$question->ans == 'D'" letter="D">{{ $question->D }}</x-question-option>
        </div>

        <!-- Participant Answers -->
        <div class="pt-4 space-y-3">
            <h2 class="text-lg sm:text-xl font-extrabold text-amber-300">إجابات المشاركين ({{ $answers->count() }})</h2>

            @forelse ($answers as $answer)
                <x-answer-result>
                    <x-slot name="participant_name">{{ $answer->participant->name ?? 'مشارك' }}</x-slot>
                    <x-slot name="participant_option">{{ $answer->content ?? '' }}</x-slot>
                    <x-slot name="ans">{{ $answer->ans }}</x-slot>
                    <x-slot name="resutl">{{ $answer->correct }}</x-slot>
                    <x-slot name="time">{{ $answer->created_at?->format('H:i:s') }}</x-slot>
                </x-answer-result>
            @empty
                <div class="rounded-2xl bg-white/5 border border-white/10 p-6 text-center text-slate-400">
                    لم يتم تسجيل أي إجابات لهذا السؤال في الجولة الحالية.
                </div>
            @endforelse
        </div>
    </div>
@endsection
