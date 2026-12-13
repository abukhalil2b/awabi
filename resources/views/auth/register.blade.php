<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">تسجيل مشارك جديد</h2>
        <p class="text-xs text-slate-500 mt-1">أدخل اسمك الكامل للانضمام إلى المسابقة الحضورية</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="'الاسم'" class="text-slate-700 font-semibold mb-1.5" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" placeholder="اكتب اسمك أو اسم الفريق" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <x-primary-button class="w-full py-3 text-base">
            تسجيل جديد
        </x-primary-button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <span class="text-xs text-slate-500">لديك حساب بالفعل؟</span>
        <a href="{{ route('login') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 mr-1">
            تسجيل الدخول
        </a>
    </div>
</x-guest-layout>
