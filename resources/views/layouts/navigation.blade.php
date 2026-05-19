<nav x-data="{ open: false }" class="bg-white border-b border-[#D9E2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('redirect.role') }}" class="flex items-center gap-2 text-[#0B1F33] font-black"><x-application-logo class="block h-8 w-8" /> CyberLearn</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-[#64748B] hover:text-[#1D4ED8]">Dashboard</a>
                        <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-[#64748B] hover:text-[#1D4ED8]">Kelola User</a>
                    @elseif(auth()->user()->role === 'mentor')
                        <a href="{{ route('mentor.dashboard') }}" class="text-sm font-medium text-[#64748B] hover:text-[#1D4ED8]">Dashboard</a>
                        <a href="{{ route('materi.index') }}" class="text-sm font-medium text-[#64748B] hover:text-[#1D4ED8]">Materi Saya</a>
                    @elseif(auth()->user()->role === 'peserta')
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-[#64748B] hover:text-[#1D4ED8]">Dashboard</a>
                        <a href="{{ route('peserta.materi') }}" class="text-sm font-medium text-[#64748B] hover:text-[#1D4ED8]">Katalog Materi</a>
                    @endif
                @endauth
            </div>
            @auth
            <div class="flex items-center gap-4"><span class="text-sm text-[#64748B]">{{ Auth::user()->name }}</span><a href="{{ route('profile.edit') }}" class="text-sm text-[#64748B] hover:text-[#1D4ED8]">Profil</a></div>
            @endauth
        </div>
    </div>
</nav>
