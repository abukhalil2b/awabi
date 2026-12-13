<a href="{{ route('attendance.question.index', $cate->id) }}"
   class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-900/80 via-slate-900/90 to-slate-950 border border-white/15 hover:border-amber-400/70 shadow-xl hover:shadow-amber-500/10 p-8 min-h-[11rem] flex flex-col justify-center items-center text-center transition duration-200 hover:-translate-y-1">
    <div class="absolute inset-0 bg-gradient-to-tr from-amber-500/0 via-amber-500/0 to-amber-500/10 opacity-0 group-hover:opacity-100 transition duration-300"></div>
    <span class="relative text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white group-hover:text-amber-300 transition">
        {{ $cate->title }}
    </span>
</a>
