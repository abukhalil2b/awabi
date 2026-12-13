<x-admin-layout>
    <div class="max-w-xl mx-auto">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-xl font-extrabold text-slate-900">ملف المشارك</h1>
            <a href="{{ route('admin.attendance.user.create') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">← العودة للمشاركين</a>
        </div>

        <div
            x-data="adminAttendanceUserUpdate"
            x-init="user = {{ $user }}; updateUrl = '{{ route('api.admin.attendance.user.update') }}'"
            class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5"
        >
            <div x-cloak x-show="!show" class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-slate-500">اسم المشارك</div>
                    <div class="text-xl font-extrabold text-slate-900 mt-1" x-text="user?.name || 'غير مسمى'"></div>
                </div>
                <x-primary-button type="button" @click="show = true">تعديل البيانات</x-primary-button>
            </div>

            <div x-cloak x-show="show" class="space-y-4">
                <div>
                    <x-input-label :value="'الاسم'" class="mb-1.5 font-bold" />
                    <x-text-input x-model="user.name" placeholder="اسم المشارك" />
                </div>

                <div>
                    <x-input-label :value="'كلمة المرور الجديدة (اختياري)'" class="mb-1.5 font-bold" />
                    <x-text-input x-model="user.password" placeholder="اتركها فارغة إن لم ترغب بتغييرها" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <div x-show="loading" class="loader w-8 h-8"></div>
                    <x-primary-button type="button" x-show="!loading" @click="update" class="flex-1">
                        حفظ التحديث
                    </x-primary-button>
                    <x-secondary-button type="button" x-show="!loading" @click="show = false">
                        إلغاء
                    </x-secondary-button>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
