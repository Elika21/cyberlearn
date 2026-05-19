<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-black text-[#1E293B]">Tambah Materi</h1></x-slot>
    <div class="p-8">
        <div class="max-w-3xl mx-auto">
            <a href="{{ route('mentor.materi.index') }}" class="inline-flex items-center gap-2 text-[#64748B] hover:text-[#1D4ED8] text-sm font-semibold mb-6 transition">Kembali</a>
            <div class="bg-white border border-[#D9E2EC] rounded-2xl p-8">
                <form action="{{ route('mentor.materi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">Judul Materi</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition" required>
                        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition">{{ old('deskripsi') }}</textarea>
                        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">File Modul</label>
                        <input type="file" name="konten" class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-[#1D4ED8] file:text-white file:px-4 file:py-2 file:font-bold" required>
                        <x-input-error :messages="$errors->get('konten')" class="mt-2" />
                    </div>
                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">Link Video</label>
                        <input type="text" name="video_url" value="{{ old('video_url') }}" class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition" placeholder="https://youtube.com/...">
                        <x-input-error :messages="$errors->get('video_url')" class="mt-2" />
                    </div>
                    <button type="submit" class="w-full bg-[#1D4ED8] hover:bg-blue-800 text-white font-black py-3.5 rounded-xl transition">Publikasikan Materi</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>