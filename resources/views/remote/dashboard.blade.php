<x-remote-layout title="سؤال اليوم">
    {{-- ترحيب + الإحصائيات --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-l from-indigo-950 via-slate-900 to-indigo-950 ramadan-pattern-dark text-white p-5 sm:p-6 shadow-lg border border-amber-400/25">
        <svg aria-hidden="true" class="pointer-events-none absolute -left-4 -top-4 w-28 h-28 text-amber-300/10" viewBox="0 0 24 24" fill="currentColor">
            <path d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z"/>
        </svg>
        <div class="relative flex items-start justify-between gap-3">
            <div>
                <div class="text-xs text-amber-300 font-bold">🌙 رمضان كريم، أهلاً بك</div>
                <h1 class="text-xl sm:text-2xl font-extrabold mt-0.5">{{ $contestant->name }}</h1>
                <div class="text-xs text-slate-300 mt-1">ولاية {{ trim($contestant->state?->name ?? '—') }}</div>
            </div>
            <div class="text-left text-[11px] text-amber-200/90 font-semibold">
                {{ now()->locale('ar')->translatedFormat('F Y') }}
            </div>
        </div>

        <div class="grid grid-cols-3 gap-2 mt-5 text-center">
            <div class="rounded-2xl bg-white/10 border border-white/10 py-3">
                <div class="text-2xl font-black text-amber-300">{{ $standing['points'] }}</div>
                <div class="text-[11px] text-slate-300">نقاطي هذا الشهر</div>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/10 py-3">
                <div class="text-2xl font-black">{{ $standing['correct'] }}</div>
                <div class="text-[11px] text-slate-300">إجابات صحيحة</div>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/10 py-3">
                <div class="text-2xl font-black">
                    @if ($standing['rank'])
                        {{ $standing['rank'] }}<span class="text-xs text-slate-400 font-bold"> / {{ $standing['total'] }}</span>
                    @else
                        —
                    @endif
                </div>
                <div class="text-[11px] text-slate-300">ترتيبي</div>
            </div>
        </div>
    </section>

    @if (session('welcome'))
        <div class="rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 text-sm leading-relaxed">
            <strong>تم تسجيلك بنجاح!</strong> للدخول لاحقاً استخدم رقم هاتفك
            <span dir="ltr" class="font-black">{{ $contestant->phone }}</span>
            وكلمة المرور هي رقم هاتفك نفسه. يمكنك
            <a href="{{ route('remote.password.edit') }}" class="underline font-bold">تغيير كلمة المرور</a> متى شئت.
        </div>
    @endif

    {{-- سؤال اليوم --}}
    <section class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-6">
        <div class="flex items-center justify-between gap-2 mb-4">
            <h2 class="text-lg font-extrabold text-slate-900">سؤال اليوم</h2>
            @if ($question)
                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                    مفتوح • {{ $question->points }} نقاط
                </span>
            @endif
        </div>

        @if (!$question)
            <div class="text-center py-8 space-y-2">
                <div class="text-4xl">⏳</div>
                <p class="text-sm font-bold text-slate-700">لا يوجد سؤال مفتوح حالياً</p>
                <p class="text-xs text-slate-500">يُرسل السؤال الجديد بداية كل يوم، تابعنا.</p>
            </div>
        @elseif ($myAnswer)
            <p class="text-base font-bold text-slate-800 leading-relaxed whitespace-pre-line">{{ $question->content }}</p>
            <div class="mt-4 space-y-2">
                @foreach ($question->options() as $letter => $text)
                    <div class="flex items-center gap-3 px-4 py-3 rounded-2xl border {{ $myAnswer->choice === $letter ? 'bg-indigo-50 border-indigo-400 text-indigo-900 font-bold' : 'bg-slate-50 border-slate-200 text-slate-500' }}">
                        <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-black {{ $myAnswer->choice === $letter ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-600' }}">{{ $letter }}</span>
                        <span class="text-sm">{{ $text }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-900 px-4 py-3 text-sm font-semibold">
                ✓ تم استلام إجابتك. تظهر الإجابة الصحيحة والنتيجة عند إغلاق السؤال نهاية اليوم.
            </div>
        @else
            <form method="POST" action="{{ route('remote.answer', $question) }}" x-data="{ choice: '{{ old('choice') }}', sending: false }" @submit="sending = true">
                @csrf
                <p class="text-base font-bold text-slate-800 leading-relaxed whitespace-pre-line">{{ $question->content }}</p>

                <div class="mt-4 space-y-2">
                    @foreach ($question->options() as $letter => $text)
                        <label class="flex items-center gap-3 px-4 py-3 rounded-2xl border cursor-pointer transition"
                            :class="choice === '{{ $letter }}' ? 'bg-indigo-50 border-indigo-500 ring-2 ring-indigo-500/20' : 'bg-white border-slate-200 hover:border-indigo-300'">
                            <input type="radio" name="choice" value="{{ $letter }}" x-model="choice" class="sr-only">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-black"
                                :class="choice === '{{ $letter }}' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600'">{{ $letter }}</span>
                            <span class="text-sm font-semibold text-slate-800">{{ $text }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('choice')" class="mt-2" />

                <p class="text-[11px] text-slate-500 mt-3">تنبيه: يُسمح بإجابة واحدة فقط ولا يمكن تعديلها بعد الإرسال. الإجابة الأسرع تتقدّم عند تساوي النقاط.</p>

                <x-primary-button class="w-full mt-3 py-3 text-base" x-bind:disabled="!choice || sending"
                    @click="if (!confirm('تأكيد إرسال الإجابة؟ لا يمكن تعديلها بعد الإرسال.')) $event.preventDefault()">
                    إرسال الإجابة
                </x-primary-button>
            </form>
        @endif
    </section>

    {{-- نتيجة آخر سؤال --}}
    @if ($lastClosed)
        <section class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-6">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-lg font-extrabold text-slate-900">نتيجة آخر سؤال</h2>
                <span class="text-[11px] text-slate-500">{{ $lastClosed->opened_at?->format('Y-m-d') }}</span>
            </div>

            <p class="text-sm font-bold text-slate-800 leading-relaxed whitespace-pre-line">{{ $lastClosed->content }}</p>

            <div class="mt-3 space-y-2">
                @foreach ($lastClosed->options() as $letter => $text)
                    @php
                        $isCorrect = $letter === $lastClosed->ans;
                        $isMine = $lastClosedAnswer && $lastClosedAnswer->choice === $letter;
                    @endphp
                    <div class="flex items-center gap-3 px-4 py-2.5 rounded-2xl border text-sm
                        {{ $isCorrect ? 'bg-emerald-50 border-emerald-400 text-emerald-900 font-bold' : ($isMine ? 'bg-rose-50 border-rose-300 text-rose-900' : 'bg-slate-50 border-slate-200 text-slate-500') }}">
                        <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-black {{ $isCorrect ? 'bg-emerald-600 text-white' : ($isMine ? 'bg-rose-500 text-white' : 'bg-slate-200 text-slate-600') }}">{{ $letter }}</span>
                        <span class="flex-1">{{ $text }}</span>
                        @if ($isMine)
                            <span class="text-[11px] font-bold">إجابتك</span>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-3 text-sm font-bold">
                @if (!$lastClosedAnswer)
                    <span class="text-slate-500">لم تشارك في هذا السؤال.</span>
                @elseif ($lastClosedAnswer->is_correct)
                    <span class="text-emerald-700">🎉 إجابة صحيحة! حصلت على {{ $lastClosedAnswer->points }} نقاط.</span>
                @else
                    <span class="text-rose-700">إجابة غير صحيحة، حظاً أوفر في سؤال اليوم.</span>
                @endif
            </div>

            @if ($lastClosed->explanation)
                <div class="mt-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 text-xs leading-relaxed whitespace-pre-line"><strong>معلومة:</strong> {{ $lastClosed->explanation }}</div>
            @endif
        </section>
    @endif

    {{-- سجل الشهر --}}
    @if ($history->isNotEmpty())
        <section class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-6">
            <h2 class="text-lg font-extrabold text-slate-900 mb-3">سجل مشاركاتي هذا الشهر</h2>
            <div class="divide-y divide-slate-100">
                @foreach ($history as $item)
                    @php $ans = $myHistoryAnswers->get($item->id); @endphp
                    <div class="py-2.5 flex items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <div class="text-[11px] text-slate-400">{{ $item->opened_at?->format('Y-m-d') }}</div>
                            <div class="truncate font-semibold text-slate-700">{{ $item->content }}</div>
                        </div>
                        <div class="shrink-0 text-xs font-bold">
                            @if (!$ans)
                                <span class="px-2 py-1 rounded-lg bg-slate-100 text-slate-500">لم تشارك</span>
                            @elseif ($ans->is_correct)
                                <span class="px-2 py-1 rounded-lg bg-emerald-100 text-emerald-800">+{{ $ans->points }}</span>
                            @else
                                <span class="px-2 py-1 rounded-lg bg-rose-100 text-rose-700">خطأ</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</x-remote-layout>
