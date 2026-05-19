<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-black text-[#1E293B]">Dashboard Mentor</h1></x-slot>
    <div class="p-8">
        <section class="bg-white border border-[#D9E2EC] rounded-2xl p-8 mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div><p class="text-[#0F766E] text-sm font-bold mb-2">Area Mentor</p><h2 class="text-3xl font-black text-[#1E293B] mb-2">Kelola Materi Pembelajaran</h2><p class="text-[#64748B] max-w-md">Buat dan kelola materi pembelajaran untuk peserta CyberLearn.</p></div>
            <a href="{{ route('mentor.materi.create') }}" class="inline-flex items-center justify-center bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-6 py-3 rounded-xl transition text-sm">Buat Materi Baru</a>
        </section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('mentor.materi.index') }}" class="bg-white border border-[#D9E2EC] rounded-2xl p-6 hover:border-[#1D4ED8] transition"><h3 class="font-black text-[#1E293B] mb-1">Daftar Materi</h3><p class="text-[#64748B] text-sm">Lihat, edit, dan hapus semua materi yang telah kamu buat.</p></a>
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-6"><h3 class="font-black text-[#1E293B] mb-1">Total Materi</h3><p class="text-3xl font-black text-[#0F766E]">{{ $totalMateri ?? 0 }}</p></div>
        </div>
    </div>
</x-app-layout>
