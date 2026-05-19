<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-lg font-black text-[#1E293B] line-clamp-1">Mode Kontrol: {{ $materi->judul }}</h1>
            <span class="bg-teal-50 border border-teal-100 text-[#0F766E] text-[10px] uppercase font-black tracking-widest px-2.5 py-1 rounded-md">Review Admin</span>
        </div>
    </x-slot>

    <div class="p-8">
        <div class="max-w-3xl mx-auto">
            <nav class="flex items-center gap-2 text-xs text-[#64748B] mb-8">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#1D4ED8] transition">Dashboard</a><span>/</span>
                <a href="{{ route('admin.laporan') }}" class="hover:text-[#1D4ED8] transition">Laporan Pembelajaran</a><span>/</span>
                <span class="text-[#1E293B] line-clamp-1">Detail Isi</span>
            </nav>

            <section class="mb-8 bg-white border border-[#D9E2EC] rounded-2xl p-6">
                <h1 class="text-3xl font-black text-[#1E293B] leading-tight mb-4">{{ $materi->judul }}</h1>
                @if($materi->deskripsi)
                    <div class="p-4 bg-teal-50 border border-teal-100 rounded-xl mb-4"><p class="text-[#0F766E] text-sm font-medium">{{ $materi->deskripsi }}</p></div>
                @endif
                <p class="text-sm text-[#64748B]">Diterbitkan oleh <span class="font-bold text-[#1E293B]">{{ $materi->user->name ?? '-' }}</span> pada {{ $materi->created_at->format('d M Y') }}</p>
            </section>

            <section class="bg-white border border-[#D9E2EC] rounded-2xl p-6 mb-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-black text-[#1E293B] tracking-wide">File Modul Terlampir</h4>
                        <p class="text-xs text-[#64748B] mt-1">Admin dapat mengunduh berkas ini untuk memantau kelayakan isi modul.</p>
                    </div>
                    @if($materi->konten)
                        <a href="{{ asset('storage/' . $materi->konten) }}" download class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#1D4ED8] hover:bg-blue-800 text-white font-black text-xs uppercase tracking-wider px-5 py-3 rounded-xl transition">Unduh Modul</a>
                    @else
                        <span class="text-xs text-[#64748B] italic">Modul tidak dilampirkan mentor</span>
                    @endif
                </div>
            </section>

            @if($materi->video_url)
            @php
                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $materi->video_url, $matches);
                $videoId = $matches[1] ?? null;
            @endphp
            @if($videoId)
                <div class="mb-8 rounded-2xl overflow-hidden aspect-video bg-black border border-[#D9E2EC]"><iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $videoId }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
            @else
                <div class="mb-8 p-4 bg-white border border-[#D9E2EC] rounded-2xl flex items-center justify-between">
                    <div><h4 class="text-[#1E293B] text-sm font-bold">Tautan Video Terdeteksi</h4><p class="text-[#64748B] text-xs">Mentor menyertakan tautan video luar.</p></div>
                    <a href="{{ $materi->video_url }}" target="_blank" class="bg-[#1D4ED8] hover:bg-blue-800 text-white font-black text-xs px-4 py-2.5 rounded-xl transition">Buka Video</a>
                </div>
            @endif
            @endif

            <div class="mt-8 border-t border-[#D9E2EC] pt-6"><a href="{{ route('admin.laporan') }}" class="inline-flex items-center gap-2 text-[#64748B] hover:text-[#1D4ED8] text-sm font-bold transition">Kembali ke Laporan</a></div>
        </div>
    </div>
</x-app-layout>
