@extends('layouts.attendance')

@section('content')
    @if ($question->status == 'open')
        <div
            x-data="questionTimer({
                duration: {{ (int) ($question->duration ?: 30) }},
                closeUrl: '{{ route('attendance.question.close', $question->id) }}',
                pauseUrl: '{{ route('attendance.question.pause', $question->id) }}'
            })"
            x-init="start()"
            class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6"
        >
            <!-- Top Controls & Timer -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="showOptions = !showOptions"
                        class="px-5 py-2.5 rounded-xl font-bold text-sm transition cursor-pointer"
                        :class="showOptions ? 'bg-amber-400 text-slate-950' : 'bg-white/10 hover:bg-white/20 text-white border border-white/15'"
                        x-text="showOptions ? 'إخفاء الخيارات' : 'عرض الخيارات'"
                    ></button>

                    <button
                        type="button"
                        @click="togglePause()"
                        x-show="!closed"
                        class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 font-bold text-sm transition cursor-pointer"
                        x-text="isPaused ? '▶ تشغيل العد التنازلي' : '⏸ إيقاف العد التنازلي'"
                    ></button>
                </div>

                <!-- Digital Timer Pill -->
                <div
                    x-show="!closed"
                    class="inline-flex items-center justify-center gap-3 px-6 py-2.5 rounded-2xl border font-black text-4xl sm:text-5xl tabular-nums transition"
                    :class="remaining <= 5 ? 'bg-rose-600/30 border-rose-400 text-rose-200 animate-pulse' : 'bg-white/10 border-white/20 text-amber-300'"
                >
                    <span x-text="remaining"></span>
                    <span class="text-sm font-bold opacity-80">ثانية</span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div x-show="!closed" class="w-full h-2.5 bg-white/10 rounded-full overflow-hidden">
                <div
                    class="h-full rounded-full transition-all duration-1000 ease-linear"
                    :class="remaining <= 5 ? 'bg-rose-500' : 'bg-gradient-to-l from-amber-400 to-indigo-400'"
                    :style="'width: ' + Math.max(0, (remaining / duration) * 100) + '%'"
                ></div>
            </div>

            <!-- Question Text -->
            <x-question-content>
                {{ $question->content }}
            </x-question-content>

            <!-- Options Grid -->
            <div x-cloak x-show="showOptions" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-question-option letter="A">{{ $question->A }}</x-question-option>
                <x-question-option letter="B">{{ $question->B }}</x-question-option>
                <x-question-option letter="C">{{ $question->C }}</x-question-option>
                <x-question-option letter="D">{{ $question->D }}</x-question-option>
            </div>

            <!-- Show Answer Button (after timer hits 0) -->
            <div x-cloak x-show="closed" x-transition class="pt-4">
                <a href="{{ route('attendance.question.answer.index', $question->id) }}"
                   class="w-full py-5 rounded-2xl bg-gradient-to-l from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 font-black text-2xl sm:text-3xl flex items-center justify-center shadow-2xl shadow-emerald-500/25 transition">
                    عرض الإجابة والنتائج ←
                </a>
            </div>
        </div>

        <script>
            function questionTimer(config) {
                return {
                    duration: config.duration || 30,
                    remaining: config.duration || 30,
                    isPaused: false,
                    showOptions: false,
                    closed: false,
                    interval: null,
                    async togglePause() {
                        if (this.closed) return;
                        this.isPaused = !this.isPaused;
                        try {
                            const res = await fetch(config.pauseUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    paused: this.isPaused,
                                    remaining: this.remaining
                                })
                            });
                            const data = await res.json().catch(() => ({}));
                            if (data.status === 'close') {
                                clearInterval(this.interval);
                                this.remaining = 0;
                                this.closed = true;
                                this.showOptions = true;
                            }
                        } catch (e) {}
                    },
                    start() {
                        this.interval = setInterval(() => {
                            if (this.isPaused || this.closed) return;
                            if (this.remaining > 0) {
                                this.remaining -= 1;
                            }
                            if (this.remaining <= 0) {
                                clearInterval(this.interval);
                                fetch(config.closeUrl)
                                    .then(res => res.json())
                                    .then(data => {
                                        if (data.status === 'close') {
                                            this.closed = true;
                                            this.showOptions = true;
                                        }
                                    });
                            }
                        }, 1000);
                    }
                };
            }
        </script>
    @else
        <div class="min-h-[80vh] flex flex-col justify-center items-center gap-4 px-4 text-center">
            <div class="text-4xl font-black text-rose-400">لا يوجد سؤال مفتوح</div>
            <a href="{{ route('attendance.cate.index') }}" class="px-6 py-3 rounded-2xl bg-amber-400 text-slate-950 font-bold">
                العودة للتصنيفات
            </a>
        </div>
    @endif
@endsection
