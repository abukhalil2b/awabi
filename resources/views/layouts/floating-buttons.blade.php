<div x-data="{ open: false }" class="fixed left-6 bottom-6 z-50 flex flex-col items-end gap-2">
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        class="flex flex-wrap items-center gap-2 bg-slate-900/90 backdrop-blur-md p-2 rounded-2xl border border-white/15 shadow-2xl"
    >
        <x-button-link-down href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
            الإدارة
        </x-button-link-down>

        <x-button-link-down href="{{ route('attendance.cate.index') }}" :active="request()->routeIs('attendance.cate.index')">
            التصنيفات
        </x-button-link-down>

        <x-button-link-down href="{{ route('attendance.roundplay.result') }}" :active="request()->routeIs('attendance.roundplay.result')">
            النتائج
        </x-button-link-down>

        <x-button-link-down href="{{ route('attendance.roundplay.answer.index') }}" :active="request()->routeIs('attendance.roundplay.answer.index')">
            أسئلة الجولة
        </x-button-link-down>
    </div>

    <button
        type="button"
        x-on:click="open = !open"
        x-on:click.outside="open = false"
        class="w-12 h-12 rounded-2xl bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/25 flex items-center justify-center transition transform hover:scale-105 cursor-pointer"
        title="قائمة التنقل السريع"
    >
        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
        <svg x-cloak x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>
