<x-admin-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">الأدوار والصلاحيات</h1>
            <p class="text-xs text-slate-500 mt-1">اختر دوراً لتعديل الصلاحيات الممنوحة له</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($roles as $role)
                <a href="{{ route('admin.role_permission', $role->id) }}" class="group bg-white rounded-2xl border border-slate-200/80 hover:border-indigo-400 p-5 shadow-sm hover:shadow transition flex items-center justify-between">
                    <div>
                        <div class="font-extrabold text-slate-900 group-hover:text-indigo-700">{{ $role->title }}</div>
                        <div class="text-xs text-slate-500 mt-1">إدارة صلاحيات هذا الدور</div>
                    </div>
                    <span class="px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-bold">تعديل ←</span>
                </a>
            @endforeach
        </div>
    </div>
</x-admin-layout>
