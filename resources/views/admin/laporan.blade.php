<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-black text-[#1E293B]">Laporan Pembelajaran</h1></x-slot>
    <div class="p-8">
        <div class="bg-white border border-[#D9E2EC] rounded-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-[#D9E2EC]"><p class="text-sm text-[#64748B]">{{ $materis->count() }} materi dipublikasikan</p></div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#F4F7FA]"><tr>
                        <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">#</th>
                        <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">Judul Materi</th>
                        <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">Mentor</th>
                        <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">Dipublikasikan</th>
                    </tr></thead>
                    <tbody class="divide-y divide-[#D9E2EC]">
                        @forelse($materis as $i => $m)
                        <tr class="hover:bg-[#F4F7FA] transition">
                            <td class="px-6 py-4 text-[#64748B] text-sm">{{ $i + 1 }}</td>
                            <td class="px-6 py-4 text-sm"><a href="{{ route('admin.laporan.show', $m->slug) }}" class="font-bold text-[#1E293B] hover:text-[#1D4ED8] transition">{{ $m->judul }}</a></td>
                            <td class="px-6 py-4 text-[#64748B] text-sm">{{ $m->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-[#64748B] text-sm">{{ $m->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center text-[#64748B]">Belum ada materi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
