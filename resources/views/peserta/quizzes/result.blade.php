<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-black text-[#1E293B]">
            Hasil Kuis
        </h1>
    </x-slot>

    <div class="p-8 bg-[#F4F7FA] min-h-screen">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-8 text-center">
                <p class="text-xs font-black uppercase tracking-widest text-[#0F766E] mb-2">
                    Hasil Kuis
                </p>

                <h2 class="text-2xl font-black text-[#1E293B]">
                    {{ $materi->judul }}
                </h2>

                <div class="mt-8">
                    <div class="w-32 h-32 mx-auto rounded-full border-8 border-[#D9E2EC] flex items-center justify-center bg-[#F4F7FA]">
                        <span class="text-4xl font-black text-[#1D4ED8]">
                            {{ $result->nilai }}
                        </span>
                    </div>

                    <p class="text-sm text-[#64748B] mt-3">
                        Nilai Akhir
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white border border-[#D9E2EC] rounded-2xl p-6 text-center">
                    <p class="text-2xl font-black text-[#1E293B]">
                        {{ $result->total_soal }}
                    </p>

                    <p class="text-xs text-[#64748B] uppercase font-bold tracking-widest mt-1">
                        Total Soal
                    </p>
                </div>

                <div class="bg-white border border-[#D9E2EC] rounded-2xl p-6 text-center">
                    <p class="text-2xl font-black text-[#0F766E]">
                        {{ $result->jawaban_benar }}
                    </p>

                    <p class="text-xs text-[#64748B] uppercase font-bold tracking-widest mt-1">
                        Jawaban Benar
                    </p>
                </div>

                <div class="bg-white border border-[#D9E2EC] rounded-2xl p-6 text-center">
                    <p class="text-2xl font-black text-[#1D4ED8]">
                        {{ $result->dikerjakan_pada ? $result->dikerjakan_pada->format('d M Y') : '-' }}
                    </p>

                    <p class="text-xs text-[#64748B] uppercase font-bold tracking-widest mt-1">
                        Tanggal
                    </p>
                </div>
            </div>

            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-6">
                @if($result->nilai >= 80)
                    <h3 class="text-lg font-black text-[#0F766E] mb-2">
                        Sangat Baik
                    </h3>

                    <p class="text-sm text-[#64748B]">
                        Pemahaman kamu terhadap materi ini sudah sangat baik.
                    </p>
                @elseif($result->nilai >= 60)
                    <h3 class="text-lg font-black text-[#1D4ED8] mb-2">
                        Cukup Baik
                    </h3>

                    <p class="text-sm text-[#64748B]">
                        Kamu sudah memahami sebagian besar materi, tetapi masih bisa ditingkatkan.
                    </p>
                @else
                    <h3 class="text-lg font-black text-red-700 mb-2">
                        Perlu Belajar Lagi
                    </h3>

                    <p class="text-sm text-[#64748B]">
                        Silakan baca kembali materi sebelum mencoba mengerjakan kuis lagi.
                    </p>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('peserta.materi.show', $materi->id) }}"
                   class="bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-6 py-3 rounded-xl text-sm transition text-center">
                    Kembali ke Materi
                </a>

                <a href="{{ route('peserta.quiz.show', $materi->id) }}"
                   class="bg-white border border-[#D9E2EC] text-[#1E293B] font-bold px-6 py-3 rounded-xl text-sm transition text-center">
                    Kerjakan Lagi
                </a>
            </div>

        </div>
    </div>
</x-app-layout>