<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مسابقة المثقف الأول</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-[100dvh] max-h-[100dvh] overflow-hidden bg-slate-100 text-slate-900 flex flex-col select-none">
    <!-- Lightweight Flat Header -->
    <header class="shrink-0 bg-slate-900 text-white px-4 py-2.5 flex items-center justify-between gap-2">
        <div class="font-bold text-sm truncate">{{ Auth::user()->name }}</div>
        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
            @csrf
            <button type="submit" class="px-3 py-1 rounded-lg bg-rose-600 text-white text-xs font-bold">
                خروج
            </button>
        </form>
    </header>

    <!-- Main Full-Viewport Container (No Scroll) -->
    <main class="flex-1 min-h-0 flex flex-col max-w-xl w-full mx-auto px-3 py-3 gap-3">
        @if (isset($question))
            <!-- Question Box (Flat Solid Color) -->
            <div class="shrink-0 rounded-2xl bg-indigo-900 text-white px-4 py-3 text-center">
                <div class="text-base sm:text-lg font-extrabold leading-snug line-clamp-3">
                    {{ $question->content }}
                </div>
            </div>

            @if (isset($answer))
                <!-- Already Answered -->
                <div class="flex-1 min-h-0 flex flex-col justify-center items-center bg-white rounded-2xl border-2 border-emerald-500 p-5 text-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-emerald-600 text-white text-2xl font-black flex items-center justify-center">✓</div>
                    <div class="text-sm font-bold text-slate-600">تم حفظ إجابتك</div>
                    <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-300">
                        <span class="w-9 h-9 rounded-lg bg-indigo-700 text-white font-black text-lg flex items-center justify-center">{{ $answer->ans }}</span>
                        <span class="text-base font-extrabold text-slate-900">{{ $question->{$answer->ans} ?? '' }}</span>
                    </div>
                </div>

                <button
                    type="button"
                    onclick="location.reload()"
                    class="shrink-0 w-full py-4 rounded-2xl bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-lg"
                >
                    اذهب للسؤال التالي
                </button>
            @else
                <!-- Direct Instant Answer Buttons (Zero Extra Fetch on Load, Evenly Spaced, No Scroll) -->
                <div
                    x-data="fastAnswer({
                        url: '{{ route('attendance.sendAnswer') }}',
                        questionId: {{ $question->id }},
                        userId: {{ auth()->id() }},
                        roundplayId: {{ $roundplay->id }}
                    })"
                    class="flex-1 min-h-0 flex flex-col gap-3"
                >
                    <div x-cloak x-show="error" class="shrink-0 bg-rose-100 border border-rose-400 text-rose-800 px-3 py-2 rounded-xl text-center text-xs font-bold" x-text="error"></div>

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
                            class="flex-1 min-h-0 w-full px-4 py-2 rounded-2xl border-2 flex items-center gap-3.5 text-right disabled:opacity-70"
                        >
                            <span
                                :class="selected === '{{ $key }}' ? 'bg-white text-indigo-800' : 'bg-indigo-700 text-white'"
                                class="shrink-0 w-10 h-10 rounded-xl font-black text-lg flex items-center justify-center"
                            >{{ $key }}</span>
                            <span class="text-base sm:text-lg font-bold leading-tight line-clamp-2">{{ $text }}</span>
                        </button>
                    @endforeach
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
            <div class="flex-1 flex flex-col justify-center items-center bg-white rounded-2xl border border-slate-300 p-6 text-center gap-2">
                <div class="text-lg font-extrabold text-slate-900">بانتظار السؤال التالي</div>
                <div class="text-xs text-slate-500">اضغط الزر بالأسفل فور عرض السؤال</div>
            </div>

            <button
                type="button"
                onclick="location.reload()"
                class="shrink-0 w-full py-4 rounded-2xl bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-lg"
            >
                اذهب للسؤال
            </button>
        @endif
    </main>
</body>

</html>
