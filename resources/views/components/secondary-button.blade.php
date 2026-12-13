<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-700 font-semibold text-sm border border-slate-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
