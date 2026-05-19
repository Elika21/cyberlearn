<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-black text-[#1E293B]">Materi Saya</h1>
    </x-slot>

    <div class="p-8">
        <div class="flex items-center justify-between mb-6">
            <p class="text-[#64748B] text-sm">
                {{ $materis->count() }} materi dipublikasikan
            </p>

            <a href="{{ route('mentor.materi.create') }}" 
               class="bg-[#1D4ED8] hover:bg-blue-800 text-white font-bold px-4 py-2.5 rounded-xl text-sm transition">
                Buat Materi Baru
            </a>
        </div>

        <div class="space-y-4">
            @forelse($materis as $m)
                <div class="bg-white border border-[#D9E2EC] rounded-2xl p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="font-black text-[#1E293B]">
                            {{ $m->judul }}
                        </h3>

                        <p class="text-[#64748B] text-sm line-clamp-1 mt-1">
                            {{ $m->deskripsi }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('mentor.quizzes.index', $m->id) }}" 
                           class="bg-[#0F766E] text-white border border-teal-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-teal-800 transition">
                            Kelola Kuis
                        </a>

                        <a href="{{ route('mentor.materi.edit', $m->id) }}" 
                           class="bg-teal-50 text-[#0F766E] border border-teal-100 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-teal-100 transition">
                            Edit
                        </a>

                        <form action="{{ route('mentor.materi.destroy', $m->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Hapus materi ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-50 text-red-700 border border-red-100 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-100 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-[#D9E2EC] rounded-2xl p-10 text-center">
                    <p class="text-[#64748B] font-bold">
                        Belum ada materi.
                    </p>

                    <a href="{{ route('mentor.materi.create') }}" 
                       class="mt-4 inline-block text-[#1D4ED8] text-sm font-bold hover:underline">
                        Buat materi pertama
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>