<x-app-layout>
    <x-slot name="header"><h1 class="text-lg font-black text-[#1E293B]">Tambah User</h1></x-slot>
    <div class="p-8"><div class="max-w-2xl"><a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-[#64748B] hover:text-[#1D4ED8] text-sm font-semibold mb-6 transition">Kembali ke Daftar User</a><div class="bg-white border border-[#D9E2EC] rounded-2xl p-8">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">@csrf
            @foreach([['name','Nama','text'],['email','Email','email']] as [$field,$label,$type])
            <div><label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">{{ $label }}</label><input type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition" required>@error($field)<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror</div>
            @endforeach
            @foreach([['password','Password'],['password_confirmation','Konfirmasi Password']] as [$field,$label])
            <div><label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">{{ $label }}</label><input type="password" name="{{ $field }}" class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition" required>@error($field)<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror</div>
            @endforeach
            <div><label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">Role</label><select name="role" class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition" required><option value="peserta" {{ old('role')=='peserta'?'selected':'' }}>Peserta</option><option value="mentor" {{ old('role')=='mentor'?'selected':'' }}>Mentor</option><option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option></select></div>
            <button type="submit" class="w-full bg-[#1D4ED8] hover:bg-blue-800 text-white font-black py-3 rounded-xl transition">Simpan User</button>
        </form>
    </div></div></div>
</x-app-layout>
