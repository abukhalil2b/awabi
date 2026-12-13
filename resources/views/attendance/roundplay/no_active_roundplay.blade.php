<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مسابقة المثقف الأول</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 flex justify-center items-center px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 text-center space-y-5">
        <div class="text-5xl">⏸️</div>
        <h1 class="text-2xl font-extrabold text-slate-900">لا توجد جولة مفعّلة حالياً</h1>
        <p class="text-sm text-slate-500">يرجى الانتظار حتى يقوم المشرف بتفعيل الجولة القادمة</p>

        <div class="flex gap-3 pt-2">
            <button onclick="location.reload()" class="flex-1 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm transition">
                تحديث الصفحة
            </button>
            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <x-danger-button class="w-full py-3">تسجيل الخروج</x-danger-button>
            </form>
        </div>
    </div>
</body>

</html>
