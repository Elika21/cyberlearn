<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-black text-[#1E293B]">Kelola User</h1></x-slot>
    <div class="p-8">
        @if(session('success'))
            <div class="mb-6 p-4 bg-teal-50 border border-teal-100 text-[#0F766E] rounded-xl text-sm font-semibold">{{ session('success') }}</div>
        @endif
        <div class="flex items-center justify-between mb-6"><p class="text-[#64748B] text-sm">Total {{ $users->total() }} pengguna terdaftar</p><a href="{{ route('admin.users.create') }}" class="bg-[#1D4ED8] hover:bg-blue-800 text-white font-bold px-4 py-2.5 rounded-xl text-sm transition">Tambah User</a></div>
        <div class="bg-white border border-[#D9E2EC] rounded-2xl overflow-hidden">
            <div class="overflow-x-auto"><table class="w-full">
                <thead class="bg-[#F4F7FA]"><tr>
                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">Nama</th>
                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest text-[#64748B]">Role</th>
                    <th class="px-6 py-4 text-center text-xs font-black uppercase tracking-widest text-[#64748B]">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-[#D9E2EC]">
                    @foreach($users as $user)
                    <tr class="hover:bg-[#F4F7FA] transition">
                        <td class="px-6 py-4"><div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#1D4ED8] rounded-full flex items-center justify-center text-xs font-black text-white shrink-0">{{ strtoupper(substr($user->name, 0, 1)) }}</div><span class="font-semibold text-[#1E293B] text-sm">{{ $user->name }}</span></div></td>
                        <td class="px-6 py-4 text-[#64748B] text-sm">{{ $user->email }}</td>
                        <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full text-xs font-black uppercase border bg-[#F4F7FA] text-[#1E293B] border-[#D9E2EC]">{{ $user->role ?? 'belum ada' }}</span></td>
                        <td class="px-6 py-4"><div class="flex justify-center gap-2"><a href="{{ route('admin.users.edit', $user->id) }}" class="bg-teal-50 text-[#0F766E] border border-teal-100 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-teal-100 transition">Edit</a><form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')<button type="submit" class="bg-red-50 text-red-700 border border-red-100 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-100 transition">Hapus</button></form></div></td>
                    </tr>
                    @endforeach
                </tbody>
            </table></div>
            <div class="px-6 py-4 border-t border-[#D9E2EC]">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
