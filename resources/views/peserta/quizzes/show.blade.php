<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-black text-[#1E293B]">
            Kuis Materi
        </h1>
    </x-slot>

    <div class="p-8 bg-[#F4F7FA] min-h-screen">
        <div class="max-w-3xl mx-auto space-y-6">

            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-8">
                <p class="text-xs font-black uppercase tracking-widest text-[#0F766E] mb-2">
                    Kuis
                </p>

                <h2 class="text-2xl font-black text-[#1E293B]">
                    {{ $materi->judul }}
                </h2>

                <p class="text-sm text-[#64748B] mt-2">
                    Jawab semua pertanyaan berikut untuk mendapatkan nilai.
                </p>
            </div>

            @if($quizzes->isEmpty())
                <div class="bg-white border border-[#D9E2EC] rounded-2xl p-10 text-center">
                    <h3 class="text-base font-black text-[#1E293B] mb-2">
                        Kuis belum tersedia
                    </h3>

                    <p class="text-sm text-[#64748B] mb-5">
                        Belum ada soal kuis untuk materi ini.
                    </p>

                    <a href="{{ route('peserta.materi.show', $materi->id) }}"
                       class="inline-flex bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-5 py-3 rounded-xl text-sm transition">
                        Kembali ke Materi
                    </a>
                </div>
            @else
                <form method="POST" action="{{ route('peserta.quiz.submit', $materi->id) }}" class="space-y-5">
                    @csrf

                    @foreach($quizzes as $index => $quiz)
                        <div class="bg-white border border-[#D9E2EC] rounded-2xl p-6">
                            <p class="text-xs font-black text-[#0F766E] uppercase tracking-widest mb-2">
                                Soal {{ $index + 1 }}
                            </p>

                            <h3 class="text-base font-black text-[#1E293B] mb-5 leading-relaxed">
                                {{ $quiz->pertanyaan }}
                            </h3>

                            <div class="space-y-3">
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#D9E2EC] bg-[#F4F7FA] hover:border-[#1D4ED8] cursor-pointer transition">
                                    <input 
                                        type="radio"
                                        name="answers[{{ $quiz->id }}]"
                                        value="A"
                                        class="text-[#1D4ED8] focus:ring-[#1D4ED8]"
                                        required
                                    >

                                    <span class="text-sm font-black text-[#1E293B]">A.</span>
                                    <span class="text-sm text-[#64748B]">{{ $quiz->opsi_a }}</span>
                                </label>

                                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#D9E2EC] bg-[#F4F7FA] hover:border-[#1D4ED8] cursor-pointer transition">
                                    <input 
                                        type="radio"
                                        name="answers[{{ $quiz->id }}]"
                                        value="B"
                                        class="text-[#1D4ED8] focus:ring-[#1D4ED8]"
                                        required
                                    >

                                    <span class="text-sm font-black text-[#1E293B]">B.</span>
                                    <span class="text-sm text-[#64748B]">{{ $quiz->opsi_b }}</span>
                                </label>

                                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#D9E2EC] bg-[#F4F7FA] hover:border-[#1D4ED8] cursor-pointer transition">
                                    <input 
                                        type="radio"
                                        name="answers[{{ $quiz->id }}]"
                                        value="C"
                                        class="text-[#1D4ED8] focus:ring-[#1D4ED8]"
                                        required
                                    >

                                    <span class="text-sm font-black text-[#1E293B]">C.</span>
                                    <span class="text-sm text-[#64748B]">{{ $quiz->opsi_c }}</span>
                                </label>

                                <label class="flex items-center gap-3 p-4 rounded-xl border border-[#D9E2EC] bg-[#F4F7FA] hover:border-[#1D4ED8] cursor-pointer transition">
                                    <input 
                                        type="radio"
                                        name="answers[{{ $quiz->id }}]"
                                        value="D"
                                        class="text-[#1D4ED8] focus:ring-[#1D4ED8]"
                                        required
                                    >

                                    <span class="text-sm font-black text-[#1E293B]">D.</span>
                                    <span class="text-sm text-[#64748B]">{{ $quiz->opsi_d }}</span>
                                </label>
                            </div>
                        </div>
                    @endforeach

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="submit"
                                class="bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-6 py-3 rounded-xl text-sm transition">
                            Kirim Jawaban
                        </button>

                        <a href="{{ route('peserta.materi.show', $materi->id) }}"
                           class="bg-white border border-[#D9E2EC] text-[#1E293B] font-bold px-6 py-3 rounded-xl text-sm transition text-center">
                            Kembali
                        </a>
                    </div>
                </form>
            @endif

        </div>
    </div>
</x-app-layout>