<x-admin-layout>
    <div class="max-w-xl mx-auto space-y-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">بيانات دخول حساب الإدارة</h1>
                <p class="text-xs text-slate-500 mt-1">يمكنك من هنا تغيير الاسم، رقم أو اسم المستخدم للدخول، وكلمة المرور.</p>
            </div>
            <a href="{{ $user->app === 'remote-admin' ? route('admin.remote.questions.index') : route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                ← الرئيسية
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-bold">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.account.update') }}" x-data="{ showCurrent: false, showNew: false }"
            class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-7 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" :value="'اسم الحساب المعروض'" class="mb-1.5 font-bold text-slate-700" />
                <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="phone" :value="'رقم أو اسم المستخدم لتسجيل الدخول'" class="mb-1.5 font-bold text-slate-700" />
                <x-text-input id="phone" name="phone" type="text" dir="ltr" class="text-right" :value="old('phone', $user->phone)" required autocomplete="username" />
                <p class="text-[11px] text-slate-500 mt-1">هذا هو المعرّف الذي تدخل به في صفحة <code class="font-bold text-slate-700">/login</code> (يمكن أن يكون رقماً أو اسم مستخدم).</p>
                <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-4">
                <div>
                    <x-input-label for="password" :value="'كلمة المرور الجديدة (اتركها فارغة إن لم ترغب بتغييرها)'" class="mb-1.5 font-bold text-slate-700" />
                    <div class="relative">
                        <x-text-input id="password" name="password" x-bind:type="showNew ? 'text' : 'password'" class="pl-16" placeholder="6 أحرف أو أرقام على الأقل" autocomplete="new-password" />
                        <button type="button" @click="showNew = !showNew"
                            class="absolute inset-y-0 left-0 px-3.5 text-xs font-semibold text-indigo-600 hover:text-indigo-800"
                            x-text="showNew ? 'إخفاء' : 'إظهار'"></button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" :value="'تأكيد كلمة المرور الجديدة'" class="mb-1.5 font-bold text-slate-700" />
                    <x-text-input id="password_confirmation" name="password_confirmation" x-bind:type="showNew ? 'text' : 'password'" autocomplete="new-password" />
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <x-input-label for="current_password" :value="'كلمة المرور الحالية (مطلوبة لتأكيد التعديل)'" class="mb-1.5 font-bold text-slate-700" />
                <div class="relative">
                    <x-text-input id="current_password" name="current_password" x-bind:type="showCurrent ? 'text' : 'password'" class="pl-16" required autocomplete="current-password" />
                    <button type="button" @click="showCurrent = !showCurrent"
                        class="absolute inset-y-0 left-0 px-3.5 text-xs font-semibold text-indigo-600 hover:text-indigo-800"
                        x-text="showCurrent ? 'إخفاء' : 'إظهار'"></button>
                </div>
                <x-input-error :messages="$errors->get('current_password')" class="mt-1.5" />
            </div>

            <x-primary-button class="w-full py-3 text-base">
                حفظ بيانات الدخول الجديدة
            </x-primary-button>
        </form>
    </div>
</x-admin-layout>
