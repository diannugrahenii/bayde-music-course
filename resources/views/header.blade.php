@php
    $isSiswaPortal = auth('siswa')->check() || request()->is('siswa/*');
    $siswaAuthUser = auth('siswa')->user();
@endphp

<header class="bg-[#F9F7F4] border-b-2 border-[#E6E0D6] h-16 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-60 shrink-0 w-full text-[#23150B]">
    <div class="flex items-center gap-3 min-w-0">
        @unless($isSiswaPortal)
            <button type="button"
                    onclick="toggleSidebar()"
                    class="lg:hidden w-10 h-10 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#EC6907]/30"
                    aria-label="Buka Menu Navigasi">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        @endunless

        <a href="{{ $isSiswaPortal ? route('siswa.dashboard') : route('dashboard') }}" class="flex items-center shrink-0">
            <img src="{{ asset('images/logo-hitam.png') }}" alt="Logo Bayde" class="h-8 sm:h-9 object-contain">
        </a>
    </div>

    <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
        @if($isSiswaPortal)
            <button type="button"
                    onclick="typeof openModalProfilSiswa === 'function' ? openModalProfilSiswa() : (typeof openModalGantiPassword === 'function' && openModalGantiPassword())"
                    class="relative cb-btn-stone flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 text-xs font-extrabold whitespace-nowrap cursor-pointer">
                <svg class="w-4 h-4 text-[#5C4331] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="hidden sm:inline">Profil Saya</span>
                @if(optional($siswaAuthUser)->must_change_password || session('warning_password'))
                    <span class="relative flex h-2.5 w-2.5" title="Perlu ganti password">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600"></span>
                    </span>
                @endif
            </button>

            <form action="{{ route('siswa.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit"
                        class="cb-btn-danger flex items-center justify-center gap-1.5 py-2 px-3 sm:px-4 text-xs font-extrabold whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        @else
            <a href="{{ route('staf.profil') }}"
               class="relative cb-btn-stone flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 text-xs font-extrabold whitespace-nowrap">
                <svg class="w-4 h-4 text-[#5C4331] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="hidden sm:inline">Profil Saya</span>
                @if(optional(Auth::user())->must_change_password || session('warning_password'))
                    <span class="relative flex h-2.5 w-2.5" title="Perlu ganti password">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600"></span>
                    </span>
                @endif
            </a>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit"
                        class="cb-btn-danger flex items-center justify-center gap-1.5 py-2 px-3 sm:px-4 text-xs font-extrabold whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        @endif
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const metaTag = document.querySelector('meta[name="csrf-token"]');
    if (!metaTag) {
        const created = document.createElement('meta');
        created.name = 'csrf-token';
        created.content = '{{ csrf_token() }}';
        document.head.appendChild(created);
    }
});

window.addEventListener('pageshow', function () {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!token) return;

    document.querySelectorAll('input[name="_token"]').forEach((input) => {
        input.value = token;
    });
});
</script>