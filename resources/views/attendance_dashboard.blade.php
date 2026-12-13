<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مسابقة المثقف الأول</title>
    @include('layouts._meta_og')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 ramadan-pattern-light text-slate-900 select-none">
    <!-- Compact Flat Header (Zero-Scroll Preserved + Ramadan Accent) -->
    <header class="h-11 bg-slate-900 ramadan-pattern-dark border-b border-amber-400/40 text-white px-4 flex items-center justify-between gap-2">
        <div class="font-bold text-xs sm:text-sm truncate flex items-center gap-1.5">
            <span class="text-amber-300" aria-hidden="true">🌙</span>
            <span class="truncate">{{ Auth::user()->name }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
            @csrf
            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-xs font-bold">
                خروج
            </button>
        </form>
    </header>

    <!-- Compact Mobile Container (All 4 Options Fit Without Scroll + Wide 36px Safe Spacing) -->
    <main class="max-w-lg w-full mx-auto px-3 py-3 space-y-5">
        @if (isset($question))
            <!-- Question Box -->
            <div class="rounded-xl bg-indigo-950 ramadan-pattern-dark border border-amber-400/35 text-white px-4 py-3 text-center">
                <div class="text-base font-extrabold leading-snug">
                    {{ $question->content }}
                </div>
            </div>

            @if (isset($answer))
                <div class="bg-white rounded-xl border-2 border-emerald-500 p-5 text-center space-y-3">
                    <div class="w-11 h-11 mx-auto rounded-full bg-emerald-600 text-white text-xl font-black flex items-center justify-center">✓</div>
                    <div class="text-xs font-bold text-slate-600">تم حفظ إجابتك</div>
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-slate-100 border border-slate-300">
                        <span class="w-8 h-8 rounded-lg bg-indigo-700 text-white font-black text-base flex items-center justify-center">{{ $answer->ans }}</span>
                        <span class="text-base font-extrabold text-slate-900">{{ $question->{$answer->ans} ?? '' }}</span>
                    </div>
                </div>

                <button
                    type="button"
                    onclick="location.reload()"
                    class="w-full py-3.5 rounded-xl bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-base"
                >
                    اذهب للسؤال التالي
                </button>
            @else
                <!-- 4 Compact Option Buttons with Wide 36px Gap to Prevent Accidental Taps -->
                <div
                    x-data="fastAnswer({
                        url: '{{ route('attendance.sendAnswer') }}',
                        statusUrl: '{{ route('api.getOpenQuestion') }}',
                        questionId: {{ $question->id }},
                        roundplayId: {{ $roundplay->id }},
                        remainingSeconds: @js($question->remainingSeconds()),
                        isPaused: @js($question->paused_remaining !== null)
                    })"
                    x-init="init()"
                >
                    <div x-cloak x-show="expired" class="space-y-5">
                        <div class="bg-white rounded-xl border-2 border-rose-400 p-5 text-center space-y-2">
                            <div class="w-11 h-11 mx-auto rounded-full bg-rose-100 text-rose-700 text-xl font-black flex items-center justify-center">⏱</div>
                            <div class="text-base font-extrabold text-rose-800">انتهى وقت الإجابة على هذا السؤال</div>
                            <div class="text-xs text-slate-500">لم يعد بالإمكان إرسال إجابة بعد انتهاء الوقت</div>
                        </div>

                        <button
                            type="button"
                            onclick="location.reload()"
                            class="w-full py-3.5 rounded-xl bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-base"
                        >
                            اذهب للسؤال التالي
                        </button>
                    </div>

                    <div x-show="!expired" class="space-y-9">
                        <div x-cloak x-show="error" class="bg-rose-100 border border-rose-400 text-rose-800 px-3 py-2 rounded-lg text-center text-xs font-bold" x-text="error"></div>

                        @php
                            $opts = [
                                'A' => $question->A,
                                'B' => $question->B,
                                'C' => $question->C,
                                'D' => $question->D,
                            ];
                        @endphp

                        @foreach ($opts as $key => $text)
                            <button
                                type="button"
                                @click="send('{{ $key }}')"
                                x-bind:disabled="submitting || expired"
                                :class="selected === '{{ $key }}' ? 'bg-indigo-700 text-white border-indigo-700' : 'bg-white text-slate-900 border-slate-300 active:bg-indigo-50'"
                                class="w-full min-h-[60px] px-3.5 py-3 rounded-xl border-2 flex items-center gap-3 text-right disabled:opacity-70"
                            >
                                <span
                                    :class="selected === '{{ $key }}' ? 'bg-white text-indigo-800' : 'bg-indigo-700 text-white'"
                                    class="shrink-0 w-9 h-9 rounded-lg font-black text-base flex items-center justify-center"
                                >{{ $key }}</span>
                                <span class="text-sm sm:text-base font-bold leading-snug">{{ $text }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <script>
                    function fastAnswer(cfg) {
                        return {
                            submitting: false,
                            selected: null,
                            expired: false,
                            error: '',
                            timerId: null,
                            init() {
                                if (cfg.remainingSeconds === 0) {
                                    this.expired = true;
                                    return;
                                }
                                if (cfg.isPaused) {
                                    this.scheduleCheck(2000);
                                } else if (cfg.remainingSeconds !== null) {
                                    this.scheduleCheck(Math.max(300, cfg.remainingSeconds * 1000 + 300));
                                }
                            },
                            scheduleCheck(ms) {
                                clearTimeout(this.timerId);
                                this.timerId = setTimeout(() => this.verifyStatus(), ms);
                            },
                            async verifyStatus() {
                                if (this.expired || this.submitting) return;
                                try {
                                    const res = await fetch(cfg.statusUrl, {
                                        headers: { 'Accept': 'application/json' }
                                    });
                                    const data = await res.json().catch(() => ({}));
                                    if (!res.ok || !data.success || !data.question || data.question.id !== cfg.questionId) {
                                        this.expired = true;
                                        return;
                                    }
                                    if (data.answer) {
                                        location.reload();
                                        return;
                                    }
                                    if (data.paused) {
                                        this.scheduleCheck(2000);
                                    } else if (typeof data.remaining_seconds === 'number') {
                                        if (data.remaining_seconds <= 0) {
                                            this.expired = true;
                                        } else {
                                            this.scheduleCheck(Math.max(400, data.remaining_seconds * 1000 + 300));
                                        }
                                    }
                                } catch (e) {
                                    this.scheduleCheck(2000);
                                }
                            },
                            async send(choice) {
                                if (this.submitting || this.expired) return;
                                this.submitting = true;
                                this.selected = choice;
                                this.error = '';
                                try {
                                    const res = await fetch(cfg.url, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                        },
                                        body: JSON.stringify({
                                            question_id: cfg.questionId,
                                            roundplay_id: cfg.roundplayId,
                                            ans: choice
                                        })
                                    });
                                    if (!res.ok) {
                                        const data = await res.json().catch(() => ({}));
                                        if (data.expired) {
                                            clearTimeout(this.timerId);
                                            this.expired = true;
                                            this.submitting = false;
                                            this.selected = null;
                                            return;
                                        }
                                        if (data.already_answered) {
                                            location.reload();
                                            return;
                                        }
                                        this.error = data.message || 'تعذر الإرسال، حاول مرة أخرى.';
                                        this.submitting = false;
                                        this.selected = null;
                                        return;
                                    }
                                    clearTimeout(this.timerId);
                                    location.reload();
                                } catch (e) {
                                    this.error = 'ضعف في الاتصال، اضغط مرة أخرى لإعادة الإرسال.';
                                    this.submitting = false;
                                    this.selected = null;
                                }
                            }
                        };
                    }
                </script>
            @endif
        @else
            <div class="bg-white rounded-xl border border-slate-300 p-6 text-center space-y-2">
                <div class="text-base font-extrabold text-slate-900">بانتظار السؤال التالي</div>
                <div class="text-xs text-slate-500">اضغط الزر بالأسفل فور عرض السؤال</div>
            </div>

            <button
                type="button"
                onclick="location.reload()"
                class="w-full py-3.5 rounded-xl bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-base"
            >
                اذهب للسؤال
            </button>
        @endif
    </main>
</body>

</html>
