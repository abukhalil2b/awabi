<div class="flex flex-col h-full">
    @php
        $canViewAttendanceAdmin = auth()->id() == 1 || in_array(auth()->user()?->app, ['super-admin', 'attendance-admin'], true);
        $homeRoute = auth()->user()?->app === 'remote-admin' ? route('admin.remote.questions.index') : route('admin.dashboard');
    @endphp
    <!-- Brand -->
    <div class="h-16 px-5 flex items-center justify-between border-b border-amber-400/20">
        <a href="{{ $homeRoute }}" class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-500/15 border border-amber-400/35 flex items-center justify-center p-1">
                <x-application-logo class="w-7 h-7 object-contain" />
            </div>
            <div>
                <div class="font-extrabold text-sm text-white leading-tight">المثقف الأول</div>
                <div class="text-[11px] text-amber-300 font-semibold">🌙 لوحة الإدارة الرمضانية</div>
            </div>
        </a>
        <button @click="mobileMenuOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-sm">
        @if($canViewAttendanceAdmin)
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>الرئيسية</span>
        </a>

        <div class="pt-4 pb-1.5 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
            المسابقة الجماهيرية
        </div>
        @endif

        @hasPermission('attendance.cate.index')
        <a href="{{ route('attendance.cate.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('attendance.*') ? 'bg-amber-500 text-slate-950 shadow-sm' : 'text-amber-300 hover:bg-amber-500/15 hover:text-amber-200' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>شاشة العرض والأسئلة</span>
        </a>
        @endhasPermission

        @hasPermission('attendance.roundplay.create')
        <a href="{{ route('admin.attendance.roundplay.create') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.attendance.roundplay.*') || request()->routeIs('admin.attendance.user_roundplay') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <span>الجولات</span>
        </a>
        @endhasPermission

        @hasPermission('attendance.user.create')
        <a href="{{ route('admin.attendance.user.create') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.attendance.user.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>المشاركون</span>
        </a>
        @endhasPermission

        @if($canViewAttendanceAdmin)
        <a href="{{ route('admin.team_registrations.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.team_registrations.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>طلبات تسجيل الفرق</span>
        </a>
        @endif

        @hasPermission('attendance.cate.create')
        <a href="{{ route('admin.attendance.cate.create') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.attendance.cate.*') || request()->routeIs('admin.attendance.question.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>التصنيفات والأسئلة</span>
        </a>
        @endhasPermission

        @hasPermission('remote.manage')
            <div class="pt-4 pb-1.5 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                المسابقة عن بُعد
            </div>

            <a href="{{ route('admin.remote.questions.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.remote.questions.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>الأسئلة اليومية</span>
            </a>

            <a href="{{ route('admin.remote.contestants.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.remote.contestants.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>متسابقو المسابقة عن بُعد</span>
            </a>

            <a href="{{ route('admin.remote.leaderboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.remote.leaderboard*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>الترتيب الشهري والفائزون</span>
            </a>

            <a href="{{ route('admin.remote.raffle') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.remote.raffle*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                <span>القرعة (10 فائزين)</span>
            </a>
        @endhasPermission

        @if(auth()->id() == 1)
            <div class="pt-4 pb-1.5 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                النظام والأرشيف
            </div>

            <a href="{{ route('admin.role.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.role*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>الأدوار والصلاحيات</span>
            </a>

            <a href="{{ route('questions_archive') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('questions_archive') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                <span>أرشيف الأسئلة</span>
            </a>
        @endif
    </nav>

    <!-- User Footer -->
    <div class="p-3 border-t border-slate-800 space-y-1">
        <a href="{{ route('admin.account.edit') }}"
           class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.account.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            <span>بيانات دخول الحساب</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>تسجيل الخروج</span>
            </button>
        </form>
    </div>
</div>
