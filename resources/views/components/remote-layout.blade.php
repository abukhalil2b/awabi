@props(['title' => 'المسابقة عن بُعد', 'narrow' => false])
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — مسابقة المثقف الأول</title>
    @include('layouts._meta_og', [
        'ogTitle' => 'مسابقة المثقف الأول عن بُعد',
        'ogDescription' => 'سؤال جديد كل يوم — شارك واجمع النقاط وتصدّر ترتيب الشهر',
    ])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 ramadan-pattern-light text-slate-900">
    <header class="relative overflow-hidden bg-gradient-to-l from-slate-950 via-indigo-950 to-slate-900 ramadan-pattern-dark text-white border-b border-amber-400/30">
        <div class="h-0.5 ramadan-gold-line"></div>
        <div class="{{ $narrow ? 'max-w-md' : 'max-w-3xl' }} relative z-10 mx-auto px-4 py-4 flex items-center justify-between gap-3">
            <a href="{{ route('remote.home') }}" class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-amber-400/10 border border-amber-400/30 p-1.5">
                    <x-application-logo class="w-8 h-8 object-contain" />
                </span>
                <span>
                    <span class="block font-black text-base leading-tight">مسابقة المثقف الأول</span>
                    <span class="block text-[11px] text-amber-300 font-bold">🌙 رمضان مبارك — المسابقة عن بُعد</span>
                </span>
            </a>

            @auth('contestant')
                <div class="flex items-center gap-2">
                    <a href="{{ route('remote.password.edit') }}" class="text-xs font-bold text-slate-200 hover:text-white px-2.5 py-1.5 rounded-lg bg-white/10">
                        كلمة المرور
                    </a>
                    <form method="POST" action="{{ route('remote.logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-rose-200 hover:text-white px-2.5 py-1.5 rounded-lg bg-rose-500/20">
                            خروج
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="{{ $narrow ? 'max-w-md' : 'max-w-3xl' }} mx-auto px-4 py-6 space-y-5">
        @if (session('status'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-bold">
                {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-bold">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}

        <p class="text-center text-xs text-slate-400 pt-4 space-y-1">
            <span class="block text-amber-700/80 font-bold">🌙 رمضان مبارك — تقبّل الله طاعاتكم</span>
            <span class="block">© {{ date('Y') }} مسابقة المثقف الأول — جميع الحقوق محفوظة</span>
        </p>
    </main>
</body>

</html>
