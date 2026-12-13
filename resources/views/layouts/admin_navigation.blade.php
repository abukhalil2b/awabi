<header class="sticky top-0 z-30 h-16 bg-white/90 backdrop-blur border-b border-amber-300/60 px-4 sm:px-6 flex items-center justify-between print:hidden print_hidden">
    <div class="flex items-center gap-3">
        <!-- Mobile Drawer Button -->
        <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            type="button"
            class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-slate-600 hover:bg-slate-100 focus:outline-none"
            aria-label="القائمة"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div class="flex items-center gap-2 lg:hidden">
            <x-application-logo class="h-8 w-8 object-contain" />
            <span class="font-bold text-slate-900 text-sm">المثقف الأول</span>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <x-ramadan-badge text="رمضان مبارك" theme="light" class="hidden md:inline-flex" />
        <a href="{{ route('admin.account.edit') }}" title="تغيير بيانات دخول الحساب" class="hidden sm:flex items-center gap-2.5 bg-slate-100/80 hover:bg-indigo-50 px-3 py-1.5 rounded-full border border-slate-200/70 transition">
            <div class="w-7 h-7 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                {{ mb_substr(Auth::user()->name ?? 'إ', 0, 1) }}
            </div>
            <span class="text-xs font-bold text-slate-700">{{ Auth::user()->name }}</span>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="sm:hidden">
            @csrf
            <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-800 px-2.5 py-1.5 rounded-lg bg-rose-50">
                خروج
            </button>
        </form>
    </div>
</header>
