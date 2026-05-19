<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CyberLearn — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php use Illuminate\Support\Facades\Storage; @endphp
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar { width: 260px; min-height: 100vh; }
        .main-content { margin-left: 260px; }
        @media (max-width: 768px) { .sidebar { display: none; } .main-content { margin-left: 0; } }
    </style>
</head>
<body class="bg-[#F4F7FA] text-[#1E293B] antialiased">
<div class="flex min-h-screen">
    <aside class="sidebar fixed top-0 left-0 bg-[#0B1F33] text-white border-r border-[#102A43] flex flex-col z-40">
        <div class="px-6 py-6 border-b border-white/10">
            <a href="{{ route('redirect.role') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#1D4ED8] flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 4.5 6.75v5.25c0 4.5 3.15 7.95 7.5 9 4.35-1.05 7.5-4.5 7.5-9V6.75L12 3.75Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 12.75 11.25 14.25 14.75 10.75" />
                    </svg>
                </div>
                <span class="font-black text-lg tracking-tight">Cyber<span class="text-[#7DD3FC]">Learn</span></span>
            </a>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1">
            @auth
                @if(auth()->user()->role === 'admin')
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-3 mb-3">Admin</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 10.5 12 3.75l8.25 6.75"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 9.75v10.5h13.5V9.75"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 20.25v-6h4.5v6"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.users*') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25c.75-3 3.75-5.25 7.5-5.25s6.75 2.25 7.5 5.25"/><path stroke-linecap="round" stroke-linejoin="round" d="M18 9.75h3"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25v3"/></svg>
                        Kelola User
                    </a>
                    <a href="{{ route('admin.laporan') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.laporan*') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5h15"/><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 16.5v-6"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5v-9"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 16.5v-12"/></svg>
                        Laporan
                    </a>
                @elseif(auth()->user()->role === 'mentor')
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-3 mb-3">Mentor</p>
                    <a href="{{ route('mentor.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('mentor.dashboard') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 10.5 12 3.75l8.25 6.75"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 9.75v10.5h13.5V9.75"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 20.25v-6h4.5v6"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('mentor.materi.index') }}" 
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('mentor.materi.index') || request()->routeIs('mentor.materi.edit') || request()->routeIs('mentor.materi.show') || request()->routeIs('mentor.quizzes.*') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25A2.25 2.25 0 0 1 6.75 3h10.5A2.25 2.25 0 0 1 19.5 5.25v15l-7.5-3-7.5 3v-15Z"/>
    </svg>
    Materi Saya
</a>
                    <a href="{{ route('mentor.materi.create') }}" 
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('mentor.materi.create') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5.25v13.5M5.25 12h13.5"/>
    </svg>
    Tambah Materi
</a>
                @elseif(auth()->user()->role === 'peserta')
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-3 mb-3">Peserta</p>
                    <a href="{{ route('peserta.dashboard') }}" 
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('peserta.dashboard') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 10.5 12 3.75l8.25 6.75"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 9.75v10.5h13.5V9.75"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 20.25v-6h4.5v6"/>
    </svg>
    Dashboard
</a>
                    <a href="{{ route('peserta.materi') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('peserta.materi*') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25A2.25 2.25 0 0 1 6.75 3h10.5A2.25 2.25 0 0 1 19.5 5.25v15l-7.5-3-7.5 3v-15Z"/></svg>
                        Katalog Materi
                    </a>
                @endif

                <div class="pt-4 mt-4 border-t border-white/10 space-y-1">
                    <a href="{{ route('profile.edit') }}" 
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('profile.*') ? 'bg-[#1D4ED8] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25c.75-3 3.75-5.25 7.5-5.25s6.75 2.25 7.5 5.25"/>
    </svg>
    Profil
</a>
                </div>
            @endauth
        </nav>

        @auth
        <div class="px-4 py-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-3 py-3 rounded-xl bg-white/10 mb-2">
                <div class="w-9 h-9 rounded-full bg-[#1D4ED8] overflow-hidden shrink-0 flex items-center justify-center text-xs font-black text-white">
                    @if(auth()->user()->avatar)
                        <img src="{{ Storage::url(auth()->user()->avatar) }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ ucfirst(auth()->user()->role ?? '-') }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" id="logout-form">@csrf</form>
            <button onclick="document.getElementById('logout-modal').classList.remove('hidden')" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/10 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 8.25 19.5 12l-3.75 3.75"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-10.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 4.5H6a1.5 1.5 0 0 0-1.5 1.5v12A1.5 1.5 0 0 0 6 19.5h5.25"/></svg>
                Keluar
            </button>
        </div>
        @endauth
    </aside>

    <div id="logout-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-slate-900/50" onclick="document.getElementById('logout-modal').classList.add('hidden')"></div>
        <div class="relative bg-white border border-[#D9E2EC] rounded-2xl p-8 w-full max-w-sm shadow-xl">
            <h3 class="text-xl font-black text-[#1E293B] mb-2">Keluar dari akun?</h3>
            <p class="text-[#64748B] text-sm mb-8">Kamu akan keluar dari sesi ini.</p>
            <div class="flex gap-3 w-full">
                <button onclick="document.getElementById('logout-modal').classList.add('hidden')" class="flex-1 bg-white border border-[#D9E2EC] text-[#1E293B] font-bold py-3 rounded-xl text-sm transition hover:bg-[#F4F7FA]">Batal</button>
                <button onclick="document.getElementById('logout-form').submit()" class="flex-1 bg-[#1D4ED8] hover:bg-blue-800 text-white font-bold py-3 rounded-xl text-sm transition">Ya, Keluar</button>
            </div>
        </div>
    </div>

    <div class="main-content flex-1 flex flex-col min-h-screen">
        <header class="sticky top-0 z-30 bg-white border-b border-[#D9E2EC] px-8 py-4 flex items-center justify-between">
            <div>@isset($header) {{ $header }} @else <p class="text-sm text-[#64748B]">CyberLearn Platform</p> @endisset</div>
            @auth
                <span class="text-xs bg-teal-50 text-[#0F766E] border border-teal-100 px-2.5 py-1 rounded-full font-bold uppercase tracking-widest">{{ ucfirst(auth()->user()->role ?? 'guest') }}</span>
            @endauth
        </header>
        <main class="flex-1">{{ $slot }}</main>
    </div>
</div>
</body>
</html>
