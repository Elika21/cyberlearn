<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#1D4ED8] border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:ring-offset-2 transition']) }}>
    {{ $slot }}
</button>
