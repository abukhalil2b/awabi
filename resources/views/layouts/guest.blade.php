<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مسابقة المثقف الأول</title>
    @include('layouts._meta_og')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 flex flex-col justify-center items-center px-4 py-8">
    <div class="w-full max-w-md">
        <div class="flex flex-col items-center text-center mb-6">
            <a href="/" class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/10 backdrop-blur border border-white/15 shadow-lg mb-4 p-2">
                <x-application-logo class="w-16 h-16 object-contain" />
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">مسابقة المثقف الأول</h1>
            <p class="text-sm text-indigo-200/80 mt-1">بوابة الدخول والمشاركة الحضورية</p>
        </div>

        <div class="bg-white/95 backdrop-blur-md shadow-2xl shadow-black/30 rounded-3xl p-6 sm:p-8 border border-white/20">
            {{ $slot }}
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            © {{ date('Y') }} مسابقة المثقف الأول — جميع الحقوق محفوظة
        </p>
    </div>
</body>

</html>
