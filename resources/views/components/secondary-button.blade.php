<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-[#D9E2EC] rounded-xl font-semibold text-xs text-[#1E293B] uppercase tracking-widest hover:bg-[#F4F7FA] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:ring-offset-2 transition']) }}>
    {{ $slot }}
</button>
