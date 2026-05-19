<x-guest-layout>
    <div class="p-8 text-center">
        <h2 class="text-2xl font-black text-[#1E293B] mb-2">Akun Menunggu Persetujuan</h2>
        <p class="text-[#64748B] text-sm mb-6">Akun kamu belum memiliki akses aktif. Silakan hubungi admin.</p>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="bg-[#1D4ED8] text-white font-black py-3 px-8 rounded-xl hover:bg-blue-800 transition">Keluar</button></form>
    </div>
</x-guest-layout>
