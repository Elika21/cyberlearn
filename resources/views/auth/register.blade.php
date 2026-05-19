<x-guest-layout>
    <div class="px-8 py-10 sm:px-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-5 rounded-xl bg-[#0B1F33] flex items-center justify-center text-white font-black text-xl">CL</div>
            <h2 class="text-3xl font-black text-[#1E293B]">Buat Akun CyberLearn</h2>
            <p class="text-sm text-[#64748B] mt-2">Daftar sebagai peserta dan mulai belajar sekarang.</p>
        </div>
        @if(request()->query('role'))
            <div class="mb-6 p-4 bg-teal-50 border border-teal-100 rounded-xl text-center">
                <span class="text-[#0F766E] font-black uppercase tracking-wider text-sm">Registrasi Sebagai {{ ucfirst(request()->query('role')) }}</span>
            </div>
        @endif
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="role" value="{{ request()->query('role', 'peserta') }}">
            <div>
                <label for="name" class="block font-bold text-xs uppercase text-[#64748B] mb-2">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" class="w-full h-12 rounded-xl border-[#D9E2EC] bg-[#F4F7FA] px-4 text-sm text-[#1E293B] focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <label for="email" class="block font-bold text-xs uppercase text-[#64748B] mb-2">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="contoh@email.com" class="w-full h-12 rounded-xl border-[#D9E2EC] bg-[#F4F7FA] px-4 text-sm text-[#1E293B] focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div>
                <label for="password" class="block font-bold text-xs uppercase text-[#64748B] mb-2">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full h-12 rounded-xl border-[#D9E2EC] bg-[#F4F7FA] px-4 text-sm text-[#1E293B] focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <div>
                <label for="password_confirmation" class="block font-bold text-xs uppercase text-[#64748B] mb-2">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" class="w-full h-12 rounded-xl border-[#D9E2EC] bg-[#F4F7FA] px-4 text-sm text-[#1E293B] focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
            <button type="submit" class="w-full bg-[#1D4ED8] text-white font-black py-4 rounded-xl hover:bg-blue-800 transition active:scale-95">Daftar Sekarang</button>
            <div class="pt-2 text-center text-sm text-[#64748B]">Sudah punya akun?
                <a href="{{ route('login', ['role' => request()->query('role', 'peserta')]) }}" class="text-[#1D4ED8] hover:text-blue-800 font-bold underline decoration-2 underline-offset-4">Masuk di sini</a>
            </div>
        </form>
    </div>
</x-guest-layout>
