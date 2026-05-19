<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-black text-[#1E293B]">Katalog Materi</h1></x-slot>

    <div class="p-8">
        <section class="bg-white border border-[#D9E2EC] rounded-2xl p-8 mb-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                <div>
                    <p class="text-[#0F766E] text-sm font-bold mb-2">CyberLearn</p>
                    <h1 class="text-4xl font-black text-[#1E293B] mb-3">Katalog Materi</h1>
                    <p class="text-[#64748B] text-base max-w-lg">Pelajari keamanan siber dari para mentor. Pilih materi dan mulai belajar sekarang.</p>
                </div>
                <div class="bg-[#F4F7FA] border border-[#D9E2EC] rounded-xl px-5 py-3 text-center"><p class="text-2xl font-black text-[#1D4ED8]">{{ $materis->count() }}</p><p class="text-xs text-[#64748B] font-medium">Total Materi</p></div>
            </div>
        </section>

        @if($materis->isEmpty())
            <div class="rounded-2xl border border-[#D9E2EC] bg-white p-20 text-center"><p class="text-[#1E293B] font-black text-xl">Belum ada materi tersedia</p><p class="text-[#64748B] text-sm mt-2">Tunggu mentor menambahkan materi baru.</p></div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($materis as $m)
                <a href="{{ route('peserta.materi.show', $m->id) }}" class="bg-white border border-[#D9E2EC] rounded-2xl p-6 hover:border-[#1D4ED8] transition flex flex-col">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#1D4ED8] border border-blue-100 flex items-center justify-center mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25A2.25 2.25 0 0 1 6.75 3h10.5A2.25 2.25 0 0 1 19.5 5.25v15l-7.5-3-7.5 3v-15Z"/></svg>
                    </div>
                    <h3 class="font-black text-[#1E293B] text-lg leading-snug mb-2 line-clamp-2">{{ $m->judul }}</h3>
                    <p class="text-[#64748B] text-sm line-clamp-2 flex-1 leading-relaxed">{{ $m->deskripsi ?: 'Klik untuk membaca materi ini.' }}</p>
                    <div class="mt-5 pt-4 border-t border-[#D9E2EC] flex items-center justify-between"><span class="text-xs text-[#64748B] font-medium">{{ $m->user->name ?? '-' }}</span><span class="text-xs text-[#64748B]">{{ $m->created_at->diffForHumans() }}</span></div>
                    <div class="mt-5 w-full bg-[#1D4ED8] hover:bg-blue-800 text-white text-sm font-black py-3 rounded-xl text-center transition">Baca Materi</div>
                </a>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
