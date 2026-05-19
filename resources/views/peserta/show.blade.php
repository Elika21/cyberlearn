<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-black text-[#1E293B]">Detail Materi</h1>
    </x-slot>

    <div class="p-8">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-8">
                <p class="text-xs font-black uppercase tracking-widest text-[#0F766E] mb-2">
                    Materi Pembelajaran
                </p>

                <h2 class="text-3xl font-black text-[#1E293B]">
                    {{ $materi->judul }}
                </h2>

                <p class="text-[#64748B] text-sm mt-3 leading-relaxed">
                    {{ $materi->deskripsi }}
                </p>

                <div class="flex flex-wrap gap-3 mt-6">
                    @if($materi->konten)
                        <a href="{{ asset('storage/' . $materi->konten) }}"
                           target="_blank"
                           class="inline-flex items-center justify-center bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-5 py-3 rounded-xl text-sm transition">
                            Buka Modul
                        </a>
                    @endif

                    @if($materi->video_url)
                        <a href="{{ $materi->video_url }}"
                           target="_blank"
                           class="inline-flex items-center justify-center bg-white border border-[#D9E2EC] text-[#1E293B] hover:bg-[#F4F7FA] font-black px-5 py-3 rounded-xl text-sm transition">
                            Lihat Video
                        </a>
                    @endif

                    <a href="{{ route('peserta.quiz.show', $materi->id) }}"
                       class="inline-flex items-center justify-center bg-[#0F766E] hover:bg-teal-800 text-white font-black px-5 py-3 rounded-xl text-sm transition">
                        Kerjakan Kuis
                    </a>
                </div>
            </div>

            <a href="{{ route('peserta.materi') }}"
               class="inline-flex text-sm font-bold text-[#64748B] hover:text-[#1D4ED8] transition">
                Kembali ke Katalog Materi
            </a>

        </div>
    </div>
</x-app-layout>