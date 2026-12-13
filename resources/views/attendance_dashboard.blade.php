<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مسابقة المثقف الأول</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body {
            height: 100%;
            height: 100dvh;
            max-height: 100dvh;
            overflow: hidden;
            overscroll-behavior: none;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-900 flex flex-col select-none">
    <!-- Compact Flat Header -->
    <header class="shrink-0 h-11 bg-slate-900 text-white px-3 flex items-center justify-between gap-2">
        <div class="font-bold text-xs sm:text-sm truncate">{{ Auth::user()->name }}</div>
        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
            @csrf
            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-xs font-bold">
                خروج
            </button>
        </form>
    </header>

    <!-- Strict Viewport-Locked Main (Mathematically Zero Scroll) -->
    <main class="flex-1 min-h-0 flex flex-col max-w-xl w-full mx-auto px-3 py-2.5 gap-2.5">
        @if (isset($question))
            <!-- Compact Question Box -->
            <div class="shrink-0 rounded-xl bg-indigo-900 text-white px-3 py-2.5 text-center">
                <div class="text-sm sm:text-base font-extrabold leading-snug line-clamp-3">
                    {{ $question->content }}
                </div>
            </div>

            @if (isset($answer))
                <div class="flex-1 min-h-0 flex flex-col justify-center items-center bg-white rounded-xl border-2 border-emerald-500 p-4 text-center gap-2.5">
                    <div class="w-11 h-11 rounded-full bg-emerald-600 text-white text-xl font-black flex items-center justify-center">✓</div>
                    <div class="text-xs font-bold text-slate-600">تم حفظ إجابتك</div>
                    <div class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-slate-100 border border-slate-300">
                        <span class="w-8 h-8 rounded-lg bg-indigo-700 text-white font-black text-base flex items-center justify-center">{{ $answer->ans }}</span>
                        <span class="text-sm sm:text-base font-extrabold text-slate-900">{{ $question->{$answer->ans} ?? '' }}</span>
                    </div>
                </div>

                <button
                    type="button"
                    onclick="location.reload()"
                    class="shrink-0 h-12 w-full rounded-xl bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-base"
                >
                    اذهب للسؤال التالي
                </button>
            @else
                <!-- 4 Equal-Height Rows Dividing Remaining Viewport Exactly -->
                <div
                    x-data="fastAnswer({
                        url: '{{ route('attendance.sendAnswer') }}',
                        questionId: {{ $question->id }},
                        userId: {{ auth()->id() }},
                        roundplayId: {{ $roundplay->id }}
                    })"
                    class="flex-1 min-h-0 flex flex-col gap-2"
                >
                    <div x-cloak x-show="error" class="shrink-0 bg-rose-100 border border-rose-400 text-rose-800 px-3 py-1.5 rounded-lg text-center text-xs font-bold" x-text="error"></div>

                    <div class="flex-1 min-h-0 grid grid-rows-4 gap-2.5">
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
                                x-bind:disabled="submitting"
                                :class="selected === '{{ $key }}' ? 'bg-indigo-700 text-white border-indigo-700' : 'bg-white text-slate-900 border-slate-300 active:bg-indigo-50'"
                                class="h-full min-h-0 w-full px-3.5 rounded-xl border-2 flex items-center gap-3 text-right disabled:opacity-70 overflow-hidden"
                            >
                                <span
                                    :class="selected === '{{ $key }}' ? 'bg-white text-indigo-800' : 'bg-indigo-700 text-white'"
                                    class="shrink-0 w-9 h-9 rounded-lg font-black text-base flex items-center justify-center"
                                >{{ $key }}</span>
                                <span class="text-sm sm:text-base font-bold leading-tight line-clamp-2">{{ $text }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <script>
                    function fastAnswer(cfg) {
                        return {
                            submitting: false,
                            selected: null,
                            error: '',
                            async send(choice) {
                                if (this.submitting) return;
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
                                            user_id: cfg.userId,
                                            roundplay_id: cfg.roundplayId,
                                            ans: choice
                                        })
                                    });
                                    if (!res.ok) {
                                        const data = await res.json().catch(() => ({}));
                                        this.error = data.message || 'تعذر الإرسال، حاول مرة أخرى.';
                                        this.submitting = false;
                                        this.selected = null;
                                        return;
                                    }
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
            <div class="flex-1 min-h-0 flex flex-col justify-center items-center bg-white rounded-xl border border-slate-300 p-5 text-center gap-2">
                <div class="text-base font-extrabold text-slate-900">بانتظار السؤال التالي</div>
                <div class="text-xs text-slate-500">اضغط الزر بالأسفل فور عرض السؤال</div>
            </div>

            <button
                type="button"
                onclick="location.reload()"
                class="shrink-0 h-12 w-full rounded-xl bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-base"
            >
                اذهب للسؤال
            </button>
        @endif
    </main>
</body>

</html>
