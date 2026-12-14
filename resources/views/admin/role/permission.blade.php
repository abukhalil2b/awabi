<x-admin-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">صلاحيات الدور: {{ $role->title }}</h1>
                <p class="text-xs text-slate-500 mt-1">حدد الصلاحيات المطلوبة ثم اضغط حفظ</p>
            </div>
            <a href="{{ route('admin.role.index') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">
                ← العودة للأدوار
            </a>
        </div>

        <form action="{{ route('admin.role_permission.store', ['role' => $role->id]) }}" method="post" class="space-y-5">
            @csrf

            @php
                $groups = [
                    'إدارة المسابقة عن بُعد' => $remotePermissions,
                    'إدارة المشاركين' => $attendanceUsers,
                    'إدارة الجولات' => $attendanceRoundplays,
                    'ربط المشاركين بالجولات' => $attendanceUserRoundplays,
                    'إدارة التصنيفات' => $attendanceCates,
                    'إدارة الأسئلة' => $attendanceQuestions,
                ];
            @endphp

            @foreach($groups as $label => $permissions)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                    <h2 class="text-sm font-extrabold text-indigo-800 mb-3 pb-2 border-b border-slate-100">{{ $label }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($permissions as $permission)
                            <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer text-sm">
                                <input type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" name="permissionIds[]" value="{{ $permission->id }}" @checked($role->hasPermission($permission->id))>
                                <span class="font-medium text-slate-700">{{ $permission->title }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="flex justify-end">
                <x-primary-button type="submit" class="px-8">حفظ الصلاحيات</x-primary-button>
            </div>
        </form>
    </div>
</x-admin-layout>
