@php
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
        })"
        class="space-y-5 sm:space-y-6"
    >
        <!-- Top Header & Controls -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 print:hidden">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">القرعة الإلكترونية — {{ $start->locale('ar')->translatedFormat('F Y') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    اختيار 10 فائزين متساوين في الجائزة من أصحاب أعلى النقاط، مع حسم أي تعادل في النقاط بالقرعة، وإخفاء جزء من الهاتف لحفظ الخصوصية.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.remote.leaderboard', request()->only('month', 'state_id')) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    ← جدول الترتيب
                </a>
                <button type="button" @click="toggleStageMode()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-sm">
                    📱 وضع التصوير (ملء الشاشة)
                </button>
            </div>
        </div>

        <div class="print:hidden">
            @include('admin.remote._nav')
        </div>

        @if ($openInMonth)
            <div class="rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 text-xs sm:text-sm font-semibold print:hidden">
                تنبيه: يوجد سؤال مفتوح في هذا الشهر ولم يُحتسب بعد. أغلقه أولاً قبل اعتماد القرعة النهائية.
            </div>
        @endif

        <!-- Filter Form -->
        <form method="GET" class="flex flex-wrap gap-2 items-end bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-4 print:hidden">
            <div class="flex-1 min-w-[130px]">
                <x-input-label for="month" :value="'الشهر'" class="mb-1 text-xs font-bold" />
                <x-text-input id="month" name="month" type="month" :value="$month" />
            </div>
            <div class="flex-1 min-w-[150px]">
                <x-input-label for="state_id" :value="'الولاية'" class="mb-1 text-xs font-bold" />
                <select id="state_id" name="state_id" class="block w-full px-3 py-2.5 text-sm bg-white border border-slate-300 rounded-xl">
                    <option value="">كل الولايات</option>
                    @foreach ($states as $state)
                        <option value="{{ $state->id }}" @selected($stateId == $state->id)>{{ trim($state->name) }}</option>
                    @endforeach
                </select>
            </div>
            <x-primary-button>تحديث</x-primary-button>
        </form>

        <!-- Stage Board (Mobile Video-Ready + Fullscreen Mode) -->
        <div
            x-ref="stage"
            class="bg-slate-950 ramadan-pattern-dark text-white"
            :class="isStageMode
                ? 'fixed inset-0 z-[60] overflow-y-auto overscroll-contain p-3 sm:p-6'
                : 'relative overflow-hidden -mx-2 sm:mx-0 rounded-2xl sm:rounded-3xl border border-amber-400/30 shadow-2xl p-3 sm:p-7'"
        >
            <!-- Ambient Ramadan Glow -->
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 rounded-full bg-indigo-600/25 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-amber-500/20 blur-3xl"></div>
            </div>

            <div
                class="relative max-w-4xl w-full mx-auto space-y-3.5 sm:space-y-5"
                :class="isStageMode ? 'min-h-full flex flex-col justify-between pb-4' : ''"
            >
                <!-- Exit Stage Mode Button (Visible in Mobile Recording Mode) -->
                <div x-show="isStageMode" x-cloak class="flex items-center justify-between gap-2 pb-1">
                    <span class="text-[11px] font-bold text-amber-300/90">🌙 البث المباشر للقرعة</span>
                    <button
                        type="button"
                        @click="toggleStageMode()"
                        class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-bold text-slate-200"
                    >
                        ✕ خروج من وضع التصوير
                    </button>
                </div>

                <!-- Stage Title Banner -->
                <div class="relative text-center space-y-2 border-b border-amber-400/20 pb-3.5 sm:pb-5">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-300 text-[11px] sm:text-xs font-bold">
                        🌙 مسابقة المثقف الأول • {{ $start->locale('ar')->translatedFormat('F Y') }}
                    </div>
                    <h2 class="text-xl sm:text-3xl font-black tracking-tight leading-snug">
                        القرعة الإلكترونية — الفائزون العشرة
                    </h2>

                    <div class="flex flex-wrap justify-center gap-1.5 sm:gap-2 pt-0.5 text-[11px] sm:text-xs">
                        <span class="px-2.5 py-1 rounded-full bg-white/10 text-slate-200 font-semibold">
                            المشاركون: {{ $board->where('total_points', '>', 0)->count() }}
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 font-bold">
                            تأهل مباشر: {{ $raffle['confirmed']->count() }}
                        </span>
                        @if ($raffle['slots'] > 0)
                            <span class="px-2.5 py-1 rounded-full bg-amber-500/20 border border-amber-400/30 text-amber-200 font-bold">
                                القرعة: {{ $raffle['pool']->count() }} متنافساً ({{ $raffle['pool_points'] }} نقطة) ← {{ $raffle['slots'] }} مقاعد
                            </span>
                        @elseif ($raffle['confirmed']->count() >= 10)
                            <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 font-bold">
                                ✓ تم تحديد العشرة دون تعادل
                            </span>
                        @endif
                    </div>
                </div>

                @if ($raffle['confirmed']->isEmpty() && $raffle['pool']->isEmpty())
                    <div class="py-12 text-center space-y-2 text-slate-400">
                        <div class="text-4xl">🎲</div>
                        <div class="text-base font-bold text-white">لا توجد نتائج مؤهلة للقرعة في هذا الشهر بعد</div>
                        <p class="text-xs">تُحتسب النتائج تلقائياً بعد إغلاق الأسئلة اليومية.</p>
                    </div>
                @else
                    <!-- 10 Winner Slots Grid (Mobile Compact + Video Friendly) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 sm:gap-3.5">
                        <template x-for="slot in slots" :key="slot.index">
                            <div
                                :id="'raffle-slot-' + slot.index"
                                class="relative flex items-center justify-between gap-2.5 sm:gap-3 rounded-2xl border px-3 py-2.5 sm:px-4 sm:py-3.5 transition-all duration-300"
                                :class="cardClass(slot)"
                            >
                                <!-- Winner Slot & Info -->
                                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
                                    <div
                                        class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl flex items-center justify-center font-black text-sm sm:text-base shrink-0 shadow"
                                        :class="badgeClass(slot)"
                                        x-text="slot.winner ? '🎁' : slot.index"
                                    ></div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-[11px] sm:text-xs font-extrabold text-amber-300" x-text="'فائز ' + slot.index"></span>
                                            <template x-if="slot.type === 'confirmed'">
                                                <span class="px-1.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-[10px] font-bold">تأهل مباشر</span>
                                            </template>
                                            <template x-if="slot.type === 'raffle' && slot.winner">
                                                <span class="px-1.5 py-0.5 rounded-full bg-amber-400/20 border border-amber-300/40 text-amber-200 text-[10px] font-bold">فائز بالقرعة</span>
                                            </template>
                                        </div>

                                        <div
                                            class="text-sm sm:text-base font-black leading-snug break-words mt-0.5"
                                            :class="slot.rolling ? 'text-amber-200 animate-pulse' : (slot.winner ? 'text-white' : 'text-slate-400')"
                                            x-text="slot.displayName"
                                        ></div>

                                        <div class="text-[11px] text-slate-400 flex items-center gap-1.5 mt-0.5" x-show="slot.winner || slot.rolling">
                                            <span x-text="slot.displayState"></span>
                                            <span x-show="slot.displayPoints !== null">• <strong class="text-amber-300" x-text="slot.displayPoints"></strong> نقطة</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Masked / Full Phone -->
                                <div class="text-left shrink-0">
                                    <div
                                        dir="ltr"
                                        class="font-mono text-sm sm:text-lg font-black tracking-wider px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-xl border"
                                        :class="slot.winner ? 'bg-slate-900/95 border-amber-400/45 text-amber-300' : (slot.rolling ? 'bg-indigo-950 border-indigo-400/60 text-indigo-200' : 'bg-white/5 border-white/10 text-slate-500')"
                                        x-text="formatPhone(slot)"
                                    ></div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Privacy Notice -->
                    <div class="rounded-2xl bg-amber-500/15 border border-amber-400/30 text-amber-200 px-3 py-2 text-center text-[11px] sm:text-xs font-bold">
                        🔒 <span x-text="hidePhone ? 'يتم إخفاء جزء من رقم الهاتف لحفظ خصوصية المشاركين' : 'تم إظهار أرقام الهواتف كاملة (خاص بالإدارة)'"></span>
                    </div>

                    <!-- Control Buttons (Mobile-First Grid) -->
                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center sm:justify-center gap-2 sm:gap-3 pt-1 print:hidden">
                        @if ($raffle['slots'] > 0)
                            <button
                                type="button"
                                @click="drawAll()"
                                :disabled="isDrawing || remainingSlotsCount() === 0"
                                class="col-span-2 sm:w-auto px-6 py-3 rounded-2xl bg-amber-400 hover:bg-amber-300 disabled:opacity-40 disabled:cursor-not-allowed text-slate-950 font-black text-sm shadow-lg shadow-amber-500/25 transition"
                            >
                                <span x-text="isDrawing ? '⏳ جارٍ السحب…' : '🎲 سحب القرعة للكل'"></span>
                            </button>

                            <button
                                type="button"
                                @click="drawNext()"
                                :disabled="isDrawing || remainingSlotsCount() === 0"
                                class="px-4 py-2.5 sm:py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 disabled:opacity-40 disabled:cursor-not-allowed text-white font-extrabold text-xs sm:text-sm transition"
                            >
                                سحب الفائز التالي
                            </button>

                            <button
                                type="button"
                                @click="resetDraw()"
                                :disabled="isDrawing || drawnIds.length === 0"
                                class="px-4 py-2.5 sm:py-3 rounded-2xl bg-white/10 hover:bg-white/15 disabled:opacity-40 text-slate-200 font-bold text-xs sm:text-sm transition"
                            >
                                ↺ إعادة السحب
                            </button>
                        @endif

                        <button
                            type="button"
                            @click="toggleHidePhone()"
                            class="px-4 py-2.5 sm:py-3 rounded-2xl border text-xs sm:text-sm font-extrabold transition flex items-center justify-center gap-1.5"
                            :class="[
                                hidePhone ? 'bg-white/10 hover:bg-white/15 border-white/20 text-white' : 'bg-rose-500/20 hover:bg-rose-500/30 border-rose-400/40 text-rose-200',
                                {{ $raffle['slots'] > 0 ? '' : 'col-span-2 sm:col-span-1' }}
                            ]"
                        >
                            <span x-text="hidePhone ? '👁️ إظهار الهاتف' : '🙈 إخفاء الهاتف'"></span>
                        </button>

                        <button
                            type="button"
                            @click="toggleStageMode()"
                            class="px-4 py-2.5 sm:py-3 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs sm:text-sm font-bold text-slate-200 transition"
                            :class="{{ $raffle['slots'] > 0 ? '' : 'col-span-2 sm:col-span-1' }}"
                        >
                            <span x-text="isStageMode ? '✕ إنهاء وضع التصوير' : '📱 وضع التصوير'"></span>
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Candidate Pool Table (Transparent Tie Verification) -->
        @if ($raffle['pool']->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden print:hidden">
                <div class="px-4 sm:px-5 py-4 border-b border-slate-100">
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">
                        المتنافسون في القرعة ({{ $raffle['pool']->count() }} متسابقاً متعادلين عند {{ $raffle['pool_points'] }} نقطة)
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        يتم اختيار {{ $raffle['slots'] }} فائزاً عشوائياً دون تكرار لاستكمال قائمة الفائزين العشرة.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-[11px] sm:text-xs">
                            <tr>
                                <th class="px-3 sm:px-4 py-3 text-right">#</th>
                                <th class="px-3 sm:px-4 py-3 text-right">الاسم</th>
                                <th class="px-3 sm:px-4 py-3 text-right">الهاتف</th>
                                <th class="px-3 sm:px-4 py-3 text-right hidden sm:table-cell">الولاية</th>
                                <th class="px-3 sm:px-4 py-3 text-right">الحالة</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(candidate, idx) in pool" :key="candidate.id">
                                <tr :class="drawnIds.includes(candidate.id) ? 'bg-emerald-50/70' : ''">
                                    <td class="px-3 sm:px-4 py-2.5 text-slate-500 font-bold" x-text="idx + 1"></td>
                                    <td class="px-3 sm:px-4 py-2.5 font-bold text-slate-900">
                                        <div x-text="candidate.name"></div>
                                        <div class="text-[11px] font-normal text-slate-500 sm:hidden" x-text="candidate.state_name"></div>
                                    </td>
                                    <td class="px-3 sm:px-4 py-2.5 font-mono" dir="ltr" x-text="hidePhone ? candidate.masked_phone : candidate.phone"></td>
                                    <td class="px-3 sm:px-4 py-2.5 text-xs text-slate-600 hidden sm:table-cell" x-text="candidate.state_name"></td>
                                    <td class="px-3 sm:px-4 py-2.5">
                                        <template x-if="drawnIds.includes(candidate.id)">
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold whitespace-nowrap">🎁 فاز بالقرعة</span>
                                        </template>
                                        <template x-if="!drawnIds.includes(candidate.id)">
                                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold whitespace-nowrap">بانتظار السحب</span>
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
            const seenConfirmed = new Set();
            const uniqueConfirmed = (config.confirmed || []).filter(c => {
                if (seenConfirmed.has(c.id)) return false;
                seenConfirmed.add(c.id);
                return true;
            });

            const seenPool = new Set();
            const uniquePool = (config.pool || []).filter(p => {
                if (seenConfirmed.has(p.id) || seenPool.has(p.id)) return false;
                seenPool.add(p.id);
                return true;
            });

            return {
                confirmed: uniqueConfirmed,
                pool: uniquePool,
                slotsCount: config.slotsCount || 0,
                hidePhone: true,
                isDrawing: false,
                isStageMode: false,
                slots: [],
                drawnIds: [],

                init() {
                    this.buildSlots();
                },

                buildSlots() {
                    const list = [];
                    const total = Math.min(10, this.confirmed.length + this.slotsCount);

                    for (let i = 0; i < total; i++) {
                        const index = i + 1;
                        if (i < this.confirmed.length) {
                            const c = this.confirmed[i];
                            list.push({
                                index,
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
                                index,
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

                usedWinnerIds() {
                    const used = new Set(this.drawnIds);
                    for (const c of this.confirmed) used.add(c.id);
                    for (const s of this.slots) {
                        if (s.winner && s.winner.id) used.add(s.winner.id);
                    }
                    return used;
                },

                remainingSlotsCount() {
                    return this.slots.filter(s => s.type === 'raffle' && !s.winner).length;
                },

                availablePool() {
                    const used = this.usedWinnerIds();
                    return this.pool.filter(p => !used.has(p.id));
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
                    if (slot.winner) return;

                    const available = this.availablePool();
                    if (available.length === 0) return;

                    const slotEl = document.getElementById('raffle-slot-' + slot.index);
                    if (slotEl) {
                        slotEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }

                    slot.rolling = true;
                    const steps = 14;

                    for (let step = 0; step < steps; step++) {
                        const preview = available[this.secureRandomIndex(available.length)];
                        slot.displayName = preview.name;
                        slot.displayState = preview.state_name;
                        slot.displayPoints = preview.points;
                        slot.displayPhone = preview.phone;
                        slot.displayMaskedPhone = preview.masked_phone;
                        await new Promise(r => setTimeout(r, 55 + step * 5));
                    }

                    // سحب فائز لم يظهر مسبقاً بأي حال من الأحوال
                    const freshAvailable = this.availablePool();
                    if (freshAvailable.length === 0) {
                        slot.rolling = false;
                        return;
                    }

                    const winner = freshAvailable[this.secureRandomIndex(freshAvailable.length)];
                    if (this.usedWinnerIds().has(winner.id)) {
                        slot.rolling = false;
                        return;
                    }

                    this.drawnIds.push(winner.id);
                    slot.rolling = false;
                    slot.winner = winner;
                    slot.displayName = winner.name;
                    slot.displayState = winner.state_name;
                    slot.displayPoints = winner.points;
                    slot.displayPhone = winner.phone;
                    slot.displayMaskedPhone = winner.masked_phone;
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
                                await new Promise(r => setTimeout(r, 220));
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
                        return 'bg-indigo-900/70 border-indigo-400 ring-2 ring-indigo-400/50 shadow-lg shadow-indigo-500/25 scale-[1.01]';
                    }
                    if (slot.winner) {
                        return 'bg-white/10 border-amber-400/45 shadow-lg';
                    }
                    return 'bg-white/[0.03] border-white/10';
                },

                badgeClass(slot) {
                    return slot.winner
                        ? 'bg-amber-400/20 border border-amber-300/40 text-amber-200'
                        : 'bg-white/10 text-slate-400';
                },

                toggleStageMode() {
                    this.isStageMode = !this.isStageMode;
                    document.body.classList.toggle('overflow-hidden', this.isStageMode);
                },
            };
        }
    </script>
</x-admin-layout>
