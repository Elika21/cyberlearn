<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLearn - Universitas Tadulako</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F4F7FA] text-[#1E293B] antialiased">
    <main class="min-h-screen flex items-center justify-center px-6 py-10">
        <section class="w-full max-w-6xl bg-white rounded-2xl border border-[#D9E2EC] shadow-sm grid grid-cols-1 lg:grid-cols-2 overflow-hidden">
            <div class="bg-[#0B1F33] p-10 lg:p-12 text-white flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-xl bg-[#1D4ED8] flex items-center justify-center mb-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 4.5 6.75v5.25c0 4.5 3.15 7.95 7.5 9 4.35-1.05 7.5-4.5 7.5-9V6.75L12 3.75Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 12.75 11.25 14.25 14.75 10.75" />
                        </svg>
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-black leading-tight">Cyber<span class="text-blue-200">Learn</span></h1>
                    <p class="mt-4 text-blue-100 text-base leading-relaxed max-w-md">Platform edukasi keamanan siber untuk mendukung pembelajaran digital di Universitas Tadulako.</p>
                </div>
                <div class="mt-12 grid grid-cols-3 gap-3">
                    <div class="border border-white/15 rounded-xl p-4"><p class="text-2xl font-black">3</p><p class="text-xs text-blue-100 mt-1">Role akses</p></div>
                    <div class="border border-white/15 rounded-xl p-4"><p class="text-2xl font-black">4</p><p class="text-xs text-blue-100 mt-1">Tabel inti</p></div>
                    <div class="border border-white/15 rounded-xl p-4"><p class="text-2xl font-black">UT</p><p class="text-xs text-blue-100 mt-1">Tadulako</p></div>
                </div>
            </div>

            <div class="p-8 lg:p-12">
                <div class="mb-8">
                    <p class="text-sm font-bold text-[#0F766E] uppercase tracking-wide">Pilih akses masuk</p>
                    <h2 class="mt-2 text-3xl font-black text-[#1E293B]">Masuk ke sistem</h2>
                    <p class="mt-2 text-[#64748B] text-sm">Silakan pilih jenis akun sesuai role kamu.</p>
                </div>

                <div class="space-y-4">
                    <a href="{{ route('login', ['role' => 'peserta']) }}" class="group flex items-center gap-5 p-5 rounded-xl border border-[#D9E2EC] hover:border-[#1D4ED8] hover:bg-blue-50 transition">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#1D4ED8] border border-blue-100 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25 3.75 9.75 12 5.25l8.25 4.5L12 14.25Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 11.25v4.5c0 1.5 3 3 6.75 3s6.75-1.5 6.75-3v-4.5"/></svg>
                        </div>
                        <div class="flex-1"><h3 class="font-black text-[#1E293B]">Masuk Peserta</h3><p class="text-sm text-[#64748B] mt-1">Akses materi, kuis, dan progres belajar.</p></div>
                        <span class="text-[#1D4ED8] font-bold">Masuk</span>
                    </a>
                    <a href="/login?role=mentor" class="group flex items-center gap-5 p-5 rounded-xl border border-[#D9E2EC] hover:border-[#0F766E] hover:bg-teal-50 transition">
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-[#0F766E] border border-teal-100 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25c.75-3 3.75-5.25 7.5-5.25s6.75 2.25 7.5 5.25"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 5.25h3v7.5h-3"/></svg>
                        </div>
                        <div class="flex-1"><h3 class="font-black text-[#1E293B]">Masuk Mentor</h3><p class="text-sm text-[#64748B] mt-1">Kelola modul, kuis, dan aktivitas peserta.</p></div>
                        <span class="text-[#0F766E] font-bold">Masuk</span>
                    </a>
                    <a href="/login?role=admin" class="group flex items-center gap-5 p-5 rounded-xl border border-[#D9E2EC] hover:border-[#0B1F33] hover:bg-slate-50 transition">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-[#0B1F33] border border-slate-200 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 4.5 6.75v5.25c0 4.5 3.15 7.95 7.5 9 4.35-1.05 7.5-4.5 7.5-9V6.75L12 3.75Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 9.75v4.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 12h4.5"/></svg>
                        </div>
                        <div class="flex-1"><h3 class="font-black text-[#1E293B]">Masuk Admin</h3><p class="text-sm text-[#64748B] mt-1">Kelola pengguna, role, dan data sistem.</p></div>
                        <span class="text-[#0B1F33] font-bold">Masuk</span>
                    </a>
                </div>

                <div class="mt-8 p-4 rounded-xl bg-[#F4F7FA] border border-[#D9E2EC]">
                    <p class="text-sm text-[#64748B]">Gunakan akun sesuai role yang sudah diberikan oleh sistem.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
