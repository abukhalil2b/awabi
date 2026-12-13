<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">تسجيل الدخول</h2>
        <p class="text-xs text-slate-500 mt-1">أدخل رقم أو اسم المستخدم وكلمة المرور للمتابعة</p>
    </div>

    <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="phone" :value="'رقم أو اسم المستخدم'" class="text-slate-700 font-semibold mb-1.5" />
            <x-text-input id="phone" type="text" name="phone" :value="old('phone')" placeholder="أدخل رقم أو اسم المستخدم" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" :value="'كلمة المرور'" class="text-slate-700 font-semibold mb-1.5" />
            <div class="relative">
                <x-text-input
                    id="password"
                    name="password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    placeholder="••••••••"
                    class="pl-16"
                    required
                    autocomplete="current-password"
                />
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 left-0 px-3.5 text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition"
                    x-text="showPassword ? 'إخفاء' : 'إظهار'"
                ></button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="text-sm text-slate-600">تذكر بيانات الدخول</span>
            </label>
        </div>

        <x-primary-button class="w-full py-3 text-base">
            تسجيل الدخول
        </x-primary-button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-500">حسابات المسابقة الحضورية تُصرف من إدارة المسابقة.</p>
        <div class="mt-3">
            <a href="{{ route('remote.login') }}" class="text-xs font-bold text-amber-600 hover:text-amber-800">
                المشاركة في المسابقة عن بُعد ←
            </a>
        </div>
    </div>
</x-guest-layout>
