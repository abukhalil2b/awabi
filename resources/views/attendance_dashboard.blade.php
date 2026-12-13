<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مسابقة المثقف الأول</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 pb-24">
    <!-- Top Participant Bar -->
    <header class="sticky top-0 z-20 bg-slate-900 text-white px-4 py-3.5 shadow-md">
        <div class="max-w-xl mx-auto flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-amber-400 text-slate-950 font-black flex items-center justify-center shrink-0">
                    {{ mb_substr(Auth::user()->name ?? 'م', 0, 1) }}
                </div>
                <div class="min-w-0">
                    <div class="font-bold text-sm truncate">{{ Auth::user()->name }}</div>
                    <div class="text-[11px] text-amber-300 truncate">{{ $roundplay->title }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-200 text-xs font-bold transition">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-xl mx-auto px-4 pt-5 space-y-5">
        @if (isset($question))
            <!-- Question Card -->
            <div class="rounded-3xl bg-gradient-to-l from-indigo-900 to-slate-900 text-white p-6 shadow-lg text-center">
                <div class="text-xs font-bold text-amber-300 mb-2">السؤال الحالي</div>
                <h1 class="text-xl sm:text-2xl font-extrabold leading-relaxed">{{ $question->content }}</h1>
            </div>

            @if (isset($answer))
                <!-- Already Answered Card -->
                <div class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-6 text-center space-y-3">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 text-2xl font-black">
                        ✓
                    </div>
                    <div class="text-sm font-bold text-slate-500">تم إرسال إجابتك بنجاح</div>
                    <div class="inline-flex items-center gap-3 px-5 py-3 rounded-2xl bg-indigo-50 border border-indigo-200">
                        <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-black flex items-center justify-center">{{ $answer->ans }}</span>
                        <span class="text-lg font-extrabold text-slate-900">{{ $question->{$answer->ans} ?? '' }}</span>
                    </div>
                </div>

                <div class="fixed inset-x-0 bottom-0 p-4 bg-white/90 backdrop-blur border-t border-slate-200">
                    <div class="max-w-xl mx-auto">
                        <button class="w-full py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-base shadow-lg transition" onclick="location.reload()">
                            تحديث / الانتقال للسؤال التالي
                        </button>
                    </div>
                </div>
            @else
                <!-- Answer Options -->
                <div x-data="sendAnswer()" x-init="fetchQuestion()" x-cloak class="space-y-3">
                    <div x-show="loading" class="flex flex-col justify-center items-center py-16 gap-3">
                        <div class="loader"></div>
                        <span class="text-xs font-semibold text-slate-500">جاري التحميل...</span>
                    </div>

                    <div x-show="message" class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-2xl text-center text-sm font-bold">
                        <span x-text="message"></span>
                    </div>

                    <div x-show="!loading" class="space-y-3">
                        <template x-for="option in options" :key="option.key">
                            <button
                                type="button"
                                @click="submitAnswer(option.key)"
                                class="w-full text-right p-4 rounded-2xl bg-white hover:bg-indigo-50 active:scale-[0.99] border-2 border-slate-200 hover:border-indigo-500 shadow-sm flex items-center gap-4 transition cursor-pointer"
                            >
                                <span class="shrink-0 w-11 h-11 rounded-xl bg-indigo-600 text-white font-black text-lg flex items-center justify-center" x-text="option.key"></span>
                                <span class="text-base sm:text-lg font-bold text-slate-900 leading-snug" x-text="option.text"></span>
                            </button>
                        </template>
                    </div>
                </div>
            @endif
        @else
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-10 text-center space-y-3 mt-6">
                <div class="text-4xl">⏳</div>
                <h2 class="text-lg font-extrabold text-slate-900">بانتظار عرض السؤال التالي</h2>
                <p class="text-xs text-slate-500">اضغط على الزر بالأسفل فور عرض السؤال على الشاشة</p>
            </div>

            <div class="fixed inset-x-0 bottom-0 p-4 bg-white/90 backdrop-blur border-t border-slate-200">
                <div class="max-w-xl mx-auto">
                    <button class="w-full py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-base shadow-lg transition" onclick="location.reload()">
                        اذهب للسؤال
                    </button>
                </div>
            </div>
        @endif
    </main>

    <script>
        function sendAnswer() {
            return {
                loading: true,
                question: null,
                options: [],
                message: null,
                fetchQuestion() {
                    fetch('/api/getOpenQuestion')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.question = data.question;
                                this.options = [
                                    { key: 'A', text: data.question.A || '' },
                                    { key: 'B', text: data.question.B || '' },
                                    { key: 'C', text: data.question.C || '' },
                                    { key: 'D', text: data.question.D || '' }
                                ];
                            } else {
                                this.message = data.message;
                            }
                        })
                        .catch(() => {
                            this.message = 'حدث خطأ أثناء تحميل السؤال.';
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                },
                submitAnswer(selectedOption) {
                    this.loading = true;
                    const data = {
                        _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        question_id: this.question?.id,
                        user_id: "{{ auth()->id() }}",
                        roundplay_id: "{{ $roundplay->id }}",
                        ans: selectedOption
                    };
                    fetch("{{ route('attendance.sendAnswer') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => response.json())
                    .then(() => location.reload())
                    .catch(() => {
                        this.message = 'حدث خطأ أثناء إرسال الإجابة.';
                    })
                    .finally(() => {
                        this.loading = false;
                    });
                }
            };
        }
    </script>
</body>

</html>
