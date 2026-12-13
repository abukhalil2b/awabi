@php
    $total = max(1, (int) $question->answers_count);
    $statusLabels = ['draft' => 'مسودة', 'open' => 'مفتوح الآن', 'closed' => 'مغلق'];
@endphp
<x-admin-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">سؤال #{{ $question->id }} — {{ $statusLabels[$question->status] ?? '' }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    أُرسل: {{ $question->opened_at?->format('Y-m-d H:i') ?? '—' }} •
                    أُغلق: {{ $question->closed_at?->format('Y-m-d H:i') ?? '—' }} •
                    النقاط: {{ $question->points }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if ($question->isOpen())
                    <form method="POST" action="{{ route('admin.remote.questions.close', $question) }}" onsubmit="return confirm('إغلاق السؤال الآن؟ سيتم احتساب النقاط وإظهار النتيجة للمتسابقين.')">
                        @csrf
                        <button class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">إغلاق وإظهار النتيجة</button>
                    </form>
                @elseif ($question->isDraft())
                    <form method="POST" action="{{ route('admin.remote.questions.open', $question) }}" onsubmit="return confirm('إرسال هذا السؤال للمتسابقين الآن؟')">
                        @csrf
                        <button class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">إرسال للمتسابقين</button>
                    </form>
                    <a href="{{ route('admin.remote.questions.edit', $question) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">تعديل</a>
                @endif
                <a href="{{ route('admin.remote.questions.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">← الأسئلة</a>
            </div>
        </div>

        @include('admin.remote._nav')

        <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <p class="text-lg font-bold text-slate-900 whitespace-pre-line">{{ $question->content }}</p>

            <div class="space-y-2">
                @foreach ($question->options() as $letter => $text)
                    @php
                        $count = (int) ($distribution[$letter] ?? 0);
                        $pct = round($count * 100 / $total);
                        $isCorrect = $letter === $question->ans;
                    @endphp
                    <div class="relative overflow-hidden rounded-xl border {{ $isCorrect ? 'border-emerald-400' : 'border-slate-200' }}">
                        <div class="absolute inset-y-0 right-0 {{ $isCorrect ? 'bg-emerald-100' : 'bg-slate-100' }}" style="width: {{ $pct }}%"></div>
                        <div class="relative flex items-center gap-3 px-4 py-2.5 text-sm">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-black {{ $isCorrect ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">{{ $letter }}</span>
                            <span class="flex-1 font-semibold {{ $isCorrect ? 'text-emerald-900' : 'text-slate-700' }}">{{ $text }}</span>
                            <span class="text-xs font-bold text-slate-600">{{ $count }} ({{ $pct }}%)</span>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($question->explanation)
                <div class="rounded-xl bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 text-xs whitespace-pre-line"><strong>المعلومة الإثرائية:</strong> {{ $question->explanation }}</div>
            @endif

            <div class="text-xs text-slate-500">إجمالي الإجابات: <span class="font-bold text-slate-800">{{ $question->answers_count }}</span></div>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs">
                    <tr>
                        <th class="px-4 py-3 text-right">#</th>
                        <th class="px-4 py-3 text-right">المتسابق</th>
                        <th class="px-4 py-3 text-right">الهاتف</th>
                        <th class="px-4 py-3 text-right">الولاية</th>
                        <th class="px-4 py-3 text-right">الإجابة</th>
                        <th class="px-4 py-3 text-right">زمن الاستجابة</th>
                        <th class="px-4 py-3 text-right">النتيجة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($answers as $i => $answer)
                        <tr>
                            <td class="px-4 py-2.5 text-slate-400">{{ $answers->firstItem() + $i }}</td>
                            <td class="px-4 py-2.5 font-semibold">{{ $answer->contestant?->name }}</td>
                            <td class="px-4 py-2.5" dir="ltr">{{ $answer->contestant?->phone }}</td>
                            <td class="px-4 py-2.5 text-xs">{{ trim($answer->contestant?->state?->name ?? '—') }}</td>
                            <td class="px-4 py-2.5 font-black">{{ $answer->choice }}</td>
                            <td class="px-4 py-2.5 text-xs text-slate-500">{{ gmdate('H:i:s', $answer->response_seconds) }}</td>
                            <td class="px-4 py-2.5">
                                @if (is_null($answer->is_correct))
                                    <span class="text-xs text-slate-400">بانتظار الإغلاق</span>
                                @elseif ($answer->is_correct)
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">صحيحة +{{ $answer->points }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[11px] font-bold">خطأ</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">لا توجد إجابات بعد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        {{ $answers->links() }}
    </div>
</x-admin-layout>
