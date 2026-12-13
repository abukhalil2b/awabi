<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('layouts._meta_og')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>مسابقة المثقف الأول</title>
</head>

<body class="relative overflow-x-hidden min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 ramadan-pattern-dark text-white selection:bg-amber-400 selection:text-slate-950">
    <div class="h-0.5 ramadan-gold-line"></div>
    <x-ramadan-ornaments opacity="opacity-70" />

    <div class="relative z-20 min-h-screen pb-24">
        @yield('content')
    </div>

    @include('layouts.floating-buttons')
</body>

</html>
