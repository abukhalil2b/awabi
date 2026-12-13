@php
    $statusLabels = ['draft' => 'مسودة', 'open' => 'مفتوح الآن', 'closed' => 'مغلق'];
    $statusClasses = ['draft' => 'bg-slate-100 text-slate-700', 'open' => 'bg-emerald-100 text-emerald-800', 'closed' => 'bg-indigo-100 text-indigo-800'];
@endphp
<x-admin-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">المسابقة عن بُعد — الأسئلة اليومية</h1>
                <p class="text-xs text-slate-500 mt-1">أرسل السؤال بداية اليوم، وأغلقه يدوياً نهاية اليوم لاحتساب النقاط وإظهار النتيجة.</p>
            </div>
            <a href="{{ route('admin.remote.questions.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm">
                + سؤال جديد
            </a>
        </div>

        @include('admin.remote._nav')

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">المتسابقون</div>
                <div class="text-3xl font-black text-indigo-700 mt-1">{{ $stats['contestants'] }}</div>
                <div class="text-xs text-slate-500 mt-1">سجّل اليوم: {{ $stats['today_registered'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">إجابات السؤال الحالي</div>
                <div class="text-3xl font-black text-emerald-600 mt-1">{{ $current?->answers_count ?? '—' }}</div>
                <div class="text-xs text-slate-500 mt-1">{{ $current ? 'منذ ' . $current->opened_at->diffForHumans(null, true) : 'لا يوجد سؤال مفتوح' }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">مسودات جاهزة</div>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $stats['drafts'] }}</div>
                <div class="text-xs text-slate-500 mt-1">أسئلة بانتظار الإرسال</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">أسئلة هذا الشهر</div>
                <div class="text-3xl font-black text-amber-600 mt-1">{{ $stats['closed_month'] }}</div>
                <div class="text-xs text-slate-500 mt-1">مغلقة ومحتسبة</div>
            </div>
        </div>

        @if ($current)
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="min-w-0">
                    <div class="text-xs font-bold text-emerald-700">السؤال المفتوح الآن (أُرسل {{ $current->opened_at->format('Y-m-d H:i') }})</div>
                    <div class="text-base font-extrabold text-slate-900 mt-1 line-clamp-2">{{ $current->content }}</div>
                    <div class="text-xs text-slate-600 mt-1">عدد الإجابات: <span class="font-bold">{{ $current->answers_count }}</span> • الإجابة الصحيحة: <span class="font-bold">{{ $current->ans }}</span></div>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <a href="{{ route('admin.remote.questions.show', $current) }}" class="px-4 py-2 rounded-xl bg-white border border-emerald-300 text-emerald-800 hover:bg-emerald-100 text-xs font-bold">التفاصيل</a>
                    <form method="POST" action="{{ route('admin.remote.questions.close', $current) }}" onsubmit="return confirm('إغلاق السؤال الآن؟ سيتم احتساب النقاط وإظهار النتيجة للمتسابقين ولن يُقبل أي إجابة بعدها.')">
                        @csrf
                        <button class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">إغلاق وإظهار النتيجة</button>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-sm font-semibold text-amber-900">
                لا يوجد سؤال مفتوح الآن — اختر مسودة واضغط «إرسال للمتسابقين».
            </div>
        @endif

        <div class="flex flex-wrap gap-2 text-xs">
            @foreach (['' => 'الكل', 'draft' => 'المسودات', 'open' => 'المفتوح', 'closed' => 'المغلقة'] as $key => $label)
                <a href="{{ route('admin.remote.questions.index', $key ? ['status' => $key] : []) }}"
                    class="px-3 py-1.5 rounded-lg font-bold {{ ($status ?? '') === $key ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs">
                    <tr>
                        <th class="px-4 py-3 text-right">#</th>
                        <th class="px-4 py-3 text-right">السؤال</th>
                        <th class="px-4 py-3 text-right">الحالة</th>
                        <th class="px-4 py-3 text-right">النقاط</th>
                        <th class="px-4 py-3 text-right">الإجابات</th>
                        <th class="px-4 py-3 text-right">التاريخ</th>
                        <th class="px-4 py-3 text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($questions as $q)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 text-slate-400">{{ $q->id }}</td>
                            <td class="px-4 py-3 max-w-md">
                                <a href="{{ route('admin.remote.questions.show', $q) }}" class="font-semibold text-slate-800 hover:text-indigo-700 line-clamp-2">{{ $q->content }}</a>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $statusClasses[$q->status] ?? '' }}">{{ $statusLabels[$q->status] ?? $q->status }}</span>
                            </td>
                            <td class="px-4 py-3 font-bold">{{ $q->points }}</td>
                            <td class="px-4 py-3">{{ $q->answers_count }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $q->opened_at?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5 justify-end">
                                    @if ($q->isDraft())
                                        <form method="POST" action="{{ route('admin.remote.questions.open', $q) }}" onsubmit="return confirm('إرسال هذا السؤال للمتسابقين الآن؟')">
                                            @csrf
                                            <button class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold whitespace-nowrap">إرسال للمتسابقين</button>
                                        </form>
                                        <a href="{{ route('admin.remote.questions.edit', $q) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">تعديل</a>
                                        <form method="POST" action="{{ route('admin.remote.questions.destroy', $q) }}" onsubmit="return confirm('حذف المسودة؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">حذف</button>
                                        </form>
                                    @else
                                        <a href="{{ route('admin.remote.questions.show', $q) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">النتائج</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">لا توجد أسئلة بعد — اضغط «+ سؤال جديد».</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $questions->links() }}
    </div>
</x-admin-layout>
