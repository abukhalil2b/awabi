<x-admin-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">الترتيب الشهري — {{ $start->locale('ar')->translatedFormat('F Y') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    الأسئلة المحتسبة: {{ $questionsCount }} • المشاركون في الشهر: {{ $board->count() }}
                    — الترتيب حسب: النقاط ثم عدد الإجابات الصحيحة (تساوي النتائج يُحسم بالقرعة).
                </p>
            </div>
            <div class="flex flex-wrap gap-2 print:hidden">
                <a href="{{ route('admin.remote.raffle', request()->only('month', 'state_id')) }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-extrabold shadow-sm">🎲 نظام القرعة (10 فائزين)</a>
                <a href="{{ route('admin.remote.leaderboard.export', request()->query()) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">تصدير Excel (CSV)</a>
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">طباعة</button>
            </div>
        </div>

        @include('admin.remote._nav')

        @if ($openInMonth)
            <div class="rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 text-sm font-semibold print:hidden">
                تنبيه: يوجد سؤال مفتوح في هذا الشهر ولم يُحتسب بعد. أغلقه قبل اعتماد الفائزين.
            </div>
        @endif

        <form method="GET" class="flex flex-wrap gap-2 items-end bg-white rounded-2xl border border-slate-200/80 p-4 print:hidden">
            <div>
                <x-input-label for="month" :value="'الشهر'" class="mb-1 text-xs font-bold" />
                <x-text-input id="month" name="month" type="month" :value="$month" />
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
            <div>
                <x-input-label for="limit" :value="'عدد الأوائل'" class="mb-1 text-xs font-bold" />
                <select id="limit" name="limit" class="block w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-xl">
                    @foreach ([3 => 'أول 3', 10 => 'أول 10', 20 => 'أول 20', 50 => 'أول 50', 100 => 'أول 100', 0 => 'الكل'] as $value => $label)
                        <option value="{{ $value }}" @selected($limit === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <x-primary-button>عرض</x-primary-button>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs">
                    <tr>
                        <th class="px-4 py-3 text-right">الترتيب</th>
                        <th class="px-4 py-3 text-right">الاسم</th>
                        <th class="px-4 py-3 text-right">الهاتف</th>
                        <th class="px-4 py-3 text-right">الولاية</th>
                        <th class="px-4 py-3 text-right">النقاط</th>
                        <th class="px-4 py-3 text-right">صحيحة / مشاركات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rows as $row)
                        <tr class="{{ $row->rank <= 3 ? 'bg-amber-50/60' : '' }}">
                            <td class="px-4 py-2.5 font-black">
                                {{ ['1' => '🥇', '2' => '🥈', '3' => '🥉'][$row->rank] ?? '' }} {{ $row->rank }}
                            </td>
                            <td class="px-4 py-2.5 font-semibold">{{ $row->name }}</td>
                            <td class="px-4 py-2.5" dir="ltr">{{ $row->phone }}</td>
                            <td class="px-4 py-2.5 text-xs">{{ trim((string) $row->state_name) ?: '—' }}</td>
                            <td class="px-4 py-2.5 font-black text-indigo-700">{{ $row->total_points }}</td>
                            <td class="px-4 py-2.5">{{ $row->correct_count }} / {{ $row->answered_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">لا توجد نتائج محتسبة في هذا الشهر.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
