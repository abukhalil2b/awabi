<x-remote-layout title="تسجيل الدخول" :narrow="true">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-7 space-y-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">تسجيل الدخول</h1>
            <p class="text-xs text-slate-500 mt-1">أدخل رقم هاتفك وكلمة المرور (كلمة المرور الافتراضية هي رقم هاتفك).</p>
        </div>

        <form method="POST" action="{{ route('remote.login.store') }}" class="space-y-4" x-data="{ showPassword: false }">
            @csrf

            <div>
                <x-input-label for="phone" :value="'رقم الهاتف'" class="mb-1.5 font-bold text-slate-700" />
                <x-text-input id="phone" name="phone" type="tel" inputmode="numeric" dir="ltr" class="text-right" :value="old('phone')" placeholder="9XXXXXXX" required autofocus autocomplete="tel" />
                <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="password" :value="'كلمة المرور'" class="mb-1.5 font-bold text-slate-700" />
                <div class="relative">
                    <x-text-input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'" class="pl-16" required autocomplete="current-password" />
                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute inset-y-0 left-0 px-3.5 text-xs font-semibold text-indigo-600 hover:text-indigo-800"
                        x-text="showPassword ? 'إخفاء' : 'إظهار'"></button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <x-primary-button class="w-full py-3 text-base">
                دخول
            </x-primary-button>
        </form>

        <div class="pt-4 border-t border-slate-100 text-center text-xs space-y-2">
            <div>
                <span class="text-slate-600">متسابق جديد؟</span>
                <a href="{{ route('remote.register') }}" class="font-bold text-indigo-700 hover:text-indigo-900 mr-1">سجّل الآن</a>
            </div>
            <div>
                <a href="{{ route('login') }}" class="text-slate-500 hover:text-slate-800 font-semibold">
                    دخول الإدارة والمسابقة الحضورية ←
                </a>
            </div>
        </div>
    </div>
</x-remote-layout>
