<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-black text-[#1E293B]">Dashboard Admin</h1></x-slot>

    <div class="p-8">
        <section class="bg-white border border-[#D9E2EC] rounded-2xl p-8 mb-8">
            <p class="text-[#0F766E] text-sm font-bold mb-2">Panel Kontrol</p>
            <h2 class="text-3xl font-black text-[#1E293B] mb-2">CyberLearn Admin</h2>
            <p class="text-[#64748B] max-w-2xl">Kelola pengguna, pantau materi pembelajaran, dan jaga akses platform.</p>
        </section>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-5"><p class="text-2xl font-black text-[#1D4ED8]">{{ $totalUser }}</p><p class="text-xs text-[#64748B] font-semibold uppercase tracking-wide">Total Pengguna</p></div>
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-5"><p class="text-2xl font-black text-[#0F766E]">{{ $totalMentor }}</p><p class="text-xs text-[#64748B] font-semibold uppercase tracking-wide">Total Mentor</p></div>
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-5"><p class="text-2xl font-black text-[#0B1F33]">{{ $totalPeserta }}</p><p class="text-xs text-[#64748B] font-semibold uppercase tracking-wide">Total Peserta</p></div>
        </div>

        <h2 class="text-base font-black text-[#1E293B] mb-4">Akses Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('admin.users.index') }}" class="bg-white border border-[#D9E2EC] rounded-2xl p-6 hover:border-[#1D4ED8] transition"><h3 class="font-black text-[#1E293B] mb-1">Kelola User</h3><p class="text-[#64748B] text-sm">Tambah, edit, hapus, dan atur role pengguna platform.</p></a>
            <a href="{{ route('admin.laporan') }}" class="bg-white border border-[#D9E2EC] rounded-2xl p-6 hover:border-[#0F766E] transition"><h3 class="font-black text-[#1E293B] mb-1">Laporan Pembelajaran</h3><p class="text-[#64748B] text-sm">Pantau semua materi yang telah dipublikasikan mentor.</p></a>
        </div>
    </div>
</x-app-layout>
