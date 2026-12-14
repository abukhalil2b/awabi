@php
    $rankTitles = [
        1 => 'المركز الأول',
        2 => 'المركز الثاني',
        3 => 'المركز الثالث',
        4 => 'المركز الرابع',
        5 => 'المركز الخامس',
        6 => 'المركز السادس',
        7 => 'المركز السابع',
        8 => 'المركز الثامن',
        9 => 'المركز التاسع',
        10 => 'المركز العاشر',
    ];

    $confirmedData = $raffle['confirmed']->values()->map(fn ($row) => [
        'id' => $row->id,
        'name' => $row->name,
        'phone' => (string) $row->phone,
        'masked_phone' => $row->masked_phone,
        'state_name' => trim((string) $row->state_name) ?: '—',
        'points' => $row->total_points,
        'correct' => $row->correct_count,
        'answered' => $row->answered_count,
    ]);

    $poolData = $raffle['pool']->values()->map(fn ($row) => [
        'id' => $row->id,
        'name' => $row->name,
        'phone' => (string) $row->phone,
        'masked_phone' => $row->masked_phone,
        'state_name' => trim((string) $row->state_name) ?: '—',
        'points' => $row->total_points,
        'correct' => $row->correct_count,
        'answered' => $row->answered_count,
    ]);
@endphp

<x-admin-layout>
    <div
        x-data="raffleBoard({
            confirmed: @js($confirmedData),
            pool: @js($poolData),
            slotsCount: {{ $raffle['slots'] }},
            startRank: {{ $raffle['start_rank'] }},
            rankTitles: @js($rankTitles),
        })"
        class="space-y-6"
    >
        <!-- Top Header & Controls -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 print:hidden">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">القرعة الإلكترونية — {{ $start->locale('ar')->translatedFormat('F Y') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    اختيار 10 فائزين حسب أعلى النقاط، مع حسم أي تكرار عند خط الفائزين بالقرعة، وإخفاء جزء من الهاتف لحفظ الخصوصية.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.remote.leaderboard', request()->only('month', 'state_id')) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    ← جدول الترتيب
                </a>
                <button type="button" @click="toggleFullscreen()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold">
                    <span x-text="isFullscreen ? 'إنهاء وضع العرض' : '🖥️ وضع العرض (ملء الشاشة)'"></span>
                </button>
            </div>
        </div>

        <div class="print:hidden">
            @include('admin.remote._nav')
        </div>

        @if ($openInMonth)
            <div class="rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 text-sm font-semibold print:hidden">
                تنبيه: يوجد سؤال مفتوح في هذا الشهر ولم يُحتسب بعد. أغلقه أولاً قبل اعتماد القرعة النهائية.
            </div>
        @endif

        <!-- Filter Form -->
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
            <x-primary-button>تحديث القائمة</x-primary-button>
        </form>

        <!-- Stage Board (Modern Ramadan Theme - Fullscreen Capable) -->
        <div
            x-ref="stage"
            class="relative overflow-hidden rounded-3xl bg-slate-950 ramadan-pattern-dark text-white border border-amber-400/30 shadow-2xl p-5 sm:p-8 space-y-6"
            :class="isFullscreen ? 'min-h-screen flex flex-col justify-between rounded-none p-8' : ''"
        >
            <!-- Stage Title Banner -->
            <div class="relative text-center space-y-2 border-b border-amber-400/20 pb-5">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs font-bold">
                    🌙 مسابقة المثقف الأول الرمضانية • {{ $start->locale('ar')->translatedFormat('F Y') }}
                </div>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                    لوحة الفائزين العشرة — القرعة الإلكترونية
                </h2>

                <div class="flex flex-wrap justify-center gap-2 pt-1 text-xs">
                    <span class="px-3 py-1 rounded-full bg-white/10 text-slate-200 font-semibold">
                        إجمالي المشاركين بنقاط: {{ $board->where('total_points', '>', 0)->count() }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 font-bold">
                        تأهل مباشر: {{ $raffle['confirmed']->count() }}
                    </span>
                    @if ($raffle['slots'] > 0)
                        <span class="px-3 py-1 rounded-full bg-amber-500/20 border border-amber-400/30 text-amber-200 font-bold">
                            يدخل القرعة: {{ $raffle['pool']->count() }} متنافساً (عند {{ $raffle['pool_points'] }} نقطة) على {{ $raffle['slots'] }} مقعد
                        </span>
                    @elseif ($raffle['confirmed']->count() >= 10)
                        <span class="px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 font-bold">
                            ✓ تم حسم المراكز العشرة بدون قرعة
                        </span>
                    @endif
                </div>
            </div>

            @if ($raffle['confirmed']->isEmpty() && $raffle['pool']->isEmpty())
                <div class="py-16 text-center space-y-2 text-slate-400">
                    <div class="text-4xl">🎲</div>
                    <div class="text-base font-bold text-white">لا توجد نتائج مؤهلة للقرعة في هذا الشهر بعد</div>
                    <p class="text-xs">تُحتسب النتائج تلقائياً بعد إغلاق الأسئلة اليومية.</p>
                </div>
            @else
                <!-- 10 Winner Slots Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <template x-for="slot in slots" :key="slot.rank">
                        <div
                            class="relative flex items-center justify-between gap-3 rounded-2xl border px-4 py-3.5 transition-all duration-300"
                            :class="cardClass(slot)"
                        >
                            <!-- Rank & Label -->
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-11 h-11 rounded-2xl flex items-center justify-center font-black text-base shrink-0 shadow"
                                    :class="badgeClass(slot)"
                                    x-text="slot.rank <= 3 ? ['🥇','🥈','🥉'][slot.rank - 1] : slot.rank"
                                ></div>

                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-xs font-extrabold text-amber-300" x-text="rankTitles[slot.rank]"></span>
                                        <template x-if="slot.type === 'confirmed'">
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-[10px] font-bold">تأهل مباشر</span>
                                        </template>
                                        <template x-if="slot.type === 'raffle' && slot.winner">
                                            <span class="px-2 py-0.5 rounded-full bg-amber-400/20 border border-amber-300/40 text-amber-200 text-[10px] font-bold">فائز بالقرعة</span>
                                        </template>
                                    </div>

                                    <div
                                        class="text-base sm:text-lg font-black truncate mt-0.5"
                                        :class="slot.rolling ? 'text-amber-200 animate-pulse' : (slot.winner ? 'text-white' : 'text-slate-400')"
                                        x-text="slot.displayName"
                                    ></div>

                                    <div class="text-[11px] text-slate-400 flex items-center gap-2" x-show="slot.winner || slot.rolling">
                                        <span x-text="slot.displayState"></span>
                                        <span x-show="slot.displayPoints !== null">• <strong class="text-amber-300" x-text="slot.displayPoints"></strong> نقطة</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Masked / Full Phone -->
                            <div class="text-left shrink-0">
                                <div
                                    dir="ltr"
                                    class="font-mono text-lg sm:text-xl font-black tracking-wider px-3 py-1.5 rounded-xl border"
                                    :class="slot.winner ? 'bg-slate-900/90 border-amber-400/40 text-amber-300' : (slot.rolling ? 'bg-indigo-950 border-indigo-400/50 text-indigo-200' : 'bg-white/5 border-white/10 text-slate-500')"
                                    x-text="formatPhone(slot)"
                                ></div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Privacy Notice -->
                <div class="rounded-2xl bg-amber-500/15 border border-amber-400/30 text-amber-200 px-4 py-2.5 text-center text-xs font-bold">
                    🔒 <span x-text="hidePhone ? 'يتم إخفاء جزء من رقم الهاتف حالياً لحفظ خصوصية المشاركين' : 'تم إظهار أرقام الهواتف كاملة (خاص بالإدارة)'"></span>
                </div>

                <!-- Control Buttons -->
                <div class="flex flex-wrap items-center justify-center gap-3 pt-1 print:hidden">
                    <button
                        type="button"
                        @click="toggleHidePhone()"
                        class="px-5 py-3 rounded-2xl border text-sm font-extrabold transition flex items-center gap-2"
                        :class="hidePhone ? 'bg-white/10 hover:bg-white/15 border-white/20 text-white' : 'bg-rose-500/20 hover:bg-rose-500/30 border-rose-400/40 text-rose-200'"
                    >
                        <span x-text="hidePhone ? '👁️ إظهار الهاتف كاملاً' : '🙈 إخفاء جزء من الهاتف'"></span>
                    </button>

                    @if ($raffle['slots'] > 0)
                        <button
                            type="button"
                            @click="drawAll()"
                            :disabled="isDrawing || remainingSlotsCount() === 0"
                            class="px-7 py-3 rounded-2xl bg-amber-400 hover:bg-amber-300 disabled:opacity-40 disabled:cursor-not-allowed text-slate-950 font-black text-sm shadow-lg shadow-amber-500/20 transition"
                        >
                            <span x-text="isDrawing ? '⏳ جارٍ السحب...' : '🎲 سحب القرعة للكل'"></span>
                        </button>

                        <button
                            type="button"
                            @click="drawNext()"
                            :disabled="isDrawing || remainingSlotsCount() === 0"
                            class="px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 disabled:opacity-40 disabled:cursor-not-allowed text-white font-extrabold text-sm transition"
                        >
                            سحب المركز التالي
                        </button>

                        <button
                            type="button"
                            @click="resetDraw()"
                            :disabled="isDrawing || drawnIds.length === 0"
                            class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/15 disabled:opacity-40 text-slate-200 font-bold text-sm transition"
                        >
                            ↺ إعادة السحب
                        </button>
                    @endif
                </div>
            @endif
        </div>

        <!-- Candidate Pool Table (Transparent Tie Verification) -->
        @if ($raffle['pool']->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden print:hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">
                            المتنافسون في القرعة ({{ $raffle['pool']->count() }} متسابقاً متعادلين عند {{ $raffle['pool_points'] }} نقطة)
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            يتم اختيار {{ $raffle['slots'] }} فائزاً عشوائياً من هذه المجموعة لإكمال المراكز العشرة الأولى (من المركز {{ $raffle['start_rank'] }} إلى المركز {{ $raffle['start_rank'] + $raffle['slots'] - 1 }}).
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs">
                            <tr>
                                <th class="px-4 py-3 text-right">#</th>
                                <th class="px-4 py-3 text-right">الاسم</th>
                                <th class="px-4 py-3 text-right">الهاتف</th>
                                <th class="px-4 py-3 text-right">الولاية</th>
                                <th class="px-4 py-3 text-right">النقاط</th>
                                <th class="px-4 py-3 text-right">الحالة في السحب</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(candidate, idx) in pool" :key="candidate.id">
                                <tr :class="drawnIds.includes(candidate.id) ? 'bg-emerald-50/70' : ''">
                                    <td class="px-4 py-2.5 text-slate-500 font-bold" x-text="idx + 1"></td>
                                    <td class="px-4 py-2.5 font-bold text-slate-900" x-text="candidate.name"></td>
                                    <td class="px-4 py-2.5 font-mono" dir="ltr" x-text="hidePhone ? candidate.masked_phone : candidate.phone"></td>
                                    <td class="px-4 py-2.5 text-xs text-slate-600" x-text="candidate.state_name"></td>
                                    <td class="px-4 py-2.5 font-black text-indigo-700" x-text="candidate.points"></td>
                                    <td class="px-4 py-2.5">
                                        <template x-if="drawnIds.includes(candidate.id)">
                                            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold">🏆 فاز بالقرعة</span>
                                        </template>
                                        <template x-if="!drawnIds.includes(candidate.id)">
                                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">في انتظار السحب</span>
                                        </template>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <script>
        function raffleBoard(config) {
            return {
                confirmed: config.confirmed || [],
                pool: config.pool || [],
                slotsCount: config.slotsCount || 0,
                startRank: config.startRank || 1,
                rankTitles: config.rankTitles || {},
                hidePhone: true,
                isDrawing: false,
                isFullscreen: false,
                slots: [],
                drawnIds: [],

                init() {
                    this.buildSlots();
                    document.addEventListener('fullscreenchange', () => {
                        this.isFullscreen = !!document.fullscreenElement;
                    });
                },

                buildSlots() {
                    const list = [];
                    const total = Math.min(10, this.confirmed.length + this.slotsCount);

                    for (let i = 0; i < total; i++) {
                        const rank = i + 1;
                        if (i < this.confirmed.length) {
                            const c = this.confirmed[i];
                            list.push({
                                rank,
                                type: 'confirmed',
                                winner: c,
                                rolling: false,
                                displayName: c.name,
                                displayState: c.state_name,
                                displayPoints: c.points,
                                displayPhone: c.phone,
                                displayMaskedPhone: c.masked_phone,
                            });
                        } else {
                            list.push({
                                rank,
                                type: 'raffle',
                                winner: null,
                                rolling: false,
                                displayName: 'بانتظار السحب…',
                                displayState: '',
                                displayPoints: null,
                                displayPhone: '00000000',
                                displayMaskedPhone: '00****00',
                            });
                        }
                    }

                    this.slots = list;
                    this.drawnIds = [];
                },

                remainingSlotsCount() {
                    return this.slots.filter(s => s.type === 'raffle' && !s.winner).length;
                },

                availablePool() {
                    return this.pool.filter(p => !this.drawnIds.includes(p.id));
                },

                secureRandomIndex(max) {
                    if (window.crypto && window.crypto.getRandomValues) {
                        const arr = new Uint32Array(1);
                        const limit = Math.floor(0x100000000 / max) * max;
                        let rand;
                        do {
                            window.crypto.getRandomValues(arr);
                            rand = arr[0];
                        } while (rand >= limit);
                        return rand % max;
                    }
                    return Math.floor(Math.random() * max);
                },

                async drawSlot(slot) {
                    const available = this.availablePool();
                    if (available.length === 0) return;

                    slot.rolling = true;
                    const steps = 16;

                    for (let step = 0; step < steps; step++) {
                        const preview = available[this.secureRandomIndex(available.length)];
                        slot.displayName = preview.name;
                        slot.displayState = preview.state_name;
                        slot.displayPoints = preview.points;
                        slot.displayPhone = preview.phone;
                        slot.displayMaskedPhone = preview.masked_phone;
                        await new Promise(r => setTimeout(r, 55 + step * 5));
                    }

                    const winner = available[this.secureRandomIndex(available.length)];
                    slot.rolling = false;
                    slot.winner = winner;
                    slot.displayName = winner.name;
                    slot.displayState = winner.state_name;
                    slot.displayPoints = winner.points;
                    slot.displayPhone = winner.phone;
                    slot.displayMaskedPhone = winner.masked_phone;
                    this.drawnIds.push(winner.id);
                },

                async drawNext() {
                    if (this.isDrawing) return;
                    const nextSlot = this.slots.find(s => s.type === 'raffle' && !s.winner);
                    if (!nextSlot) return;

                    this.isDrawing = true;
                    try {
                        await this.drawSlot(nextSlot);
                    } finally {
                        this.isDrawing = false;
                    }
                },

                async drawAll() {
                    if (this.isDrawing) return;
                    this.isDrawing = true;
                    try {
                        for (const slot of this.slots) {
                            if (slot.type === 'raffle' && !slot.winner) {
                                await this.drawSlot(slot);
                                await new Promise(r => setTimeout(r, 250));
                            }
                        }
                    } finally {
                        this.isDrawing = false;
                    }
                },

                resetDraw() {
                    if (this.isDrawing) return;
                    this.buildSlots();
                },

                toggleHidePhone() {
                    this.hidePhone = !this.hidePhone;
                },

                formatPhone(slot) {
                    return this.hidePhone ? slot.displayMaskedPhone : slot.displayPhone;
                },

                cardClass(slot) {
                    if (slot.rolling) {
                        return 'bg-indigo-900/60 border-indigo-400 shadow-lg shadow-indigo-500/20 scale-[1.01]';
                    }
                    if (slot.winner) {
                        if (slot.rank === 1) return 'bg-gradient-to-l from-amber-500/20 to-slate-900/90 border-amber-400/60 shadow-lg';
                        if (slot.rank <= 3) return 'bg-white/10 border-amber-400/35';
                        return 'bg-white/5 border-emerald-400/30';
                    }
                    return 'bg-white/[0.03] border-white/10';
                },

                badgeClass(slot) {
                    if (slot.rank === 1) return 'bg-amber-400 text-slate-950';
                    if (slot.rank === 2) return 'bg-slate-200 text-slate-900';
                    if (slot.rank === 3) return 'bg-amber-700 text-white';
                    return slot.winner ? 'bg-emerald-500/25 border border-emerald-400/40 text-emerald-200' : 'bg-white/10 text-slate-400';
                },

                async toggleFullscreen() {
                    if (!document.fullscreenElement) {
                        await this.$refs.stage.requestFullscreen();
                    } else {
                        await document.exitFullscreen();
                    }
                },
            };
        }
    </script>
</x-admin-layout>
