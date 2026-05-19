<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-black text-[#1E293B]">Profil Saya</h1>
    </x-slot>

    <div class="p-8">
        <div class="max-w-3xl mx-auto space-y-6">

            @if(session('status') === 'profile-updated')
                <div class="p-4 bg-teal-50 border border-teal-100 text-[#0F766E] rounded-xl text-sm font-semibold">
                    Profil berhasil diperbarui.
                </div>
            @endif

            @if(session('status') === 'password-updated')
                <div class="p-4 bg-teal-50 border border-teal-100 text-[#0F766E] rounded-xl text-sm font-semibold">
                    Password berhasil diperbarui.
                </div>
            @endif

            {{-- KARTU PROFIL --}}
            <section class="bg-white border border-[#D9E2EC] rounded-2xl overflow-hidden">
                <div class="h-20 bg-[#0B1F33]"></div>

                <div class="px-8 pb-8">
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 -mt-10 mb-6">
                        <div class="relative w-20 h-20">
                            @if($user->avatar)
                                <img 
                                    src="{{ asset('storage/' . $user->avatar) }}?v={{ time() }}" 
                                    alt="Foto Profil" 
                                    class="w-20 h-20 rounded-xl object-cover border-4 border-white bg-white shadow-sm"
                                    onerror="this.style.display='none'; document.getElementById('fallback-avatar-card').classList.remove('hidden');"
                                >
                                {{-- Tempat penampung cadangan jika gambar eror/tidak dimuat sempurna --}}
                                <div id="fallback-avatar-card" class="hidden w-20 h-20 rounded-xl bg-[#1D4ED8] border-4 border-white flex items-center justify-center text-3xl font-black text-white">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @else
                                <div class="w-20 h-20 rounded-xl bg-[#1D4ED8] border-4 border-white flex items-center justify-center text-3xl font-black text-white">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <span class="px-3 py-1 rounded-full text-xs font-black uppercase border bg-[#F4F7FA] text-[#1E293B] border-[#D9E2EC]">
                            {{ ucfirst($user->role ?? 'belum ada') }}
                        </span>
                    </div>

                    <h2 class="text-2xl font-black text-[#1E293B]">
                        {{ $user->name }}
                    </h2>

                    <p class="text-[#64748B] text-sm mt-1">
                        {{ $user->email }}
                    </p>
                </div>
            </section>

            {{-- FORM INFORMASI PROFIL --}}
            <section class="bg-white border border-[#D9E2EC] rounded-2xl p-8">
                <h3 class="text-base font-black text-[#1E293B] mb-6">
                    Informasi Profil
                </h3>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('patch')

                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-3">
                            Foto Profil
                        </label>

                        <div class="flex items-center gap-5">
                            <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-[#D9E2EC]" id="avatar-preview-wrap">
                                @if($user->avatar)
                                    <img 
                                        src="{{ asset('storage/' . $user->avatar) }}?v={{ time() }}" 
                                        id="avatar-preview" 
                                        class="w-full h-full object-cover bg-white"
                                        alt="Foto Profil"
                                        onerror="this.style.display='none'; document.getElementById('fallback-avatar-form').classList.remove('hidden');"
                                    >
                                    <div id="fallback-avatar-form" class="hidden w-full h-full bg-[#1D4ED8] flex items-center justify-center text-2xl font-black text-white">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @else
                                    <div id="avatar-preview" class="w-full h-full bg-[#1D4ED8] flex items-center justify-center text-2xl font-black text-white">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <label for="avatar" class="cursor-pointer bg-white hover:bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] font-semibold px-4 py-2.5 rounded-xl text-sm transition">
                                Pilih Foto
                                <input 
                                    type="file" 
                                    id="avatar" 
                                    name="avatar" 
                                    accept="image/*" 
                                    class="hidden"
                                >
                            </label>

                            <p class="text-xs text-[#64748B]">
                                JPG, PNG, WEBP, max 2MB
                            </p>
                        </div>

                        @error('avatar')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                            Nama
                        </label>

                        <input 
                            type="text" 
                            name="name" 
                            value="{{ old('name', $user->name) }}" 
                            class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition" 
                            required
                        >

                        @error('name')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                            Email
                        </label>

                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email', $user->email) }}" 
                            class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition" 
                            required
                        >

                        @error('email')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button 
                        type="submit" 
                        class="bg-[#1D4ED8] hover:bg-blue-800 text-white font-black px-6 py-3 rounded-xl text-sm transition"
                    >
                        Simpan Perubahan
                    </button>
                </form>
            </section>

            {{-- FORM UBAH PASSWORD --}}
            <section class="bg-white border border-[#D9E2EC] rounded-2xl p-8">
                <h3 class="text-base font-black text-[#1E293B] mb-6">
                    Ubah Password
                </h3>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                    @csrf
                    @method('put')

                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                            Password Saat Ini
                        </label>

                        <input 
                            type="password" 
                            name="current_password" 
                            class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition"
                        >

                        @error('current_password', 'updatePassword')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                            Password Baru
                        </label>

                        <input 
                            type="password" 
                            name="password" 
                            class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition"
                        >

                        @error('password', 'updatePassword')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-[#64748B] uppercase tracking-widest mb-2">
                            Konfirmasi Password Baru
                        </label>

                        <input 
                            type="password" 
                            name="password_confirmation" 
                            class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#1D4ED8] focus:ring-1 focus:ring-[#1D4ED8] transition"
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="bg-[#0F766E] hover:bg-teal-800 text-white font-black px-6 py-3 rounded-xl text-sm transition"
                    >
                        Update Password
                    </button>
                </form>
            </section>

            {{-- HAPUS AKUN --}}
            <section class="bg-white border border-red-100 rounded-2xl p-8">
                <h3 class="text-base font-black text-red-700 mb-2">
                    Hapus Akun
                </h3>

                <p class="text-[#64748B] text-sm mb-6">
                    Setelah akun dihapus, semua data akan hilang permanen dan tidak bisa dipulihkan.
                </p>

                <button 
                    type="button"
                    onclick="document.getElementById('delete-modal').classList.remove('hidden')" 
                    class="bg-red-50 hover:bg-red-100 border border-red-100 text-red-700 font-bold px-5 py-2.5 rounded-xl text-sm transition"
                >
                    Hapus Akun Saya
                </button>
            </section>
        </div>
    </div>

    {{-- MODAL HAPUS AKUN --}}
    <div id="delete-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-slate-900/50" onclick="document.getElementById('delete-modal').classList.add('hidden')"></div>

        <div class="relative bg-white border border-[#D9E2EC] rounded-2xl p-8 w-full max-w-sm shadow-xl">
            <h3 class="text-xl font-black text-[#1E293B] mb-2">
                Hapus Akun?
            </h3>

            <p class="text-[#64748B] text-sm mb-6">
                Masukkan password untuk konfirmasi. Tindakan ini tidak bisa dibatalkan.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')

                <input 
                    type="password" 
                    name="password" 
                    placeholder="Password kamu" 
                    class="w-full bg-[#F4F7FA] border border-[#D9E2EC] text-[#1E293B] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 transition"
                >

                @error('password', 'userDeletion')
                    <p class="text-red-600 text-xs">{{ $message }}</p>
                @enderror

                <div class="flex gap-3 pt-2">
                    <button 
                        type="button" 
                        onclick="document.getElementById('delete-modal').classList.add('hidden')" 
                        class="flex-1 bg-white border border-[#D9E2EC] text-[#1E293B] font-bold py-3 rounded-xl text-sm transition"
                    >
                        Batal
                    </button>

                    <button 
                        type="submit" 
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white font-black py-3 rounded-xl text-sm transition"
                    >
                        Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const avatarInput = document.getElementById('avatar');
        const previewWrap = document.getElementById('avatar-preview-wrap');

        if (avatarInput) {
            avatarInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) {
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (e) {
                    previewWrap.innerHTML = `
                        <img 
                            src="${e.target.result}" 
                            class="w-full h-full object-cover bg-white" 
                            alt="Preview Avatar"
                        >
                    `;
                };

                reader.readAsDataURL(file);
            });
        }
    </script>
</x-app-layout>