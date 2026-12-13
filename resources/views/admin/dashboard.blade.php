<x-admin-layout>
    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-l from-indigo-950 via-slate-900 to-indigo-950 ramadan-pattern-dark text-white p-6 sm:p-8 shadow-lg border border-amber-400/30 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <svg aria-hidden="true" class="pointer-events-none absolute -left-4 -bottom-4 w-32 h-32 text-amber-300/10" viewBox="0 0 24 24" fill="currentColor">
                <path d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z"/>
            </svg>
            <div class="relative">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs font-bold mb-3">
                    🌙 رمضان مبارك • لوحة التحكم الرئيسية
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold">مرحباً، {{ $user->name }}</h1>
                <p class="text-sm text-indigo-200/80 mt-1">إدارة مسابقة المثقف الأول الرمضانية — التصنيفات، الأسئلة، الجولات، والمشاركين</p>
            </div>

            @hasPermission('attendance.cate.index')
                <a href="{{ route('attendance.cate.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-sm shadow-lg shadow-amber-500/20 transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>فتح شاشة العرض المباشر</span>
                </a>
            @endhasPermission
        </div>

        <!-- Active Roundplay Highlight -->
        @if($activeRoundplay)
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-emerald-700">الجولة المفعّلة حالياً</div>
                        <div class="text-lg font-extrabold text-slate-900">{{ $activeRoundplay->title }}</div>
                        <div class="text-xs text-slate-600">عدد المشاركين المسجلين: <span class="font-bold">{{ $activeRoundplay->users_count }}</span></div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    @hasPermission('attendance.roundplay.result')
                        <a href="{{ route('attendance.roundplay.result') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                            لوحة النتائج
                        </a>
                    @endhasPermission
                    @hasPermission('attendance.roundplay.answer.index')
                        <a href="{{ route('attendance.roundplay.answer.index') }}" class="px-4 py-2 rounded-xl bg-white border border-emerald-300 text-emerald-800 hover:bg-emerald-100 text-xs font-bold transition">
                            إجابات الجولة
                        </a>
                    @endhasPermission
                </div>
            </div>
        @else
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-center justify-between gap-3">
                <div class="text-sm font-semibold text-amber-900">لا توجد جولة مفعّلة حالياً — قم بتفعيل جولة قبل بدء المسابقة.</div>
                @hasPermission('attendance.roundplay.create')
                    <a href="{{ route('admin.attendance.roundplay.create') }}" class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shrink-0">إدارة الجولات</a>
                @endhasPermission
            </div>
        @endif

        <!-- KPI Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">الأسئلة النشطة</div>
                <div class="text-3xl font-black text-indigo-700 mt-1">{{ $stats['questions_total'] }}</div>
                <div class="text-xs text-slate-500 mt-1">جاهز: {{ $stats['questions_ready'] }} • مفتوح: {{ $stats['questions_open'] }}</div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">التصنيفات</div>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $stats['cates'] }}</div>
                <div class="text-xs text-slate-500 mt-1">فئات المسابقة الحضورية</div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">المشاركون</div>
                <div class="text-3xl font-black text-emerald-600 mt-1">{{ $stats['participants'] }}</div>
                <div class="text-xs text-slate-500 mt-1">حسابات المتسابقين</div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">الجولات / الأرشيف</div>
                <div class="text-3xl font-black text-amber-600 mt-1">{{ $stats['roundplays'] }}</div>
                <div class="text-xs text-slate-500 mt-1">أسئلة مؤرشفة: {{ $stats['questions_archive'] }}</div>
            </div>
        </div>

        <!-- Quick Shortcuts -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @hasPermission('attendance.cate.create')
                <a href="{{ route('admin.attendance.cate.create') }}" class="group bg-white rounded-2xl border border-slate-200 hover:border-indigo-400 p-5 shadow-sm hover:shadow transition flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-900 group-hover:text-indigo-700">التصنيفات والأسئلة</div>
                        <div class="text-xs text-slate-500 mt-1">إضافة وتعديل بنك الأسئلة والتصنيفات</div>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">←</span>
                </a>
            @endhasPermission

            @hasPermission('attendance.roundplay.create')
                <a href="{{ route('admin.attendance.roundplay.create') }}" class="group bg-white rounded-2xl border border-slate-200 hover:border-indigo-400 p-5 shadow-sm hover:shadow transition flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-900 group-hover:text-indigo-700">إدارة الجولات</div>
                        <div class="text-xs text-slate-500 mt-1">إنشاء جولة وتفعيلها وتحديد المشاركين</div>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">←</span>
                </a>
            @endhasPermission

            @hasPermission('attendance.user.create')
                <a href="{{ route('admin.attendance.user.create') }}" class="group bg-white rounded-2xl border border-slate-200 hover:border-indigo-400 p-5 shadow-sm hover:shadow transition flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-900 group-hover:text-indigo-700">إدارة المشاركين</div>
                        <div class="text-xs text-slate-500 mt-1">عرض الحسابات، طباعة البطاقات، وتغيير كلمات المرور</div>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">←</span>
                </a>
            @endhasPermission
        </div>
    </div>
</x-admin-layout>
