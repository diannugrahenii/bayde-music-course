<style>
    /* ==========================================
       SIDEBAR FLAT COLOR-BLOCK - #EC6907 EDITION
       ========================================== */
    .cb-sidebar {
        background: #F9F7F4;
        border-right: 1.5px solid #E6E0D6;
    }

    /* Kartu Sapaan Staf: Blok Utama #EC6907 + Aksen Geometris */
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

    /* Badge Flat Kontras Tinggi */
    .cb-badge-dark {
        background: #23150B;
        color: #EDF277;
    }

    .cb-badge-lime {
        background: #EDF277;
        color: #23150B;
    }

    .cb-badge-white {
        background: #FFFFFF;
        color: #EC6907;
    }

    #badge-pendaftaran-baru.hidden {
        display: none !important;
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
       class="cb-sidebar fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] h-dvh text-[#23150B] flex flex-col transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:z-auto lg:w-64 xl:w-72 lg:h-screen lg:sticky lg:top-0 flex-shrink-0 overflow-y-auto">
    @php
        $userAktif = Auth::user();
        $namaStaf =$userAktif->nama_lengkap ?? 'CSO';
        $spesialisasiStaf =$userAktif->spesialisasi ?? 'Customer Service Officer';
    @endphp

    {{-- Kartu Sapaan Staf (Besar & Bold Color-Block #EC6907) --}}
    <div class="p-3 pb-1.5 flex-shrink-0">
        <div class="cb-greeting-card px-4 py-7 flex flex-col items-center justify-center text-center">
            <button type="button"
                    onclick="toggleSidebar()"
                    class="cb-close-btn lg:hidden absolute top-3.5 right-3.5 z-20 w-8 h-8 rounded-full flex items-center justify-center focus:outline-none cursor-pointer"
                    aria-label="Tutup Menu">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <div class="relative z-10 flex-shrink-0 mb-4" style="width: 92px; height: 92px;">
                <div class="cb-avatar-ring w-full h-full">
                    <div class="w-full h-full rounded-full overflow-hidden bg-[#C85504] text-[#EDF277] flex items-center justify-center">
                        @if(!empty($userAktif->foto) && file_exists(public_path('images/staf/' .$userAktif->foto)))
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
    <nav class="flex-1 px-3.5 py-4 space-y-1.5 overflow-y-auto text-[13px] font-bold">
        <p class="cb-section-label px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-widest">
            Operasional
        </p>

        <a href="{{ route('cso.dashboard') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.dashboard') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Dashboard</span>
        </a>

        @php
            $jumlahPendaftaranBaru = \App\Models\Pendaftaran::whereIn('status_pendaftaran', ['Pending', 'Menunggu Konfirmasi'])
                ->orWhereNull('status_pendaftaran')
                ->count();
        @endphp
        <a href="{{ route('cso.pendaftaran.index') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.pendaftaran.*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span>Pendaftaran</span>
            <span id="badge-pendaftaran-baru"
                  class="ml-auto {{ $jumlahPendaftaranBaru > 0 ? '' : 'hidden' }} px-2.5 py-0.5 text-[10px] font-extrabold rounded-full tabular-nums {{ request()->routeIs('cso.pendaftaran.*') ? 'cb-badge-white' : 'cb-badge-dark' }}">
                {{ $jumlahPendaftaranBaru }}
            </span>
        </a>

        <a href="{{ route('cso.pembayaran.index') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.pembayaran.*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            <span>Keuangan</span>
        </a>

        <a href="{{ route('cso.penjadwalan.index') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.penjadwalan.*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Jadwal Siswa</span>
        </a>

        @php
            $jumlahCourseBaruBadge = \App\Models\PendaftaranCourseBaru::where(function ($q) {$q->where('status_cso', 'Menunggu')
                  ->orWhereNull('status_cso');
            })->count();
        @endphp
        <a href="{{ route('cso.siswa.index') }}{{ $jumlahCourseBaruBadge > 0 ? '#pengajuan-course-baru' : '' }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.siswa.*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span>Daftar Siswa</span>
            @if($jumlahCourseBaruBadge > 0)
                <span class="ml-auto px-2.5 py-0.5 text-[10px] font-extrabold rounded-full tabular-nums {{ request()->routeIs('cso.siswa.*') ? 'cb-badge-white' : 'cb-badge-dark' }}">
                    {{ $jumlahCourseBaruBadge }}
                </span>
            @endif
        </a>

        @php
            $siswaLunasProjectBadge = \App\Models\Pembayaran::where('jenis_pembayaran', 'LIKE', '%Project%')
                ->where('status_verifikasi', 'Lunas')
                ->pluck('id_siswa')
                ->filter()
                ->unique()
                ->toArray();

            $jumlahTagihanProject = \App\Models\ProjectVideo::where('status_project', 'Diupload')
                ->when(!empty($siswaLunasProjectBadge), function ($q) use ($siswaLunasProjectBadge) {
                    $q->whereNotIn('id_siswa',$siswaLunasProjectBadge);
                })
                ->count();
        @endphp
        <a href="{{ route('cso.project.indexCso') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.project.*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            <span>Project</span>
            @if($jumlahTagihanProject > 0)
                <span class="ml-auto px-2.5 py-0.5 text-[10px] font-extrabold rounded-full tabular-nums {{ request()->routeIs('cso.project.*') ? 'cb-badge-white' : 'cb-badge-dark' }}">
                    {{ $jumlahTagihanProject }}
                </span>
            @endif
        </a>

        <div class="cb-divider"></div>

        <p class="cb-section-label px-3.5 pb-1 text-[10px] font-extrabold uppercase tracking-widest">
            Data Master
        </p>

        <a href="{{ route('cso.instrumen.index') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.instrumen.*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
            </svg>
            <span>Instrumen</span>
        </a>

        <a href="{{ route('cso.kelas.index') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.kelas.*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span>Ruang Kelas</span>
        </a>

        <a href="{{ route('cso.staf') }}"
           class="flex items-center gap-3 w-full px-4 py-2.5 {{ request()->routeIs('cso.staf', 'cso.staf.*') ? 'cb-nav-active font-extrabold' : 'cb-nav-item' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span>Staf</span>
        </a>
    </nav>
</aside>

<script>
if (typeof toggleSidebar === 'undefined') {
    function toggleSidebar() {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (sidebar && backdrop) {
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
        }
    }
}
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const badgeNavbar = document.getElementById('badge-pendaftaran-baru');
        let lastTotalPending = {{ $jumlahPendaftaranBaru }};

        setInterval(function () {
            fetch("{{ route('cso.pendaftaran.cek-baru') }}")
                .then(res => res.json())
                .then(data => {
                    const total = data.total_pending ?? 0;

                    if (badgeNavbar) {
                        badgeNavbar.innerText = total;
                        if (total > 0) {
                            badgeNavbar.classList.remove('hidden');
                        } else {
                            badgeNavbar.classList.add('hidden');
                        }
                    }

                    if (total > lastTotalPending) {
                        if ("Notification" in window && Notification.permission === "granted") {
                            new Notification("🔔 Pendaftaran Siswa Baru!", {
                                body: `Ada ${total - lastTotalPending} pendaftar baru masuk.`,
                                tag: 'pendaftaran-baru'
                            });
                        }

                        if (typeof muatUlangTabelPendaftaran === 'function') {
                            muatUlangTabelPendaftaran();
                        }
                    }

                    lastTotalPending = total;
                })
                .catch(err => console.error('Gagal cek pendaftaran baru:', err));
        }, 10000);
    });
</script>