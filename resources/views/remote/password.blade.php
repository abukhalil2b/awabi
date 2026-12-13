<x-remote-layout title="تغيير كلمة المرور" :narrow="true">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-7 space-y-5">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">تغيير كلمة المرور</h1>
            <p class="text-xs text-slate-500 mt-1">
                هذه الخطوة اختيارية.
                @unless ($contestant->password_changed)
                    كلمة مرورك الحالية هي رقم هاتفك.
                @endunless
            </p>
        </div>

        <form method="POST" action="{{ route('remote.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="current_password" :value="'كلمة المرور الحالية'" class="mb-1.5 font-bold text-slate-700" />
                <x-text-input id="current_password" name="current_password" type="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('current_password')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="password" :value="'كلمة المرور الجديدة'" class="mb-1.5 font-bold text-slate-700" />
                <x-text-input id="password" name="password" type="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="'تأكيد كلمة المرور الجديدة'" class="mb-1.5 font-bold text-slate-700" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" />
            </div>

            <div class="flex gap-2">
                <x-primary-button class="flex-1 py-3">حفظ</x-primary-button>
                <a href="{{ route('remote.home') }}" class="flex-1 inline-flex items-center justify-center py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                    رجوع
                </a>
            </div>
        </form>
    </div>
</x-remote-layout>
