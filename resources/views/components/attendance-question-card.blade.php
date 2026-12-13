@props(['question' => null])

@php
$classes = 'border-slate-600 text-slate-400 bg-slate-800/60';
$href = '#';

if ($question->status == 'archive') {
    $classes = 'border-purple-500/50 text-purple-300 bg-purple-950/60';
    $href = '#';
} elseif ($question->status == 'ready') {
    $classes = 'border-indigo-400/70 text-white bg-gradient-to-br from-indigo-600 to-indigo-800 hover:from-amber-400 hover:to-amber-500 hover:text-slate-950 hover:border-amber-300 shadow-lg shadow-indigo-950/50 hover:scale-105';
    $href = route('attendance.question.show', $question->id);
} elseif ($question->status == 'open') {
    $classes = 'border-rose-400 text-white bg-gradient-to-br from-rose-500 to-rose-700 animate-pulse shadow-lg shadow-rose-500/30';
    $href = route('attendance.question.show', $question->id);
} elseif ($question->status == 'close') {
    $classes = 'border-slate-700 text-slate-500 bg-slate-900/70 hover:border-slate-500 hover:text-slate-300';
    $href = route('attendance.question.answer.index', $question->id);
}
@endphp

<a class="aspect-square rounded-2xl border-2 text-3xl sm:text-4xl lg:text-5xl font-black flex justify-center items-center transition duration-200 {{ $classes }}" href="{{ $href }}">
    {{ $slot }}
</a>
