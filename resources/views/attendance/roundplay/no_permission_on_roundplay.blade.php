<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مسابقة المثقف الأول</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 ramadan-pattern-light flex justify-center items-center px-4">
    <div class="w-full max-w-md bg-white rounded-3xl border border-amber-300/60 shadow-2xl p-8 text-center space-y-5">
        <div><x-ramadan-badge text="رمضان مبارك" theme="light" /></div>
        <div class="text-4xl">🏮</div>
        <h1 class="text-xl font-extrabold text-slate-900">لم يتم تفعيل مشاركتك في الجولة الحالية بعد</h1>

        <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 text-right space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-slate-500">الاسم:</span>
                <span class="font-bold text-slate-900">{{ $user->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">رقم المستخدم:</span>
                <span class="font-bold text-indigo-700">{{ $user->phone }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">كلمة المرور:</span>
                <span class="font-bold text-rose-700">{{ $user->plain_password }}</span>
            </div>
        </div>

        <div class="flex gap-3">
            <button class="flex-1 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm transition" onclick="location.reload()">
                تحديث الحالة
            </button>
            <form class="flex-1" action="{{ route('logout') }}" method="POST">
                @csrf
                <x-danger-button class="w-full py-3">تسجيل الخروج</x-danger-button>
            </form>
        </div>
    </div>
</body>

</html>
