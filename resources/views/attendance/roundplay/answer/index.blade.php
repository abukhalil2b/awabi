@extends('layouts.attendance')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div class="text-center space-y-2">
            <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs font-bold">
                سجل أسئلة وإجابات الجولة
            </div>
            <h1 class="text-3xl sm:text-4xl font-black text-white">{{ $roundplay->title }}</h1>
        </div>

        @forelse ($answers as $question)
            <div class="rounded-3xl bg-white/5 border border-white/15 shadow-xl p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-white/10">
                    <h2 class="text-lg sm:text-xl font-extrabold text-white">{{ $question->content }}</h2>
                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-xs font-bold shrink-0">
                        الصحيح: {{ $question->ans }}
                    </span>
                </div>

                @if ($question->answers->isEmpty())
                    <p class="text-slate-400 text-sm">لم يتم تقديم أي إجابات لهذا السؤال حتى الآن.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-right">
                            <thead class="text-xs text-slate-400 border-b border-white/10">
                                <tr>
                                    <th class="py-2.5 px-3">المشارك</th>
                                    <th class="py-2.5 px-3">الإجابة</th>
                                    <th class="py-2.5 px-3">النتيجة</th>
                                    <th class="py-2.5 px-3">الوقت</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach ($question->answers as $answer)
                                    <tr>
                                        <td class="py-3 px-3 font-bold text-white">{{ $answer->participant->name ?? 'مشارك غير معروف' }}</td>
                                        <td class="py-3 px-3 font-black text-amber-300">{{ $answer->ans }}</td>
                                        <td class="py-3 px-3">
                                            @if ($answer->correct)
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300">✓ صحيح</span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300">✗ خطأ</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3 text-xs font-mono text-slate-400">{{ $answer->created_at?->format('H:i:s d-m-Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-3xl bg-white/5 border border-white/10 p-10 text-center text-slate-400">
                لا توجد إجابات مسجلة لهذه الجولة حتى الآن.
            </div>
        @endforelse
    </div>
@endsection
