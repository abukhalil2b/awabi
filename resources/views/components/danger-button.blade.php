<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white font-semibold text-sm rounded-xl shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 disabled:opacity-50 transition duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
