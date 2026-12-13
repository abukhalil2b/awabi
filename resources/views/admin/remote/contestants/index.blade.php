<x-admin-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">المسابقة عن بُعد — المتسابقون</h1>
            <p class="text-xs text-slate-500 mt-1">إجمالي المسجلين: {{ $contestants->total() }}</p>
        </div>

        @include('admin.remote._nav')

        <form method="GET" class="flex flex-wrap gap-2 items-end bg-white rounded-2xl border border-slate-200/80 p-4">
            <div class="flex-1 min-w-[200px]">
                <x-input-label for="q" :value="'بحث بالاسم أو الهاتف'" class="mb-1 text-xs font-bold" />
                <x-text-input id="q" name="q" :value="$search" placeholder="الاسم أو رقم الهاتف" />
            </div>
            <div class="min-w-[180px]">
                <x-input-label for="state_id" :value="'الولاية'" class="mb-1 text-xs font-bold" />
                <select id="state_id" name="state_id" class="block w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl">
                    <option value="">كل الولايات</option>
                    @foreach ($states as $state)
                        <option value="{{ $state->id }}" @selected($stateId == $state->id)>{{ trim($state->name) }}</option>
                    @endforeach
                </select>
            </div>
            <x-primary-button>بحث</x-primary-button>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs">
                    <tr>
                        <th class="px-4 py-3 text-right">#</th>
                        <th class="px-4 py-3 text-right">الاسم</th>
                        <th class="px-4 py-3 text-right">الهاتف</th>
                        <th class="px-4 py-3 text-right">الولاية</th>
                        <th class="px-4 py-3 text-right">المشاركات</th>
                        <th class="px-4 py-3 text-right">مجموع النقاط</th>
                        <th class="px-4 py-3 text-right">تاريخ التسجيل</th>
                        <th class="px-4 py-3 text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($contestants as $c)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-2.5 text-slate-400">{{ $c->id }}</td>
                            <td class="px-4 py-2.5 font-semibold">{{ $c->name }}</td>
                            <td class="px-4 py-2.5" dir="ltr">{{ $c->phone }}</td>
                            <td class="px-4 py-2.5 text-xs">{{ trim($c->state?->name ?? '—') }}</td>
                            <td class="px-4 py-2.5">{{ $c->answers_count }}</td>
                            <td class="px-4 py-2.5 font-bold">{{ (int) $c->total_points }}</td>
                            <td class="px-4 py-2.5 text-xs text-slate-500 whitespace-nowrap">{{ $c->created_at?->format('Y-m-d') }}</td>
                            <td class="px-4 py-2.5">
                                <div class="flex gap-1.5 justify-end">
                                    <form method="POST" action="{{ route('admin.remote.contestants.reset_password', $c) }}" onsubmit="return confirm('إعادة كلمة المرور إلى رقم الهاتف؟')">
                                        @csrf
                                        <button class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold whitespace-nowrap">إعادة كلمة المرور</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.remote.contestants.destroy', $c) }}" onsubmit="return confirm('حذف المتسابق وجميع إجاباته نهائياً؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-500">لا يوجد متسابقون.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $contestants->links() }}
    </div>
</x-admin-layout>
