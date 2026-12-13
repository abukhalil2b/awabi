@extends('layouts.attendance')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('attendance.cate.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 hover:text-amber-200 mb-2">
                    ← العودة للتصنيفات
                </a>
                <h1 class="text-3xl sm:text-4xl font-black text-white">{{ $cate->title }}</h1>
            </div>

            <div class="flex flex-wrap items-center gap-3 text-xs font-semibold">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/40 text-indigo-200">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span> جاهز
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/20 border border-rose-400/40 text-rose-200">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span> مفتوح
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-700/60 border border-slate-600 text-slate-300">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span> مغلق
                </span>
            </div>
        </div>

        <div class="grid grid-cols-3 sm:grid-cols-5 md:grid-cols-7 lg:grid-cols-10 gap-3 sm:gap-4">
            @foreach ($questions as $key => $question)
                <x-attendance-question-card :question="$question">
                    {{ $key + 1 }}
                </x-attendance-question-card>
            @endforeach
        </div>
    </div>
@endsection
