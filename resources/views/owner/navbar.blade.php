<style>
    /* ==========================================
       SIDEBAR FLAT COLOR-BLOCK - #EC6907 EDITION
       ========================================== */
    .cb-sidebar {
        background: #F9F7F4;
        border-right: 1.5px solid #E6E0D6;
    }

    /* Kartu Sapaan Owner: Blok Utama #EC6907 + Aksen Geometris */
    .cb-greeting-card {
        position: relative;
        overflow: hidden;
        background: #EC6907;
        border-radius: 26px;
        min-height: 240px;
    }

    .cb-greeting-card::before {
        content: "";
        position: absolute;
        width: 118px;
        height: 118px;
        border-radius: 9999px;
        background: #23150B;
        top: -42px;
        right: -34px;
        opacity: 0.22;
    }

    .cb-greeting-card::after {
        content: "";
        position: absolute;
        width: 72px;
        height: 72px;
        border-radius: 9999px;
        background: #C85504;
        bottom: -24px;
        left: -20px;
    }

    /* Ring Foto Kuning Highlighter */
    .cb-avatar-ring {
        background: #EDF277;
        padding: 4px;
        border-radius: 9999px;
    }

    .cb-online-dot {
        position: absolute;
        bottom: 3px;
        right: 3px;
        width: 16px;
        height: 16px;
        border-radius: 9999px;
        background: #22C55E;
        border: 3px solid #EC6907;
    }

    /* Tombol Tutup Mobile */
    .cb-close-btn {
        background: rgba(35, 21, 11, 0.22);
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        color: #FFFFFF;
        transition: background 0.15s ease;
    }

    .cb-close-btn:hover {
        background: #23150B;
        border-color: #23150B;
    }

    /* Pill Role Kuning Cerah */
    .cb-role-pill {
        background: #EDF277;
        color: #23150B;
    }

    .cb-section-label {
        color: #8C7B6E;
    }

    .cb-divider {
        height: 1.5px;
        background: #E6E0D6;
        margin: 12px 10px;
    }

    /* Menu Tidak Aktif: Bersih & Flat */
    .cb-nav-item {
        background: transparent;
        color: #3B281B;
        border-radius: 9999px;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .cb-nav-item:hover {
        background: #EFECE6;
        color: #EC6907;
    }

    /* Menu Aktif: Pill Oranye Bayde Solid */
    .cb-nav-active {
        background: #EC6907;
        color: #FFFFFF;
        border-radius: 9999px;
        transition: filter 0.15s ease;
    }

    .cb-nav-active:hover {
        filter: brightness(1.04);
    }

    /* Scrollbar Minimal */
    #app-sidebar nav::-webkit-scrollbar {
        width: 4px;
    }

    #app-sidebar nav::-webkit-scrollbar-track {
        background: transparent;
    }

    #app-sidebar nav::-webkit-scrollbar-thumb {
        background: #D7CFC4;
        border-radius: 9999px;
    }
</style>

<div id="sidebar-backdrop"
     onclick="toggleSidebar()"
     class="fixed inset-0 bg-[#23150B]/50 z-40 hidden lg:hidden transition-opacity duration-200">
</div>

<aside id="app-sidebar"
       class="cb-sidebar fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] h-dvh text-[#23150B] flex flex-col transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:z-auto lg:w-64 xl:w-72 lg:h-screen lg:sticky lg:top-0 shrink-0 overflow-y-auto">
    @php
        $userAktif = Auth::user();
        $rawNama = trim($userAktif->nama_lengkap ?? 'Owner');
        $namaStaf = preg_replace('/^hai!?\s*/i', '', $rawNama) ?: 'Owner';
        $spesialisasiStaf = $pengajar->spesialisasi ?? $userAktif->spesialisasi ?? 'Owner & Pengajar Vokal';
    @endphp

    {{-- Kartu Sapaan Owner (Besar & Bold Color-Block #EC6907) --}}
    <div class="p-3 pb-1.5 shrink-0">
        <div class="cb-greeting-card px-4 py-7 flex flex-col items-center justify-center text-center">
            <button type="button"
                    onclick="toggleSidebar()"
                    class="cb-close-btn lg:hidden absolute top-3.5 right-3.5 z-20 w-8 h-8 rounded-full flex items-center justify-center focus:outline-none cursor-pointer"
                    aria-label="Tutup Menu">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <div class="relative z-10 shrink-0 mb-4" style="width: 92px; height: 92px;">
                <div class="cb-avatar-ring w-full h-full">
                    <div class="w-full h-full rounded-full overflow-hidden bg-[#C85504] text-[#EDF277] flex items-center justify-center">
                        @if(!empty($userAktif->foto) && file_exists(public_path('images/staf/' . $userAktif->foto)))
                            <img src="{{ asset('images/staf/' . $userAktif->foto) }}"
                                 alt="Foto {{ $namaStaf }}"
                                 class="w-full h-full object-cover"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <svg class="w-11 h-11" style="width: 44px; height: 44px;" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                            </svg>
                        @endif
                    </div>
                </div>
                <span class="cb-online-dot" title="Sedang Aktif"></span>
            </div>

            <p class="relative z-10 text-xs font-semibold text-white/85 tracking-wide">
                Hai, selamat datang
            </p>
            <h2 class="relative z-10 font-extrabold text-white text-base sm:text-lg leading-snug line-clamp-2 mt-1 px-1 tracking-tight">
                {{ $namaStaf }}
            </h2>

            <div class="relative z-10 mt-4 w-full flex justify-center">
                <span class="cb-role-pill inline-flex items-center gap-1.5 text-[10px] font-extrabold px-3.5 py-1.5 rounded-full uppercase tracking-wider max-w-full">
                    <span class="truncate">{{ $spesialisasiStaf }}</span>
                </span>
            </div>
        </div>
    </div>

    {{-- Navigasi Pill Flat --}}
    <nav class="flex-1 px-3.5 py-4 space-y-1.5 overflow-y-auto text-[13px] font-bold" aria-label="Navigasi Utama">
        <p class="cb-section-label px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-widest">
            Menu Guru
        </p>

        <a href="{{ route('pengajar.jadwal') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('pengajar.jadwal*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Daftar Jadwal</span>
        </a>

        <a href="{{ route('pengajar.siswa') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('pengajar.siswa*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Daftar Siswa</span>
        </a>

        <div class="cb-divider"></div>

        <p class="cb-section-label px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-widest">
            Menu Owner
        </p>

        <a href="{{ route('owner.dashboard') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('owner.dashboard*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('owner.laporan.keuangan') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('owner.laporan.keuangan*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Laporan Keuangan</span>
        </a>

        <a href="{{ route('owner.laporan.akademik') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('owner.laporan.akademik*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <span>Laporan Akademik</span>
        </a>

        <a href="{{ route('owner.laporan.sdm') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('owner.laporan.sdm*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Laporan SDM</span>
        </a>

        <a href="{{ route('owner.laporan.project') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('owner.laporan.project*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            <span>Laporan Project</span>
        </a>
    </nav>
</aside>

<script>
if (typeof toggleSidebar !== 'function') {
    window.toggleSidebar = function () {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;

        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        }
    };
}
</script>