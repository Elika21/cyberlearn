<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-black text-[#1E293B]">Dashboard Peserta</h1></x-slot>

    <div class="p-8">
        <section class="bg-white border border-[#D9E2EC] rounded-2xl p-8 mb-8">
            <p class="text-[#0F766E] text-sm font-bold mb-2">CyberLearn Peserta</p>
            <h2 class="text-3xl font-black text-[#1E293B] mb-2">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="text-[#64748B] max-w-2xl">Lanjutkan belajar keamanan siber melalui materi yang sudah disiapkan mentor.</p>
        </section>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-5"><p class="text-2xl font-black text-[#1D4ED8]">{{ $totalMateri ?? 0 }}</p><p class="text-xs text-[#64748B] font-semibold uppercase tracking-wide">Total Materi</p></div>
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-5"><p class="text-2xl font-black text-[#0F766E]">{{ $totalMentor ?? 0 }}</p><p class="text-xs text-[#64748B] font-semibold uppercase tracking-wide">Total Mentor</p></div>
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-5"><p class="text-2xl font-black text-[#0B1F33]">{{ $totalPeserta ?? 0 }}</p><p class="text-xs text-[#64748B] font-semibold uppercase tracking-wide">Total Peserta</p></div>
        </div>

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-black text-[#1E293B]">Materi Terbaru</h2>
            <a href="{{ route('peserta.materi') }}" class="text-sm text-[#1D4ED8] font-bold hover:text-blue-800">Lihat Semua</a>
        </div>

        @if(($materis ?? collect())->isEmpty())
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-10 text-center"><p class="text-[#64748B] font-bold">Belum ada materi tersedia.</p></div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($materis as $m)
                    <a href="{{ route('peserta.materi.show', $m->id) }}" class="bg-white border border-[#D9E2EC] rounded-2xl p-6 hover:border-[#1D4ED8] transition">
                        <h3 class="font-black text-[#1E293B] mb-2 line-clamp-2">{{ $m->judul }}</h3>
                        <p class="text-sm text-[#64748B] line-clamp-2 mb-4">{{ $m->deskripsi ?: 'Klik untuk membaca materi ini.' }}</p>
                        <p class="text-xs text-[#64748B]">Mentor: {{ $m->user->name ?? '-' }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
