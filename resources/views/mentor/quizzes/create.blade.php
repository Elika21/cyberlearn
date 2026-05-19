<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-black text-[#1E293B]">
            Tambah Soal Kuis
        </h1>
    </x-slot>

    <div class="p-8 bg-[#F4F7FA] min-h-screen">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-8">
                <div class="mb-8">
                    <p class="text-xs font-black uppercase tracking-widest text-[#0F766E] mb-2">
                        Materi
                    </p>

                    <h2 class="text-2xl font-black text-[#1E293B]">
                        {{ $materi->judul }}
                    </h2>

                    <p class="text-sm text-[#64748B] mt-1">
                        Buat soal pilihan ganda untuk materi ini.
                    </p>
                </div>

                <form method="POST" action="{{ route('mentor.quizzes.store', $materi->id) }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                            Pertanyaan
                        </label>

                        <textarea 
                            name="pertanyaan" 
                            rows="4"
                            class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]"
                            required
                        >{{ old('pertanyaan') }}</textarea>

                        @error('pertanyaan')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                                Opsi A
                            </label>

                            <input 
                                type="text" 
                                name="opsi_a" 
                                value="{{ old('opsi_a') }}"
                                class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]"
                                required
                            >

                            @error('opsi_a')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                                Opsi B
                            </label>

                            <input 
                                type="text" 
                                name="opsi_b" 
                                value="{{ old('opsi_b') }}"
                                class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]"
                                required
                            >

                            @error('opsi_b')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                                Opsi C
                            </label>

                            <input 
                                type="text" 
                                name="opsi_c" 
                                value="{{ old('opsi_c') }}"
                                class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]"
                                required
                            >

                            @error('opsi_c')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                                Opsi D
                            </label>

                            <input 
                                type="text" 
                                name="opsi_d" 
                                value="{{ old('opsi_d') }}"
                                class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]"
                                required
                            >

                            @error('opsi_d')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                            Jawaban Benar
                        </label>

                        <select 
                            name="jawaban_benar"
                            class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8]"
                            required
                        >
                            <option value="">Pilih jawaban benar</option>
                            <option value="A" @selected(old('jawaban_benar') === 'A')>A</option>
                            <option value="B" @selected(old('jawaban_benar') === 'B')>B</option>
                            <option value="C" @selected(old('jawaban_benar') === 'C')>C</option>
                            <option value="D" @selected(old('jawaban_benar') === 'D')>D</option>
                        </select>

                        @error('jawaban_benar')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <button type="submit"
                                class="bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-6 py-3 rounded-xl text-sm transition">
                            Simpan Soal
                        </button>

                        <a href="{{ route('mentor.quizzes.index', $materi->id) }}"
                           class="bg-white border border-[#D9E2EC] text-[#1E293B] font-bold px-6 py-3 rounded-xl text-sm transition text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>