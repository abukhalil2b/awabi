@extends('layouts.attendance')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($cates as $cate)
                <x-attendance-cate-card :cate="$cate" />
            @endforeach
        </div>
    </div>
@endsection
