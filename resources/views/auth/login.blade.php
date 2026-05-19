<x-guest-layout>
    <div class="px-8 py-10 sm:px-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-5 rounded-xl bg-[#0B1F33] flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 4.5 6.75v5.25c0 4.5 3.15 7.95 7.5 9 4.35-1.05 7.5-4.5 7.5-9V6.75L12 3.75Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 12.75 11.25 14.25 14.75 10.75" />
                </svg>
            </div>
            <h2 class="text-3xl font-black text-[#1E293B]">CyberLearn</h2>
            <p class="text-sm text-[#64748B] mt-2">Masuk untuk melanjutkan pembelajaran kamu.</p>
        </div>

        @if(request()->query('role'))
            <div class="mb-6 p-4 bg-teal-50 border border-teal-100 rounded-xl text-center">
                <span class="text-[#0F766E] font-black uppercase tracking-wider text-sm">Pintu Masuk Khusus {{ ucfirst(request()->query('role')) }}</span>
            </div>
        @endif

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login', ['role' => request()->query('role')]) }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block font-bold text-xs uppercase text-[#64748B] mb-2">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="contoh@email.com" class="w-full h-12 rounded-xl border-[#D9E2EC] bg-[#F4F7FA] px-4 text-sm text-[#1E293B] focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div>
                <label for="password" class="block font-bold text-xs uppercase text-[#64748B] mb-2">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" class="w-full h-12 rounded-xl border-[#D9E2EC] bg-[#F4F7FA] px-4 text-sm text-[#1E293B] focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <button type="submit" class="w-full bg-[#1D4ED8] text-white font-black py-4 rounded-xl hover:bg-blue-800 transition active:scale-95">Masuk Ke Sistem</button>

            @if(request()->query('role') === 'admin' || request()->query('role') === 'mentor')
                <div class="text-center text-xs text-[#0F766E] bg-teal-50 p-3 rounded-xl border border-teal-100 font-medium">Akun {{ ucfirst(request()->query('role')) }} dikelola oleh sistem pusat. Registrasi mandiri tidak tersedia.</div>
            @else
                <div class="pt-2 text-center text-sm text-[#64748B]">Belum punya akun?
                    <a href="{{ route('register', ['role' => 'peserta']) }}" class="text-[#1D4ED8] hover:text-blue-800 font-bold underline decoration-2 underline-offset-4">Daftar Sekarang</a>
                </div>
            @endif
        </form>
    </div>
    <a href="{{ url('/') }}"
   class="inline-flex items-center gap-2 text-sm font-bold text-[#64748B] hover:text-[#1D4ED8] transition mb-6">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

    </svg>
    Kembali ke Halaman Awal
</a>
</x-guest-layout>
