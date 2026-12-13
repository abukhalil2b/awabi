@extends('layouts.attendance')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="text-center mb-10">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs sm:text-sm font-bold mb-3">
                مسابقة المثقف الأول
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight">اختر التصنيف</h1>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($cates as $cate)
                <x-attendance-cate-card :cate="$cate" />
            @endforeach
        </div>
    </div>
@endsection
