@if (session('status'))
    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-bold print:hidden">
        {{ session('status') }}
    </div>
@endif
@if (session('error'))
    <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-bold print:hidden">
        {{ session('error') }}
    </div>
@endif

<nav class="flex flex-wrap gap-2 print:hidden">
    @foreach ([
        'admin.remote.questions.*' => ['admin.remote.questions.index', 'الأسئلة اليومية'],
        'admin.remote.contestants.*' => ['admin.remote.contestants.index', 'المتسابقون'],
        'admin.remote.leaderboard*' => ['admin.remote.leaderboard', 'الترتيب الشهري والفائزون'],
        'admin.remote.raffle*' => ['admin.remote.raffle', 'القرعة (10 فائزين)'],
    ] as $pattern => [$routeName, $label])
        <a href="{{ route($routeName) }}"
            class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs($pattern) ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
            {{ $label }}
        </a>
    @endforeach
    <a href="{{ route('remote.register') }}" target="_blank"
        class="px-4 py-2 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-500 hover:bg-slate-100">
        رابط تسجيل المتسابقين ↗
    </a>
</nav>
