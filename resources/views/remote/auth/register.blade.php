<x-remote-layout title="تسجيل متسابق جديد" :narrow="true">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-7 space-y-5" x-data="{ showPolicy: false }">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">تسجيل متسابق جديد</h1>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                سؤال جديد كل يوم، والنتيجة تُعلن نهاية اليوم. أصحاب أعلى النقاط في نهاية الشهر هم الفائزون.
            </p>
        </div>

        <form method="POST" action="{{ route('remote.register.store') }}" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="name" :value="'الاسم'" class="mb-1.5 font-bold text-slate-700" />
                <x-text-input id="name" name="name" type="text" :value="old('name')" placeholder="الاسم الثلاثي" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="phone" :value="'رقم الهاتف'" class="mb-1.5 font-bold text-slate-700" />
                <x-text-input id="phone" name="phone" type="tel" inputmode="numeric" dir="ltr" class="text-right" :value="old('phone')" placeholder="9XXXXXXX" required autocomplete="tel" />
                <p class="text-[11px] text-slate-500 mt-1">للتواصل معك في حال الفوز. سيكون رقم هاتفك هو كلمة المرور الافتراضية.</p>
                <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="state_id" :value="'الولاية'" class="mb-1.5 font-bold text-slate-700" />
                <select id="state_id" name="state_id" required
                    class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500">
                    <option value="">— اختر ولايتك —</option>
                    @foreach ($states as $state)
                        <option value="{{ $state->id }}" @selected(old('state_id') == $state->id)>{{ trim($state->name) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('state_id')" class="mt-1.5" />
            </div>

            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-extrabold text-slate-800">سياسة جمع وحفظ البيانات</span>
                    <button type="button" @click="showPolicy = !showPolicy" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 underline">
                        <span x-text="showPolicy ? 'إخفاء التفاصيل' : 'قراءة السياسة كاملة'"></span>
                    </button>
                </div>

                @include('remote._policy')

                <label class="flex items-start gap-3 cursor-pointer pt-1">
                    <input type="checkbox" name="agreed_terms" value="1" @checked(old('agreed_terms')) required
                        class="mt-0.5 w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 shrink-0">
                    <span class="text-xs sm:text-sm font-semibold text-slate-700 leading-relaxed">
                        أوافق على شروط المسابقة و<button type="button" @click="showPolicy = true" class="text-indigo-600 underline font-bold">سياسة جمع وحفظ البيانات</button>.
                    </span>
                </label>
                <x-input-error :messages="$errors->get('agreed_terms')" class="mt-1" />
            </div>

            <x-primary-button class="w-full py-3 text-base">
                التسجيل والدخول للمسابقة
            </x-primary-button>
        </form>

        <div class="pt-4 border-t border-slate-100 text-center text-xs">
            <span class="text-slate-500">لديك حساب؟</span>
            <a href="{{ route('remote.login') }}" class="font-bold text-indigo-600 hover:text-indigo-800 mr-1">تسجيل الدخول</a>
        </div>
    </div>
</x-remote-layout>
