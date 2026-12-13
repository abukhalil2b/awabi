<x-admin-layout>
    <div class="max-w-xl mx-auto space-y-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-extrabold text-slate-900">ملف المشارك</h1>
            <a href="{{ route('admin.attendance.user.create') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">← العودة للمشاركين</a>
        </div>

        @if (session('status'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-bold">{{ session('status') }}</div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5">
            <div class="flex flex-wrap gap-3 text-sm">
                <div class="bg-slate-100 px-3 py-1.5 rounded-lg">رقم المستخدم: <span class="font-extrabold text-slate-900">{{ $user->phone }}</span></div>
                <div class="bg-indigo-50 text-indigo-800 px-3 py-1.5 rounded-lg">كلمة المرور: <span class="font-extrabold">{{ $user->plain_password }}</span></div>
            </div>

            <form method="POST" action="{{ route('admin.attendance.user.update', $user->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" :value="'الاسم'" class="mb-1.5 font-bold" />
                    <x-text-input id="name" name="name" :value="old('name', $user->name)" placeholder="اسم المشارك" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="password" :value="'كلمة المرور الجديدة (اختياري)'" class="mb-1.5 font-bold" />
                    <x-text-input id="password" name="password" placeholder="اتركها فارغة إن لم ترغب بتغييرها" autocomplete="off" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <x-primary-button class="w-full">حفظ التحديث</x-primary-button>
            </form>

            <form method="POST" action="{{ route('admin.attendance.user.destroy', $user->id) }}" class="pt-4 border-t border-slate-100"
                onsubmit="return confirm('حذف هذا الحساب نهائياً؟ لن يتمكن المتسابق من الدخول بعدها.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-sm font-bold">
                    حذف الحساب
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>
