<x-admin-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">المسابقة عن بُعد — المتسابقون</h1>
            <p class="text-xs text-slate-500 mt-1">إجمالي المسجلين: {{ $contestants->total() }}</p>
        </div>

        @include('admin.remote._nav')

        @if (auth()->id() === 1 || auth()->user()?->app === 'super-admin')
            <div class="bg-rose-50/70 border border-rose-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="text-sm font-extrabold text-rose-950">إدارة البيانات (صلاحية الإدارة العليا فقط)</div>
                    <p class="text-xs text-rose-700 mt-0.5">تُطبّق هذه الإجراءات على المتسابقين والإجابات فقط، ولن يتم حذف أي سؤال من بنك الأسئلة.</p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <form method="POST" action="{{ route('admin.remote.contestants.reset_scores') }}"
                        onsubmit="return confirm('هل أنت متأكد من تصفير جميع الإجابات والنقاط؟ سيبقى المتسابقون والأسئلة دون حذف.')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-extrabold shadow-sm transition">
                            ↺ تصفير النقاط والإجابات
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.remote.contestants.destroy_all') }}"
                        onsubmit="return confirm('تحذير: سيتم حذف جميع المتسابقين وإجاباتهم نهائياً مع الإبقاء على الأسئلة. هل تريد المتابعة؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition">
                            🗑 حذف جميع المتسابقين
                        </button>
                    </form>
                </div>
            </div>
        @endif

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
