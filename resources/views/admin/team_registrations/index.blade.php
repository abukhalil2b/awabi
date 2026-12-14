<x-admin-layout>
    <div
        x-data="{
            search: '',
            copied: false,
            copiedLink: false,
            leaders: @js($registrations->pluck('leader_name')->values()),
            copyLeaders() {
                navigator.clipboard.writeText(this.leaders.join('\n')).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            },
            copyJoinLink() {
                navigator.clipboard.writeText('{{ route('team.register.create') }}').then(() => {
                    this.copiedLink = true;
                    setTimeout(() => this.copiedLink = false, 2000);
                });
            }
        }"
        class="space-y-6"
    >
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">طلبات تسجيل الفرق الحضورية</h1>
                <p class="text-xs text-slate-500 mt-1">إجمالي الفرق المسجّلة: <span class="font-bold text-indigo-700">{{ $registrations->count() }}</span></p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-text-input x-model="search" type="search" placeholder="بحث باسم رئيس الفريق أو الهاتف..." class="w-56" />

                <x-secondary-button @click="copyJoinLink()">
                    <span x-text="copiedLink ? '✓ تم نسخ رابط الإعلان' : 'نسخ رابط صفحة التسجيل'"></span>
                </x-secondary-button>

                @if($registrations->isNotEmpty())
                    <x-primary-button type="button" @click="copyLeaders()">
                        <span x-text="copied ? '✓ تم نسخ أسماء الرؤساء' : 'نسخ أسماء رؤساء الفرق للقرعة'"></span>
                    </x-primary-button>
                @endif
            </div>
        </div>

        @if(session('status'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-semibold">
                {{ session('status') }}
            </div>
        @endif

        <!-- Registration Open/Close Toggle -->
        <div class="rounded-2xl border p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 {{ $registrationOpen ? 'bg-emerald-50/70 border-emerald-200' : 'bg-rose-50/70 border-rose-200' }}">
            <div class="flex items-center gap-3">
                <span class="w-3 h-3 rounded-full shrink-0 {{ $registrationOpen ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                <div>
                    <div class="text-sm font-extrabold {{ $registrationOpen ? 'text-emerald-900' : 'text-rose-900' }}">
                        حالة صفحة التسجيل (/join): {{ $registrationOpen ? 'مفتوحة لاستقبال الفرق' : 'مغلقة حالياً' }}
                    </div>
                    <p class="text-xs {{ $registrationOpen ? 'text-emerald-700' : 'text-rose-700' }} mt-0.5">
                        {{ $registrationOpen ? 'يمكن للجمهور حالياً تسجيل فرق جديدة عبر رابط التسجيل.' : 'لن يتمكن الجمهور من إرسال طلبات تسجيل جديدة حتى إعادة فتح التسجيل.' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.team_registrations.toggle_status') }}" method="POST" class="shrink-0">
                @csrf
                @if($registrationOpen)
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition">
                        إغلاق التسجيل
                    </button>
                @else
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm transition">
                        فتح التسجيل
                    </button>
                @endif
            </form>
        </div>

        <!-- Admin-Controlled Public Announcement -->
        <form action="{{ route('admin.team_registrations.announcement') }}" method="POST" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-3">
            @csrf
            <div class="flex items-center justify-between gap-2">
                <label for="announcement" class="text-sm font-extrabold text-slate-900">نص الإعلان الظاهر في صفحة التسجيل (/join)</label>
                <span class="text-xs text-slate-400">اتركه فارغاً لإخفاء الإعلان</span>
            </div>
            <textarea
                id="announcement"
                name="announcement"
                rows="3"
                placeholder="اكتب هنا نص الإعلان الذي ترغب بنشره للجمهور في صفحة التسجيل..."
                class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500"
            >{{ $announcement }}</textarea>
            <div class="flex justify-end">
                <x-primary-button type="submit">حفظ نص الإعلان</x-primary-button>
            </div>
        </form>

        @if($registrations->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center space-y-2">
                <div class="text-4xl">📋</div>
                <div class="text-base font-bold text-slate-800">لا توجد فرق مسجّلة حتى الآن</div>
                <p class="text-xs text-slate-500">انشر الرابط العام للجمهور: <span class="font-mono font-bold text-indigo-700">{{ route('team.register.create') }}</span></p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($registrations as $team)
                    @php
                        $blob = mb_strtolower($team->leader_name . ' ' . $team->leader_phone . ' ' . $team->member_1 . ' ' . $team->member_2 . ' ' . ($team->member_3 ?? ''));
                    @endphp
                    <div
                        x-show="search.trim() === '' || @js($blob).includes(search.trim().toLowerCase())"
                        class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-3"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-extrabold">#{{ $team->id }}</span>
                                    <h2 class="text-base font-extrabold text-slate-900">{{ $team->leader_name }}</h2>
                                </div>
                                <div class="flex flex-wrap gap-3 text-xs text-slate-600 mt-1.5">
                                    <span>📱 <strong dir="ltr">{{ $team->leader_phone }}</strong></span>
                                    <span>🎂 العمر: <strong>{{ $team->leader_age }}</strong></span>
                                    <span class="text-emerald-700 font-bold">✓ موافق على السياسة</span>
                                </div>
                            </div>

                            <form action="{{ route('admin.team_registrations.destroy', $team->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف بيانات هذا الفريق؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
                                    حذف
                                </button>
                            </form>
                        </div>

                        <div class="pt-2 border-t border-slate-100 flex flex-wrap gap-2 text-xs">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-semibold">1. {{ $team->member_1 }}</span>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-semibold">2. {{ $team->member_2 }}</span>
                            @if($team->member_3)
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-semibold">3. {{ $team->member_3 }}</span>
                            @endif
                        </div>

                        <div class="text-[11px] text-slate-400">
                            تاريخ التسجيل: {{ $team->created_at?->format('Y-m-d H:i') }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-admin-layout>
