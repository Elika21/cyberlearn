<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-black text-[#1E293B]">
            Kelola Kuis
        </h1>
    </x-slot>

    <div class="p-8 bg-[#F4F7FA] min-h-screen">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-[#0F766E] mb-2">
                            Materi
                        </p>

                        <h2 class="text-2xl font-black text-[#1E293B]">
                            {{ $materi->judul }}
                        </h2>

                        <p class="text-sm text-[#64748B] mt-1">
                            Kelola soal kuis dan lihat nilai peserta untuk materi ini.
                        </p>
                    </div>

                    <a href="{{ route('mentor.quizzes.create', $materi->id) }}"
                       class="inline-flex items-center justify-center bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-5 py-3 rounded-xl text-sm transition">
                        Tambah Soal
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="p-4 bg-teal-50 border border-teal-100 text-[#0F766E] rounded-xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            {{-- DAFTAR SOAL --}}
            <div class="bg-white border border-[#D9E2EC] rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#D9E2EC] flex items-center justify-between">
                    <h3 class="text-sm font-black text-[#1E293B]">
                        Daftar Soal
                    </h3>

                    <span class="text-xs font-bold text-[#64748B]">
                        Total: {{ $quizzes->count() }} soal
                    </span>
                </div>

                @if($quizzes->isEmpty())
                    <div class="p-10 text-center">
                        <h3 class="text-base font-black text-[#1E293B] mb-2">
                            Belum ada soal kuis
                        </h3>

                        <p class="text-sm text-[#64748B] mb-5">
                            Silakan tambah soal pertama untuk materi ini.
                        </p>

                        <a href="{{ route('mentor.quizzes.create', $materi->id) }}"
                           class="inline-flex items-center justify-center bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-5 py-3 rounded-xl text-sm transition">
                            Tambah Soal
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-[#D9E2EC]">
                        @foreach($quizzes as $index => $quiz)
                            <div class="p-6">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">
                                    <div class="flex-1">
                                        <p class="text-xs font-black text-[#0F766E] uppercase tracking-widest mb-2">
                                            Soal {{ $index + 1 }}
                                        </p>

                                        <h3 class="text-base font-black text-[#1E293B] mb-4 leading-relaxed">
                                            {{ $quiz->pertanyaan }}
                                        </h3>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                            <div class="p-3 rounded-xl border border-[#D9E2EC] bg-[#F4F7FA] text-[#1E293B]">
                                                <span class="font-black">A.</span> {{ $quiz->opsi_a }}
                                            </div>

                                            <div class="p-3 rounded-xl border border-[#D9E2EC] bg-[#F4F7FA] text-[#1E293B]">
                                                <span class="font-black">B.</span> {{ $quiz->opsi_b }}
                                            </div>

                                            <div class="p-3 rounded-xl border border-[#D9E2EC] bg-[#F4F7FA] text-[#1E293B]">
                                                <span class="font-black">C.</span> {{ $quiz->opsi_c }}
                                            </div>

                                            <div class="p-3 rounded-xl border border-[#D9E2EC] bg-[#F4F7FA] text-[#1E293B]">
                                                <span class="font-black">D.</span> {{ $quiz->opsi_d }}
                                            </div>
                                        </div>

                                        <p class="mt-4 text-sm text-[#64748B]">
                                            Jawaban benar:
                                            <span class="font-black text-[#0F766E]">
                                                {{ $quiz->jawaban_benar }}
                                            </span>
                                        </p>
                                    </div>

                                    <form method="POST"
                                          action="{{ route('mentor.quizzes.destroy', [$materi->id, $quiz->id]) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-50 hover:bg-red-100 border border-red-100 text-red-700 font-bold px-4 py-2 rounded-xl text-sm transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- HASIL NILAI PESERTA --}}
            <div class="bg-white border border-[#D9E2EC] rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#D9E2EC] flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-black text-[#1E293B]">
                            Hasil Kuis Peserta
                        </h3>

                        <p class="text-xs text-[#64748B] mt-1">
                            Nilai peserta yang sudah mengerjakan kuis pada materi ini.
                        </p>
                    </div>

                    <span class="text-xs font-bold text-[#64748B]">
                        Total: {{ $results->count() }} hasil
                    </span>
                </div>

                @if($results->isEmpty())
                    <div class="p-10 text-center">
                        <h3 class="text-base font-black text-[#1E293B] mb-2">
                            Belum ada hasil kuis
                        </h3>

                        <p class="text-sm text-[#64748B]">
                            Belum ada peserta yang mengerjakan kuis ini.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-[#F4F7FA] border-b border-[#D9E2EC]">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">
                                        Peserta
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">
                                        Email
                                    </th>
                                    <th class="px-6 py-4 text-center text-xs font-black uppercase tracking-widest text-[#64748B]">
                                        Benar
                                    </th>
                                    <th class="px-6 py-4 text-center text-xs font-black uppercase tracking-widest text-[#64748B]">
                                        Total
                                    </th>
                                    <th class="px-6 py-4 text-center text-xs font-black uppercase tracking-widest text-[#64748B]">
                                        Nilai
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">
                                        Tanggal
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#D9E2EC]">
                                @foreach($results as $result)
                                    <tr class="hover:bg-[#F4F7FA] transition">
                                        <td class="px-6 py-4">
                                            <div class="font-black text-[#1E293B]">
                                                {{ $result->user->name ?? 'User dihapus' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-[#64748B]">
                                            {{ $result->user->email ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-center font-bold text-[#0F766E]">
                                            {{ $result->jawaban_benar }}
                                        </td>

                                        <td class="px-6 py-4 text-center font-bold text-[#1E293B]">
                                            {{ $result->total_soal }}
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            @if($result->nilai >= 80)
                                                <span class="inline-flex px-3 py-1 rounded-full bg-teal-50 text-[#0F766E] border border-teal-100 text-xs font-black">
                                                    {{ $result->nilai }}
                                                </span>
                                            @elseif($result->nilai >= 60)
                                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-50 text-[#1D4ED8] border border-blue-100 text-xs font-black">
                                                    {{ $result->nilai }}
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-100 text-xs font-black">
                                                    {{ $result->nilai }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-[#64748B]">
                                            {{ $result->dikerjakan_pada ? $result->dikerjakan_pada->format('d M Y H:i') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <a href="{{ route('mentor.materi.index') }}"
               class="inline-flex items-center text-sm font-bold text-[#64748B] hover:text-[#1D4ED8] transition">
                Kembali ke Materi
            </a>

        </div>
    </div>
</x-app-layout>