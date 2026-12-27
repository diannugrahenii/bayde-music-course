@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('body_class', 'bg-[#F9F7F4] text-[#23150B] overflow-x-hidden')

@push('styles')
<style>
    .cb-surface {
        background: #FFFFFF;
        border: 2px solid #E6E0D6;
        border-radius: 26px;
        box-shadow: 0 10px 26px rgba(35, 21, 11, 0.05);
    }
    .cb-panel-orange {
        background: #EC6907;
        color: #FFFFFF;
        border-radius: 26px;
        box-shadow: 0 12px 28px rgba(236, 105, 7, 0.16);
    }
    .cb-panel-dark {
        background: #23150B;
        color: #FFFFFF;
        border-radius: 26px;
        box-shadow: 0 12px 28px rgba(35, 21, 11, 0.16);
    }
    .cb-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 9999px;
        padding: 0.25rem 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .cb-pill-lime { background: #EDF277; color: #23150B; }
    .cb-pill-peach { background: #FDE8D7; color: #9A3412; }
    .cb-pill-green { background: #DCFCE7; color: #166534; }
    .cb-pill-sky { background: #E0F2FE; color: #075985; }
    .cb-pill-rose { background: #FFE4E6; color: #9F1239; }

    .cb-input {
        background: #F9F7F4;
        border: 1.5px solid #E6E0D6;
        border-radius: 14px;
        color: #23150B;
    }
    .cb-input:focus {
        outline: none;
        background: #FFFFFF;
        border-color: #EC6907;
        box-shadow: 0 0 0 4px rgba(236, 105, 7, 0.12);
    }

    .modern-scroll::-webkit-scrollbar { height: 6px; width: 6px; }
    .modern-scroll::-webkit-scrollbar-track { background: #F3EFE9; border-radius: 9999px; }
    .modern-scroll::-webkit-scrollbar-thumb { background: #C7B9AC; border-radius: 9999px; }
    .modern-scroll::-webkit-scrollbar-thumb:hover { background: #23150B; }
</style>
@endpush

@section('content')
    @php
        $galeriVideos = ($projectVideos ?? collect())->where('status_project', '!=', 'Ditolak Siswa');
        $daftarCourseBaru = $pendaftaranCourseBaru ?? $gantiInstrumen ?? collect();

        $courseBaruKeputusan = $daftarCourseBaru
            ->filter(function ($item) {
                $st = strtolower(trim((string) ($item->status_cso ?? '')));
                return in_array($st, ['disetujui', 'diterima', 'selesai', 'ditindaklanjuti', 'ditolak'], true);
            })
            ->sortByDesc(fn($item) => optional($item->updated_at ?? $item->tanggal_daftar ?? $item->tanggal_ganti)->timestamp ?? 0)
            ->take(3);

        $projectAktifSiswa = ($projectVideos ?? collect())
            ->whereIn('status_project', [
                'Menunggu Lagu Guru',
                'Perencanaan',
                'Proses Take',
                'Editing',
                'Diupload'
            ])
            ->sortByDesc(fn($pv) => optional($pv->updated_at ?? $pv->tgl_pengajuan)->timestamp ?? 0)
            ->reject(function ($pv) use ($riwayatPembayaran) {
                if (($pv->status_project ?? '') !== 'Diupload') {
                    return false;
                }

                $idProject = $pv->id_project ?? $pv->id ?? null;
                $tglAcuan = $pv->updated_at ?? $pv->tgl_pengajuan ?? $pv->created_at ?? null;

                if (isset($riwayatPembayaran)) {
                    return $riwayatPembayaran->contains(function ($p) use ($idProject, $tglAcuan) {
                        $isProject = str_contains(strtolower((string) ($p->jenis_pembayaran ?? '')), 'project');
                        $isLunas   = strtolower(trim((string) ($p->status_verifikasi ?? ''))) === 'lunas';
                        if (!($isProject && $isLunas)) {
                            return false;
                        }

                        if ($idProject && !empty($p->id_project)) {
                            return (string) $p->id_project === (string) $idProject;
                        }

                        if ($tglAcuan && !empty($p->tgl_bayar)) {
                            return \Carbon\Carbon::parse($p->tgl_bayar)
                                ->gte(\Carbon\Carbon::parse($tglAcuan)->startOfDay());
                        }

                        return false;
                    });
                }

                return false;
            })
            ->first();

        $resolveInstrumenDariRiwayat = function ($tglAcuan, $waktuAcuan = null) use ($siswa, $daftarCourseBaru) {
            if (empty($tglAcuan)) {
                return $siswa->instrumen->nama_instrumen ?? 'Musik';
            }

            if ($daftarCourseBaru->isNotEmpty()) {
                $sortedRiwayat = $daftarCourseBaru->sortBy(
                    fn($item) => \Carbon\Carbon::parse($item->tanggal_daftar ?? $item->tanggal_ganti)->timestamp
                );

                $perpindahanSetelahnya = $sortedRiwayat->first(function ($item) use ($tglAcuan, $waktuAcuan) {
                    $tglDaftar = \Carbon\Carbon::parse($item->tanggal_daftar ?? $item->tanggal_ganti);
                    $tglData   = \Carbon\Carbon::parse($tglAcuan);

                    if ($tglDaftar->toDateString() > $tglData->toDateString()) {
                        return true;
                    }

                    if ($tglDaftar->toDateString() === $tglData->toDateString() && !empty($waktuAcuan)) {
                        return \Carbon\Carbon::parse($waktuAcuan)->lte($tglDaftar);
                    }

                    return false;
                });

                if ($perpindahanSetelahnya && $perpindahanSetelahnya->instrumenLama) {
                    return $perpindahanSetelahnya->instrumenLama->nama_instrumen;
                }
            }

            return $siswa->instrumen->nama_instrumen ?? 'Musik';
        };

        $resolveInstrumenReport = function ($report) use ($resolveInstrumenDariRiwayat) {
            if (!empty($report->instrumen?->nama_instrumen)) {
                return $report->instrumen->nama_instrumen;
            }

            return $resolveInstrumenDariRiwayat($report->tgl_pertemuan ?? null, $report->waktu_input ?? null);
        };

        $resolveInstrumenProject = function ($pv) use ($resolveInstrumenDariRiwayat) {
            if (!empty($pv->instrumen?->nama_instrumen)) {
                return $pv->instrumen->nama_instrumen;
            }

            $tglAcuan = $pv->tgl_pengajuan ?? $pv->created_at ?? null;
            return $resolveInstrumenDariRiwayat($tglAcuan, $pv->created_at ?? null);
        };

        $tglJatuhTempoSpp = isset($batasBayarSpp)
            ? \Carbon\Carbon::parse($batasBayarSpp)->translatedFormat('d F Y')
            : '-';

        $lewatJatuhTempoSpp = isset($batasBayarSpp)
            ? now()->startOfDay()->gt(\Carbon\Carbon::parse($batasBayarSpp)->startOfDay())
            : false;

        $perpindahanTerakhir = null;
        if ($daftarCourseBaru->isNotEmpty()) {
            $perpindahanTerakhir = $daftarCourseBaru
                ->sortByDesc(fn($item) => \Carbon\Carbon::parse($item->tanggal_daftar ?? $item->tanggal_ganti)->timestamp)
                ->first(function ($item) use ($siswa) {
                    return (string) ($item->id_instrumen_baru ?? '') === (string) ($siswa->id_instrumen ?? '');
                }) ?? $daftarCourseBaru
                ->sortByDesc(fn($item) => \Carbon\Carbon::parse($item->tanggal_daftar ?? $item->tanggal_ganti)->timestamp)
                ->first();
        }

        $riwayatInstrumenAktif = ($riwayatReport ?? collect())->filter(function ($r) use ($perpindahanTerakhir, $siswa) {
            if (!empty($r->id_instrumen) && !empty($siswa->id_instrumen)) {
                return (string) $r->id_instrumen === (string) $siswa->id_instrumen;
            }

            $tglDaftarTerakhir = $perpindahanTerakhir?->tanggal_daftar ?? $perpindahanTerakhir?->tanggal_ganti ?? null;
            if ($perpindahanTerakhir && !empty($tglDaftarTerakhir)) {
                $tglDaftar = \Carbon\Carbon::parse($tglDaftarTerakhir);

                if (!empty($r->waktu_input)) {
                    return \Carbon\Carbon::parse($r->waktu_input)->gt($tglDaftar);
                }

                if (!empty($r->tgl_pertemuan)) {
                    $tglPertemuan = \Carbon\Carbon::parse($r->tgl_pertemuan);
                    if ($tglPertemuan->toDateString() > $tglDaftar->toDateString()) {
                        return true;
                    }
                    if ($tglPertemuan->toDateString() === $tglDaftar->toDateString() && !empty($r->created_at)) {
                        return \Carbon\Carbon::parse($r->created_at)->gt($tglDaftar);
                    }
                    return false;
                }
            }

            return true;
        });

        $totalHadirInstrumenAktif = $riwayatInstrumenAktif
            ->filter(fn($r) => strtolower(trim((string) ($r->status_kehadiran_siswa ?? 'hadir'))) === 'hadir')
            ->count();

        $riwayatIzinSiswa = ($riwayatReport ?? collect())->filter(function ($r) {
            return strtolower(trim((string) ($r->status_kehadiran_siswa ?? ''))) === 'izin';
        });

        $perluGantiPassword = (bool) ($perluGantiPassword ?? $wajibGantiPassword ?? false);
        $gantiPasswordBag = $errors->getBag('gantiPassword');
        $hasGantiPasswordError = $gantiPasswordBag->any();
    @endphp

    <div class="space-y-5 sm:space-y-6 pb-10"
         x-data="{ activeTab: 'beranda', hiddenIds: JSON.parse(localStorage.getItem('dismissed_course_baru') || '[]') }">

        @if(session('success'))
            <div class="cb-surface px-5 py-3.5 text-xs font-extrabold flex items-center justify-between border-emerald-300 bg-emerald-50 text-emerald-900"
                 x-data="{ show: true }" x-show="show">
                <span>✓ {{ session('success') }}</span>
                <button type="button" @click="show = false" class="font-black text-base cursor-pointer">×</button>
            </div>
        @endif

        @if($errors->any() && !$hasGantiPasswordError)
            <div class="cb-surface px-5 py-3.5 text-xs font-semibold border-rose-300 bg-rose-50 text-rose-900">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($belumBayarSpp ?? false)
            <div class="cb-surface p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 {{ $lewatJatuhTempoSpp ? 'border-rose-300 bg-rose-50/80' : 'border-amber-300 bg-amber-50/80' }}">
                <div class="space-y-1">
                    <p class="text-xs sm:text-sm font-extrabold">
                        Kuota Awal Tersedia ({{ $sisaKuota ?? 4 }} Sesi) — Segera Lakukan Pembayaran SPP
                    </p>
                    <p class="text-xs text-[#5C4331]">
                        Pendaftaran Anda telah dikonfirmasi dengan kuota awal <strong>4 sesi pertemuan</strong>. Silakan melakukan pembayaran SPP sebelum <strong>{{ $tglJatuhTempoSpp }}</strong>.
                    </p>
                </div>
                <span class="cb-pill text-[11px] shrink-0 {{ $lewatJatuhTempoSpp ? 'bg-rose-600 text-white' : 'cb-pill-peach' }}">
                    Batas Bayar: {{ $tglJatuhTempoSpp }}
                </span>
            </div>
        @endif

        <!-- HERO BANNER + NAVIGASI TAB -->
        <section class="cb-panel-dark p-6 sm:p-7 space-y-5">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="space-y-2">
                    <span class="cb-pill cb-pill-lime text-[10px]">Portal Siswa Bayde</span>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Halo, {{ $siswa->nama_panggilan }}!</h1>
                    <div class="flex flex-wrap items-center gap-2 text-xs text-[#C7B9AC] font-semibold">
                        <span>ID: <strong class="text-white tabular-nums">{{ $siswa->id_siswa }}</strong></span>
                        <span>•</span>
                        <span>Instrumen Utama: <strong class="text-[#EDF277]">{{ $siswa->instrumen->nama_instrumen ?? 'Musik' }}</strong></span>
                    </div>
                </div>
                <button type="button" onclick="openModalCourseBaru()"
                        class="inline-flex items-center gap-2 bg-[#EC6907] hover:bg-orange-500 text-white font-extrabold text-xs px-5 py-3 rounded-full transition cursor-pointer shrink-0">
                    <span>+ Daftar Course Baru</span>
                </button>
            </div>

            <div class="pt-4 border-t border-white/15 flex items-center gap-2 overflow-x-auto modern-scroll pb-1 text-xs font-extrabold">
                <button type="button" @click="activeTab = 'beranda'"
                        :class="activeTab === 'beranda' ? 'bg-[#EC6907] text-white' : 'bg-white/10 text-[#E6E0D6] hover:bg-white/20'"
                        class="px-4 py-2 rounded-full whitespace-nowrap transition cursor-pointer">
                    Beranda
                </button>
                <button type="button" @click="activeTab = 'progres'"
                        :class="activeTab === 'progres' ? 'bg-[#EC6907] text-white' : 'bg-white/10 text-[#E6E0D6] hover:bg-white/20'"
                        class="px-4 py-2 rounded-full whitespace-nowrap transition cursor-pointer">
                    Report
                </button>
                <button type="button" @click="activeTab = 'pembayaran'"
                        :class="activeTab === 'pembayaran' ? 'bg-[#EC6907] text-white' : 'bg-white/10 text-[#E6E0D6] hover:bg-white/20'"
                        class="px-4 py-2 rounded-full whitespace-nowrap transition cursor-pointer">
                    Riwayat Pembayaran
                </button>
                <button type="button" @click="activeTab = 'project'"
                        :class="activeTab === 'project' ? 'bg-[#EC6907] text-white' : 'bg-white/10 text-[#E6E0D6] hover:bg-white/20'"
                        class="px-4 py-2 rounded-full whitespace-nowrap transition cursor-pointer">
                    Project Video
                </button>
            </div>
        </section>

        <!-- RINGKASAN CEPAT -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="cb-surface p-4 space-y-1">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E]">Jadwal Aktif</p>
                <p class="text-xl sm:text-2xl font-black text-[#23150B] tabular-nums">{{ ($jadwals ?? collect())->count() }}</p>
            </div>
            <div class="cb-surface p-4 space-y-1">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E]">Total Hadir</p>
                <p class="text-xl sm:text-2xl font-black text-[#EC6907] tabular-nums">{{ $totalHadirInstrumenAktif }}x</p>
            </div>
            <div class="cb-surface p-4 space-y-1">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E]">Riwayat Izin</p>
                <p class="text-xl sm:text-2xl font-black text-[#23150B] tabular-nums">{{ $riwayatIzinSiswa->count() }}</p>
            </div>
            <div class="cb-surface p-4 space-y-1">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E]">Project Video</p>
                <p class="text-xl sm:text-2xl font-black text-[#23150B] tabular-nums">{{ $galeriVideos->count() }}</p>
            </div>
        </section>

        <!-- NOTIFIKASI KEPUTUSAN COURSE BARU -->
        @if($courseBaruKeputusan->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($courseBaruKeputusan as $item)
                    @php
                        $stRaw = strtolower(trim((string) ($item->status_cso ?? '')));
                        $isDitolak = $stRaw === 'ditolak';
                        $itemKey = (string) ($item->getKey() ?? $item->id_ganti_instrumen ?? $item->id_ganti ?? $loop->index);
                        $alasan = $item->alasan_penolakan ?? $item->catatan_cso ?? null;
                    @endphp
                    <div x-show="!hiddenIds.includes('{{ $itemKey }}')" x-cloak
                         class="cb-surface px-4 py-3 flex items-start justify-between gap-3 text-xs border-l-4 {{ $isDitolak ? 'border-l-rose-500' : 'border-l-emerald-500' }}">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="cb-pill text-[10px] {{ $isDitolak ? 'cb-pill-rose' : 'cb-pill-green' }}">
                                    {{ $isDitolak ? 'Ditolak' : 'Disetujui' }}
                                </span>
                                <span class="font-extrabold text-[#23150B]">{{ $item->instrumenBaru->nama_instrumen ?? '-' }}</span>
                            </div>
                            <p class="text-[11px] text-[#7A6B5E]">
                                {{ $isDitolak ? 'Belum dapat diproses.' : 'Cek Jadwal Les Rutin untuk jadwal barunya.' }}
                                @if(!empty($alasan)) <span class="font-semibold text-[#23150B]">({{ $alasan }})</span> @endif
                            </p>
                        </div>
                        <button type="button"
                                @click="hiddenIds.push('{{ $itemKey }}'); localStorage.setItem('dismissed_course_baru', JSON.stringify(hiddenIds));"
                                class="text-[#7A6B5E] hover:text-[#23150B] font-black text-sm cursor-pointer">×</button>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- STATUS PENGAJUAN COURSE BARU -->
        @php
            $courseBaruTampil = $daftarCourseBaru
                ->sortByDesc(fn($item) => optional($item->updated_at ?? $item->tanggal_daftar ?? $item->tanggal_ganti)->timestamp ?? 0)
                ->take(2);
        @endphp
        @if($courseBaruTampil->isNotEmpty())
            <div class="space-y-4">
                @foreach($courseBaruTampil as $item)
                    @php
                        $stRaw = strtolower(trim((string) ($item->status_cso ?? 'Menunggu')));
                        $isDitolak = $stRaw === 'ditolak';
                        $isDisetujui = in_array($stRaw, ['disetujui', 'diterima', 'selesai', 'ditindaklanjuti'], true);
                        $isSelesai = $isDitolak || $isDisetujui;
                        $itemKey = (string) ($item->getKey() ?? $item->id_ganti_instrumen ?? $item->id_ganti ?? $loop->index);
                        $alasan = $item->alasan_penolakan ?? $item->catatan_cso ?? null;
                        $tglItem = $item->tanggal_daftar ?? $item->tanggal_ganti ?? null;
                        $labelStatus = $isDitolak ? 'Ditolak' : ($isDisetujui ? 'Disetujui' : 'Menunggu Persetujuan');
                        $stepAktif = $isSelesai ? 2 : 1;
                        $labelStep3 = $isDitolak ? 'Ditolak' : ($isDisetujui ? 'Disetujui' : 'Keputusan');
                    @endphp
                    <div x-show="!hiddenIds.includes('{{ $itemKey }}')" x-cloak class="cb-surface p-5 sm:p-6 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E6E0D6] pb-3.5">
                            <div>
                                <span class="cb-pill cb-pill-peach text-[10px]">
                                    Pengajuan Course Baru • {{ $item->instrumenLama->nama_instrumen ?? 'Utama' }} + {{ $item->instrumenBaru->nama_instrumen ?? '-' }}
                                </span>
                                <h3 class="text-base font-black text-[#23150B] mt-1.5 uppercase">
                                    {{ $item->instrumenBaru->nama_instrumen ?? 'Course Baru' }}
                                </h3>
                            </div>
                            <div class="flex items-center gap-2 self-start sm:self-center">
                                <span class="cb-pill text-xs {{ $isDitolak ? 'cb-pill-rose' : ($isDisetujui ? 'cb-pill-green' : 'cb-pill-lime') }}">
                                    Status: {{ $labelStatus }}
                                </span>
                                @if($isSelesai)
                                    <button type="button"
                                            @click="hiddenIds.push('{{ $itemKey }}'); localStorage.setItem('dismissed_course_baru', JSON.stringify(hiddenIds));"
                                            class="w-8 h-8 rounded-xl border border-[#E6E0D6] text-[#7A6B5E] hover:text-[#23150B] font-black text-sm cursor-pointer">×</button>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-3.5 rounded-2xl border bg-emerald-50 border-emerald-200 text-emerald-800">
                                <p class="text-[10px] font-extrabold uppercase">Tahap 1</p>
                                <p class="font-extrabold mt-1">Diajukan</p>
                            </div>
                            <div class="p-3.5 rounded-2xl border {{ $stepAktif === 1 ? 'bg-[#FDE8D7] border-[#EC6907] text-[#23150B]' : 'bg-emerald-50 border-emerald-200 text-emerald-800' }}">
                                <p class="text-[10px] font-extrabold uppercase">Tahap 2</p>
                                <p class="font-extrabold mt-1">Review CSO</p>
                            </div>
                            <div class="p-3.5 rounded-2xl border {{ $isDitolak ? 'bg-rose-50 border-rose-200 text-rose-800' : ($isDisetujui ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-[#F9F7F4] border-[#E6E0D6] text-[#7A6B5E]') }}">
                                <p class="text-[10px] font-extrabold uppercase">Tahap 3</p>
                                <p class="font-extrabold mt-1">{{ $labelStep3 }}</p>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl border text-xs bg-[#F9F7F4] border-[#E6E0D6] text-[#5C4331]">
                            @if($isDitolak)
                                <p class="font-extrabold text-rose-800">Pengajuan course baru belum dapat diproses.</p>
                                <p class="mt-0.5 text-[11px]">{{ !empty($alasan) ? 'Keterangan CSO: ' . $alasan : 'Silakan hubungi CSO untuk informasi lebih lanjut.' }}</p>
                            @elseif($isDisetujui)
                                <p class="font-extrabold text-emerald-800">Pengajuan course baru telah disetujui.</p>
                                <p class="mt-0.5 text-[11px]">Jadwal baru ditambahkan terpisah tanpa mengubah course utama Anda. {{ !empty($alasan) ? 'Catatan CSO: ' . $alasan : '' }}</p>
                            @else
                                <p class="font-extrabold text-[#23150B]">Menunggu konfirmasi & penjadwalan dari CSO.</p>
                                <p class="mt-0.5 text-[11px]">Diajukan pada {{ $tglItem ? \Carbon\Carbon::parse($tglItem)->translatedFormat('d M Y') : '-' }}.</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- PENAWARAN / PROGRES PROJECT VIDEO -->
        @if($penawaranProject)
            <section class="cb-surface p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E6E0D6] pb-3.5">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Pemberitahuan Project Video</span>
                        <h3 class="text-base font-black text-[#23150B] mt-1.5 uppercase">Penawaran Pembuatan Project Video</h3>
                    </div>
                    <div class="text-xs bg-[#F9F7F4] border border-[#E6E0D6] px-3.5 py-2 rounded-xl">
                        <span class="text-[#7A6B5E]">Materi Lagu:</span>
                        <span class="font-extrabold text-[#23150B]">{{ $penawaranProject->judul_lagu }}</span>
                    </div>
                </div>
                <p class="text-xs text-[#5C4331] leading-relaxed">
                    Pengajar mengajukan pembuatan <strong>Project Video</strong> untuk lagu <strong>"{{ $penawaranProject->judul_lagu }}"</strong>. Apakah kamu bersedia mengikuti project video ini?
                </p>
                <form action="{{ route('siswa.project.konfirmasi') }}" method="POST" class="space-y-3 text-xs" x-data="{ ikutProject: 'Setuju' }">
                    @csrf
                    <input type="hidden" name="id_project" value="{{ $penawaranProject->id_project }}">
                    <div>
                        <label class="font-extrabold text-[#23150B] block mb-1.5">Pilihan Konfirmasi *</label>
                        <select name="persetujuan" x-model="ikutProject" class="cb-input w-full px-3.5 py-2.5 font-semibold" required>
                            <option value="Setuju">Ya, Saya Bersedia Membuat Project Video</option>
                            <option value="Tidak">Tidak, Saya Belum Bersedia</option>
                        </select>
                    </div>
                    <div x-show="ikutProject === 'Setuju'">
                        <label class="flex items-start gap-2.5 text-[11px] text-[#5C4331] bg-[#F9F7F4] p-3.5 rounded-xl border border-[#E6E0D6] cursor-pointer">
                            <input type="checkbox" name="setuju_biaya" value="1" :required="ikutProject === 'Setuju'" class="mt-0.5 accent-[#EC6907]">
                            <span>Saya menyetujui bahwa biaya administrasi/produksi project video akan dibayarkan setelah proses pengambilan gambar dan unggah video ke YouTube selesai.</span>
                        </label>
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-[#23150B] hover:bg-[#EC6907] text-[#EDF277] hover:text-white font-extrabold transition cursor-pointer">
                        Kirim Konfirmasi
                    </button>
                </form>
            </section>
        @elseif($projectAktifSiswa)
            @php
                $tahapan = ['Perencanaan', 'Proses Take', 'Editing', 'Diupload'];
                $indexAktif = array_search($projectAktifSiswa->status_project, $tahapan);
                if ($indexAktif === false) $indexAktif = 0;
            @endphp
            <section class="cb-surface p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E6E0D6] pb-3.5">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Progres Project Video • {{ $resolveInstrumenProject($projectAktifSiswa) }}</span>
                        <h3 class="text-base font-black text-[#23150B] mt-1.5 uppercase">{{ $projectAktifSiswa->judul_lagu }}</h3>
                    </div>
                    <span class="cb-pill cb-pill-lime text-xs self-start sm:self-center">
                        {{ in_array(strtolower(trim($projectAktifSiswa->status_project)), ['diupload', 'di upload', 'menunggu pembayaran']) ? 'Menunggu Pembayaran' : $projectAktifSiswa->status_project }}
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    @foreach($tahapan as $idx => $step)
                        @php
                            $selesaiStep = $idx < $indexAktif;
                            $sedangStep  = $idx === $indexAktif;
                        @endphp
                        <div class="p-3.5 rounded-2xl border {{ $sedangStep ? 'bg-[#FDE8D7] border-[#EC6907] text-[#23150B]' : ($selesaiStep ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-[#F9F7F4] border-[#E6E0D6] text-[#7A6B5E]') }}">
                            <p class="text-[10px] font-extrabold uppercase">Tahap {{ $idx + 1 }}</p>
                            <p class="font-extrabold mt-1">{{ $step }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- TAB BERANDA -->
        <div x-show="activeTab === 'beranda'" class="space-y-6">
            <section class="cb-panel-orange p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/20 pb-3.5">
                    <div>
                        <h2 class="text-sm sm:text-base font-black uppercase tracking-wider text-white">Jadwal Les Rutin</h2>
                        @if(isset($jadwals) && $jadwals->count() > 1)
                            <p class="text-[11px] text-white/80 mt-0.5">Geser ke samping untuk melihat semua jadwal</p>
                        @endif
                    </div>
                    @if(isset($jadwals) && $jadwals->isNotEmpty())
                        <span class="cb-pill cb-pill-lime text-[11px] tabular-nums self-start sm:self-auto">
                            Total Hadir ({{ $siswa->instrumen->nama_instrumen ?? 'Instrumen' }}): {{ $totalHadirInstrumenAktif }}x
                        </span>
                    @endif
                </div>

                <div class="flex flex-nowrap gap-4 overflow-x-auto modern-scroll pb-3 snap-x snap-mandatory scroll-smooth">
                    @forelse ($jadwals as $j)
                        @php
                            $labelJadwal = $j->hari . ' (' . \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') . ')';
                            $isTrial = ($j->jenis_kelas ?? 'Reguler') === 'Trial';
                        @endphp
                        <div class="min-w-[270px] sm:min-w-[305px] max-w-[325px] shrink-0 snap-start bg-[#F9F7F4] text-[#23150B] p-5 rounded-[24px] flex flex-col justify-between gap-4">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between gap-2 text-xs font-extrabold">
                                    <span class="cb-pill cb-pill-peach tabular-nums">
                                        {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                                    </span>
                                    <span class="cb-pill {{ $isTrial ? 'cb-pill-lime' : 'cb-pill-green' }} text-[10px]">
                                        {{ $j->hari }}
                                    </span>
                                </div>
                                <h3 class="font-extrabold text-base text-[#23150B] truncate">{{ $j->staf->nama_lengkap ?? 'Tentor Bayde' }}</h3>
                                <div class="flex items-center justify-between gap-2 text-[11px] text-[#7A6B5E]">
                                    <span class="truncate font-semibold">Ruangan: <strong class="text-[#23150B]">{{ $j->kelas->nama_kelas ?? 'Ruang Studio' }}</strong></span>
                                    <span class="font-bold text-[#EC6907] shrink-0">{{ $j->instrumen->nama_instrumen ?? ($siswa->instrumen->nama_instrumen ?? 'Musik') }}</span>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-[#E6E0D6]">
                                <button type="button"
                                        onclick="openModalIzinSiswa('{{ $j->id_jadwal }}', '{{ addslashes($labelJadwal) }}')"
                                        class="cursor-pointer w-full py-2 px-3.5 rounded-xl bg-[#23150B] hover:bg-[#EC6907] text-[#EDF277] hover:text-white font-extrabold text-xs transition">
                                    Izin Jadwal Ini
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="w-full py-10 text-center bg-[#F9F7F4] rounded-[22px] text-xs font-bold text-[#5C4331]">
                            Belum ada jadwal les rutin yang tercatat di sistem.
                        </div>
                    @endforelse
                </div>

                @if($riwayatIzinSiswa->isNotEmpty())
                    <div class="pt-3 border-t border-white/20 space-y-2.5">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-white/90">Riwayat Pengajuan Izin Terakhir</p>
                        <div class="flex flex-nowrap gap-3 overflow-x-auto modern-scroll pb-2 snap-x snap-mandatory">
                            @foreach($riwayatIzinSiswa->take(4) as $izin)
                                <div class="min-w-[260px] max-w-[320px] shrink-0 snap-start bg-white text-[#23150B] rounded-2xl p-3.5 text-xs flex items-start justify-between gap-3">
                                    <div class="space-y-0.5 min-w-0">
                                        <p class="font-extrabold truncate">{{ \Carbon\Carbon::parse($izin->tgl_pertemuan)->translatedFormat('d M Y') }}</p>
                                        <p class="text-[11px] text-[#5C4331] line-clamp-2">{{ $izin->alasan_izin ?? $izin->catatan_progres_belajar ?? 'Izin tidak hadir les' }}</p>
                                    </div>
                                    <span class="cb-pill cb-pill-sky text-[10px] shrink-0">Izin</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            <!-- CATATAN PROGRES BELAJAR (ORANYE + HORIZONTAL) -->
            <section class="cb-panel-orange p-5 sm:p-6 space-y-4">
                <div class="flex justify-between items-center border-b border-white/20 pb-3.5">
                    <div>
                        <h3 class="text-sm sm:text-base font-black uppercase tracking-wider text-white">Catatan Progres Belajar</h3>
                        @if($riwayatReport->count() > 1)
                            <p class="text-[11px] text-white/80 mt-0.5">Geser ke samping untuk melihat catatan lainnya</p>
                        @endif
                    </div>
                    <button type="button" @click="activeTab = 'progres'" class="cb-pill cb-pill-lime text-xs cursor-pointer shrink-0">Lihat Semua →</button>
                </div>
                <div class="flex flex-nowrap gap-4 overflow-x-auto modern-scroll pb-3 snap-x snap-mandatory scroll-smooth">
                    @forelse ($riwayatReport->take(6) as $r)
                        @php $isIzinReport = strtolower(trim((string) ($r->status_kehadiran_siswa ?? ''))) === 'izin'; @endphp
                        <div class="min-w-[270px] sm:min-w-[320px] max-w-[360px] shrink-0 snap-start p-4 bg-[#F9F7F4] text-[#23150B] border-l-4 {{ $isIzinReport ? 'border-l-sky-600' : 'border-l-[#23150B]' }} rounded-2xl space-y-2 text-xs">
                            <div class="flex items-center justify-between gap-2 font-extrabold text-[#23150B]">
                                <span class="truncate">{{ date('d M Y', strtotime($r->tgl_pertemuan)) }} • <span class="text-[#EC6907]">{{ $resolveInstrumenReport($r) }}</span></span>
                                <span class="cb-pill {{ $isIzinReport ? 'cb-pill-sky' : 'cb-pill-peach' }} text-[10px] shrink-0">{{ $isIzinReport ? 'Izin' : 'Hadir' }}</span>
                            </div>
                            <p class="text-[#5C4331] bg-white p-3 rounded-xl border border-[#E6E0D6] line-clamp-3">
                                {{ $isIzinReport ? ($r->alasan_izin ?? $r->catatan_progres_belajar ?? '-') : ($r->catatan_progres_belajar ?? '-') }}
                            </p>
                        </div>
                    @empty
                        <div class="w-full py-8 text-center bg-[#F9F7F4] rounded-[22px] text-xs font-bold text-[#5C4331]">
                            Belum ada catatan laporan dari pengajar.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- PROJECT VIDEO (ORANYE + HORIZONTAL) -->
            <section class="cb-panel-orange p-5 sm:p-6 space-y-4">
                <div class="flex justify-between items-center border-b border-white/20 pb-3.5">
                    <div>
                        <h3 class="text-sm sm:text-base font-black uppercase tracking-wider text-white">Project Video</h3>
                        @if($galeriVideos->count() > 1)
                            <p class="text-[11px] text-white/80 mt-0.5">Geser ke samping untuk melihat project video</p>
                        @endif
                    </div>
                    <button type="button" @click="activeTab = 'project'" class="cb-pill cb-pill-lime text-xs cursor-pointer shrink-0">Lihat Semua →</button>
                </div>
                <div class="flex flex-nowrap gap-4 overflow-x-auto modern-scroll pb-3 snap-x snap-mandatory scroll-smooth">
                    @forelse ($galeriVideos->take(6) as $pv)
                        @php
                            preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/))([a-zA-Z0-9_-]{11})/', (string) ($pv->link_video ?? ''), $matches);
                            $videoId = $matches[1] ?? null;
                        @endphp
                        <div class="min-w-[270px] sm:min-w-[310px] max-w-[340px] shrink-0 snap-start p-4 bg-[#F9F7F4] text-[#23150B] border border-[#E6E0D6] rounded-2xl space-y-3 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-extrabold text-sm truncate">{{ $pv->judul_lagu ?? 'Project Musik' }}</p>
                                    <span class="text-[10px] font-bold text-[#EC6907]">Instrumen: {{ $resolveInstrumenProject($pv) }}</span>
                                </div>
                                <span class="cb-pill cb-pill-lime text-[10px] shrink-0">{{ $pv->status_project }}</span>
                            </div>
                            @if($videoId)
                                <div class="aspect-video w-full rounded-xl overflow-hidden bg-[#23150B]">
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="w-full py-8 text-center bg-[#F9F7F4] rounded-[22px] text-xs font-bold text-[#5C4331]">
                            Belum ada project video yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- TAB REPORT -->
        <div x-show="activeTab === 'progres'" class="space-y-6" x-cloak>
            <section class="cb-surface p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-[#E6E0D6] pb-4">
                    <div>
                        <h2 class="text-sm sm:text-base font-black uppercase tracking-wider">Semua Catatan Progres Belajar</h2>
                        <p class="text-xs text-[#7A6B5E] mt-0.5">Riwayat lengkap perkembangan latihan, kehadiran, dan pengajuan izin Anda.</p>
                    </div>
                    <span class="cb-pill cb-pill-peach text-xs tabular-nums">{{ $riwayatReport->count() }} Catatan</span>
                </div>
                <div class="space-y-3">
                    @forelse ($riwayatReport as $r)
                        @php $isIzinReport = strtolower(trim((string) ($r->status_kehadiran_siswa ?? ''))) === 'izin'; @endphp
                        <div class="p-4 bg-[#F9F7F4] border border-[#E6E0D6] border-l-4 {{ $isIzinReport ? 'border-l-sky-600' : 'border-l-[#EC6907]' }} rounded-2xl space-y-2 text-xs">
                            <div class="flex flex-col sm:flex-row justify-between gap-1 font-bold">
                                <span>{{ date('d M Y', strtotime($r->tgl_pertemuan)) }} • <span class="text-[#EC6907]">{{ $resolveInstrumenReport($r) }}</span></span>
                                <span class="text-[#5C4331]">Pengajar: {{ $r->staf->nama_lengkap ?? 'Tentor' }}</span>
                            </div>
                            <p class="text-[#23150B] bg-white p-3 rounded-xl border border-[#E6E0D6]">
                                {{ $isIzinReport ? ($r->alasan_izin ?? $r->catatan_progres_belajar ?? '-') : ($r->catatan_progres_belajar ?? '-') }}
                            </p>
                        </div>
                    @empty
                        <p class="text-xs text-[#7A6B5E] py-10 text-center">Belum ada riwayat catatan progres belajar.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- TAB RIWAYAT PEMBAYARAN -->
        <div x-show="activeTab === 'pembayaran'" class="space-y-6" x-cloak>
            <section class="cb-panel-orange p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 border-b border-white/20 pb-4">
                    <div>
                        <h2 class="text-sm sm:text-base font-black uppercase tracking-wider text-white">Riwayat Pembayaran</h2>
                        <p class="text-xs text-white/85 mt-0.5">Daftar seluruh transaksi Registrasi, SPP, Konser, dan Project Video.</p>
                    </div>
                    <span class="cb-pill cb-pill-lime text-xs tabular-nums">{{ $riwayatPembayaran->count() }} Transaksi</span>
                </div>
                <div class="overflow-x-auto modern-scroll rounded-2xl bg-white text-[#23150B] text-xs">
                    <table class="w-full text-left border-collapse min-w-[720px]">
                        <thead>
                            <tr class="bg-[#23150B] text-white uppercase font-extrabold text-[10px] tracking-wider">
                                <th class="py-3.5 px-4">No. Nota</th>
                                <th class="py-3.5 px-4">Tanggal Bayar</th>
                                <th class="py-3.5 px-4">Jenis Pembayaran</th>
                                <th class="py-3.5 px-4">Metode</th>
                                <th class="py-3.5 px-4">Nominal</th>
                                <th class="py-3.5 px-4 text-center">Bukti</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E6E0D6]">
                            @forelse ($riwayatPembayaran as $p)
                                @php
                                    $rawBukti = $p->bukti_pembayaran ?? null;
                                    $urlBukti = null;
                                    if (!empty($rawBukti)) {
                                        if (\Illuminate\Support\Str::startsWith($rawBukti, ['http://', 'https://'])) {
                                            $urlBukti = $rawBukti;
                                        } else {
                                            $cleanPath = ltrim(preg_replace('/^(public\/|images\/bukti_pembayaran\/|bukti_pembayaran\/)/', '', $rawBukti), '/');
                                            $urlBukti = asset('images/bukti_pembayaran/' . $cleanPath);
                                        }
                                    }
                                @endphp
                                <tr class="hover:bg-[#F9F7F4]">
                                    <td class="py-3.5 px-4 font-extrabold tabular-nums">{{ $p->id_pembayaran }}</td>
                                    <td class="py-3.5 px-4 tabular-nums">{{ \Carbon\Carbon::parse($p->tgl_bayar)->format('d/m/Y') }}</td>
                                    <td class="py-3.5 px-4 font-bold">{{ $p->jenis_pembayaran }}</td>
                                    <td class="py-3.5 px-4">{{ $p->metode_pembayaran ?? '-' }}</td>
                                    <td class="py-3.5 px-4 font-black tabular-nums">Rp {{ number_format($p->nominal ?? 0, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-4 text-center">
                                        @if($urlBukti)
                                            <button type="button" onclick="openModalBuktiPembayaran('{{ $urlBukti }}', '{{ $p->id_pembayaran }}')"
                                                    class="cb-pill cb-pill-peach text-[10px] cursor-pointer">Lihat Bukti</button>
                                        @else
                                            <span class="text-[#7A6B5E] italic">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="cb-pill cb-pill-green text-[10px]">{{ $p->status_verifikasi ?? 'Lunas' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-[#7A6B5E] italic">Belum ada riwayat pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- TAB PROJECT VIDEO -->
        <div x-show="activeTab === 'project'" class="space-y-6" x-cloak>
            <section class="cb-panel-orange p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-white/20 pb-4">
                    <div>
                        <h2 class="text-sm sm:text-base font-black uppercase tracking-wider text-white">Galeri Project Video Siswa</h2>
                        <p class="text-xs text-white/85 mt-0.5">Kumpulan seluruh video penampilan dan karya musik Anda.</p>
                    </div>
                    <span class="cb-pill cb-pill-lime text-xs tabular-nums">{{ $galeriVideos->count() }} Project</span>
                </div>
                <div class="flex flex-nowrap gap-4 overflow-x-auto modern-scroll pb-3 snap-x snap-mandatory scroll-smooth">
                    @forelse ($galeriVideos as $pv)
                        @php
                            preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/))([a-zA-Z0-9_-]{11})/', (string) ($pv->link_video ?? ''), $matches);
                            $videoId = $matches[1] ?? null;
                        @endphp
                        <div class="min-w-[270px] sm:min-w-[310px] max-w-[340px] shrink-0 snap-start p-4 bg-[#F9F7F4] text-[#23150B] border border-[#E6E0D6] rounded-2xl space-y-3 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-extrabold text-sm truncate">{{ $pv->judul_lagu ?? 'Project Musik' }}</p>
                                    <span class="text-[10px] font-bold text-[#EC6907]">Instrumen: {{ $resolveInstrumenProject($pv) }}</span>
                                </div>
                                <span class="cb-pill cb-pill-lime text-[10px] shrink-0">{{ $pv->status_project }}</span>
                            </div>
                            @if($videoId)
                                <div class="aspect-video w-full rounded-xl overflow-hidden bg-[#23150B]">
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="w-full py-12 text-center bg-[#F9F7F4] rounded-[22px] text-xs font-bold text-[#5C4331]">
                            Belum ada galeri project video.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- MODAL PROFIL SAYA (SELARAS STAF) -->
        <div id="modalProfilSiswa"
             onclick="if (event.target === this) closeModalProfilSiswa()"
             style="background-color: rgba(35, 21, 11, 0.72); backdrop-filter: blur(4px);"
             class="fixed inset-0 z-50 flex items-center justify-center {{ $hasGantiPasswordError ? '' : 'hidden' }} p-4 overflow-y-auto">
            <div class="cb-surface max-w-lg w-full p-6 space-y-5 my-auto"
                 x-data="{ showPasswordForm: {{ $hasGantiPasswordError ? 'true' : 'false' }} }"
                 x-on:reset-profil-modal.window="showPasswordForm = {{ $hasGantiPasswordError ? 'true' : 'false' }}"
                 x-on:open-password-form.window="showPasswordForm = true">
                <div class="flex items-start justify-between gap-3 border-b border-[#E6E0D6] pb-3.5">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Akun & Keamanan</span>
                        <h3 class="text-base font-black text-[#23150B] mt-1">Profil Saya</h3>
                        <p class="text-xs text-[#7A6B5E] mt-0.5">Informasi akun siswa dan pengaturan password.</p>
                    </div>
                    <button type="button" onclick="closeModalProfilSiswa()" class="w-8 h-8 rounded-xl text-[#7A6B5E] hover:bg-[#F9F7F4] font-black cursor-pointer">×</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs bg-[#F9F7F4] border border-[#E6E0D6] rounded-2xl p-4">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E] block">ID Siswa</span>
                        <span class="font-black text-[#23150B] tabular-nums">{{ $siswa->id_siswa ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E] block">Nama Panggilan</span>
                        <span class="font-black text-[#23150B]">{{ $siswa->nama_panggilan ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E] block">Instrumen Utama</span>
                        <span class="font-extrabold text-[#EC6907]">{{ $siswa->instrumen->nama_instrumen ?? 'Musik' }}</span>
                    </div>
                </div>

                @if($hasGantiPasswordError)
                    <div class="p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($gantiPasswordBag->all() as $err) <li>{{ $err }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <div x-show="!showPasswordForm" class="flex flex-wrap items-center justify-between gap-2.5 pt-2 border-t border-[#E6E0D6] text-xs">
                    <button type="button"
                            @click="showPasswordForm = true"
                            class="px-4 py-2.5 rounded-xl bg-[#EC6907] hover:bg-orange-500 text-white font-extrabold transition cursor-pointer">
                        Ganti Password
                    </button>
                    <button type="button" onclick="closeModalProfilSiswa()" class="px-4 py-2.5 rounded-xl border border-[#E6E0D6] font-bold cursor-pointer">
                        Tutup
                    </button>
                </div>

                <form x-show="showPasswordForm" x-cloak action="{{ route('siswa.password.update') }}" method="POST" class="space-y-4 text-xs pt-2 border-t border-[#E6E0D6]">
                    @csrf
                    <div>
                        <label for="current_password" class="block font-extrabold uppercase tracking-wider mb-1.5">Password Saat Ini *</label>
                        <input type="password" name="current_password" id="current_password" :required="showPasswordForm" class="cb-input w-full px-3.5 py-2.5">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="new_password" class="block font-extrabold uppercase tracking-wider mb-1.5">Password Baru *</label>
                            <input type="password" name="password" id="new_password" :required="showPasswordForm" class="cb-input w-full px-3.5 py-2.5">
                        </div>
                        <div>
                            <label for="new_password_confirmation" class="block font-extrabold uppercase tracking-wider mb-1.5">Konfirmasi Password *</label>
                            <input type="password" name="password_confirmation" id="new_password_confirmation" :required="showPasswordForm" class="cb-input w-full px-3.5 py-2.5">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2.5 pt-3 border-t border-[#E6E0D6]">
                        <button type="button" @click="showPasswordForm = false" class="px-4 py-2.5 rounded-xl border border-[#E6E0D6] font-bold cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#23150B] hover:bg-[#EC6907] text-[#EDF277] hover:text-white font-extrabold transition cursor-pointer">Simpan Password</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL PERINGATAN PASSWORD LAMA -->
        <div id="modalPeringatanPassword"
             onclick="if (event.target === this) tutupPeringatanPassword()"
             style="background-color: rgba(35, 21, 11, 0.72); backdrop-filter: blur(4px);"
             class="fixed inset-0 z-50 flex items-center justify-center hidden p-4 overflow-y-auto">
            <div class="cb-surface max-w-md w-full p-6 space-y-5 my-auto">
                <div class="space-y-1">
                    <span class="cb-pill cb-pill-peach text-[10px]">Peringatan Keamanan</span>
                    <h3 class="text-base font-black text-[#23150B] mt-1">Anda Masih Menggunakan Password Lama</h3>
                    <p class="text-xs text-[#5C4331] leading-relaxed">
                        Demi keamanan akun Anda, disarankan segera mengganti password awal/lama dengan password baru.
                    </p>
                </div>
                <div class="flex justify-end gap-2.5 pt-3 border-t border-[#E6E0D6] text-xs">
                    <button type="button" onclick="tutupPeringatanPassword()" class="px-4 py-2.5 rounded-xl border border-[#E6E0D6] font-bold cursor-pointer">Nanti Saja</button>
                    <button type="button" onclick="tutupPeringatanPassword(); openModalProfilSiswa(true);" class="px-5 py-2.5 rounded-xl bg-[#23150B] hover:bg-[#EC6907] text-[#EDF277] hover:text-white font-extrabold transition cursor-pointer">Ganti Password Sekarang</button>
                </div>
            </div>
        </div>

        <!-- MODAL IZIN LES -->
        <div id="modalIzinSiswa"
             onclick="if (event.target === this) closeModalIzinSiswa()"
             style="background-color: rgba(35, 21, 11, 0.72); backdrop-filter: blur(4px);"
             class="fixed inset-0 z-50 flex items-center justify-center hidden p-4 overflow-y-auto">
            <div class="cb-surface max-w-md w-full p-6 space-y-5 my-auto">
                <div class="flex items-start justify-between gap-3 border-b border-[#E6E0D6] pb-3.5">
                    <div>
                        <span class="cb-pill cb-pill-sky text-[10px]">Konfirmasi Kehadiran</span>
                        <h3 class="text-base font-black text-[#23150B] mt-1">Ajukan Izin Tidak Hadir Les</h3>
                        <p id="subjudulModalIzin" class="text-xs text-[#7A6B5E] mt-0.5">Pengajuan izin tidak mengurangi kuota les.</p>
                    </div>
                    <button type="button" onclick="closeModalIzinSiswa()" class="w-8 h-8 rounded-xl text-[#7A6B5E] hover:bg-[#F9F7F4] font-black cursor-pointer">×</button>
                </div>
                <form action="{{ route('siswa.izin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label for="select_jadwal_izin" class="block font-extrabold uppercase tracking-wider mb-1.5">Jadwal Les *</label>
                        <select name="id_jadwal" id="select_jadwal_izin" required class="cb-input w-full px-3.5 py-2.5 font-semibold">
                            @if(isset($jadwals) && $jadwals->count() > 1)
                                <option value="">-- Pilih Jadwal Les --</option>
                            @endif
                            @foreach($jadwals ?? [] as $jOpt)
                                <option value="{{ $jOpt->id_jadwal }}">
                                    {{ $jOpt->hari }} | {{ \Carbon\Carbon::parse($jOpt->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jOpt->jam_selesai)->format('H:i') }} ({{ $jOpt->staf->nama_lengkap ?? 'Pengajar' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="tgl_izin_siswa" class="block font-extrabold uppercase tracking-wider mb-1.5">Tanggal Pertemuan *</label>
                        <input type="date" name="tgl_pertemuan" id="tgl_izin_siswa" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required class="cb-input w-full px-3.5 py-2.5 font-semibold">
                    </div>
                    <div>
                        <label for="alasan_izin_siswa" class="block font-extrabold uppercase tracking-wider mb-1.5">Alasan Izin *</label>
                        <textarea name="alasan_izin" id="alasan_izin_siswa" rows="3" required class="cb-input w-full px-3.5 py-2.5"></textarea>
                    </div>
                    <div>
                        <label for="foto_bukti_izin" class="block font-extrabold uppercase tracking-wider mb-1.5">Bukti Izin (Opsional)</label>
                        <input type="file" name="foto_presensi" id="foto_bukti_izin" accept="image/jpeg,image/png,image/jpg,image/webp" class="cb-input w-full px-3 py-2">
                    </div>
                    <div class="flex justify-end gap-2.5 pt-3 border-t border-[#E6E0D6]">
                        <button type="button" onclick="closeModalIzinSiswa()" class="px-4 py-2.5 rounded-xl border border-[#E6E0D6] font-bold cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#23150B] hover:bg-[#EC6907] text-[#EDF277] hover:text-white font-extrabold transition cursor-pointer">Kirim Izin</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL COURSE BARU -->
        <div id="modalCourseBaru"
             onclick="if (event.target === this) closeModalCourseBaru()"
             style="background-color: rgba(35, 21, 11, 0.72); backdrop-filter: blur(4px);"
             class="fixed inset-0 z-50 flex items-center justify-center hidden p-4 overflow-y-auto">
            <div class="cb-surface max-w-md w-full p-6 space-y-5 my-auto">
                <div class="flex items-start justify-between gap-3 border-b border-[#E6E0D6] pb-3.5">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Program Tambahan</span>
                        <h3 class="text-base font-black text-[#23150B] mt-1">Pendaftaran Course Baru</h3>
                        <p class="text-xs text-[#7A6B5E] mt-0.5">Instrumen utama: <strong>{{ $siswa->instrumen->nama_instrumen ?? '-' }}</strong>.</p>
                    </div>
                    <button type="button" onclick="closeModalCourseBaru()" class="w-8 h-8 rounded-xl text-[#7A6B5E] hover:bg-[#F9F7F4] font-black cursor-pointer">×</button>
                </div>
                <form action="{{ route('siswa.course_baru.daftar') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label for="select_instrumen_baru" class="block font-extrabold uppercase tracking-wider mb-1.5">Pilih Instrumen *</label>
                        <select name="id_instrumen" id="select_instrumen_baru" required class="cb-input w-full px-3.5 py-2.5 font-semibold">
                            <option value="">-- Pilih Instrumen --</option>
                            @foreach($instrumens ?? [] as $inst)
                                <option value="{{ $inst->id_instrumen }}">{{ $inst->nama_instrumen }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="catatan_course_baru" class="block font-extrabold uppercase tracking-wider mb-1.5">Catatan / Preferensi Jadwal</label>
                        <textarea name="catatan" id="catatan_course_baru" rows="2" class="cb-input w-full px-3.5 py-2.5"></textarea>
                    </div>
                    <div class="flex justify-end gap-2.5 pt-3 border-t border-[#E6E0D6]">
                        <button type="button" onclick="closeModalCourseBaru()" class="px-4 py-2 rounded-xl border border-[#E6E0D6] font-bold cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#23150B] hover:bg-[#EC6907] text-[#EDF277] hover:text-white font-extrabold transition cursor-pointer">Ajukan Course Baru</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL BUKTI PEMBAYARAN -->
        <div id="modalBuktiPembayaran"
             onclick="if (event.target === this) closeModalBuktiPembayaran()"
             style="background-color: rgba(35, 21, 11, 0.72); backdrop-filter: blur(4px);"
             class="fixed inset-0 z-50 flex items-center justify-center hidden p-4 overflow-y-auto">
            <div class="cb-surface max-w-lg w-full p-6 space-y-4 my-auto">
                <div class="flex items-center justify-between gap-3 border-b border-[#E6E0D6] pb-3">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Bukti Pembayaran</span>
                        <h3 id="judulModalBukti" class="text-sm font-black text-[#23150B] mt-1">No. Nota: -</h3>
                    </div>
                    <button type="button" onclick="closeModalBuktiPembayaran()" class="w-8 h-8 rounded-xl text-[#7A6B5E] hover:bg-[#F9F7F4] font-black cursor-pointer">×</button>
                </div>
                <div class="bg-[#F9F7F4] border border-[#E6E0D6] rounded-2xl p-3 flex items-center justify-center max-h-[65vh] overflow-auto">
                    <img id="gambarBuktiPembayaran" src="" alt="Bukti Pembayaran" class="max-w-full max-h-[58vh] object-contain rounded-xl">
                </div>
                <div class="flex items-center justify-between gap-3 text-xs">
                    <a id="linkTabBaruBukti" href="#" target="_blank" rel="noopener noreferrer" class="font-extrabold text-[#EC6907] hover:underline">Buka di Tab Baru ↗</a>
                    <button type="button" onclick="closeModalBuktiPembayaran()" class="px-4 py-2 rounded-xl bg-[#23150B] text-[#EDF277] font-extrabold cursor-pointer">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModalProfilSiswa(openPasswordForm = false) {
            const modal = document.getElementById('modalProfilSiswa');
            modal?.classList.remove('hidden');
            window.dispatchEvent(new CustomEvent('reset-profil-modal'));
            if (openPasswordForm) {
                setTimeout(() => window.dispatchEvent(new CustomEvent('open-password-form')), 0);
            }
        }
        function closeModalProfilSiswa() {
            document.getElementById('modalProfilSiswa')?.classList.add('hidden');
            window.dispatchEvent(new CustomEvent('reset-profil-modal'));
        }
        function openModalGantiPassword() { openModalProfilSiswa(true); }
        function closeModalGantiPassword() { closeModalProfilSiswa(); }
        function tutupPeringatanPassword() { document.getElementById('modalPeringatanPassword')?.classList.add('hidden'); }

        function openModalIzinSiswa(idJadwal = '', labelJadwal = '') {
            const modal = document.getElementById('modalIzinSiswa');
            const selectJadwal = document.getElementById('select_jadwal_izin');
            const subjudul = document.getElementById('subjudulModalIzin');
            if (selectJadwal && idJadwal) selectJadwal.value = idJadwal;
            if (subjudul) {
                subjudul.textContent = labelJadwal
                    ? 'Jadwal dipilih: ' + labelJadwal + '. Pengajuan izin tidak mengurangi kuota les.'
                    : 'Pengajuan izin akan diteruskan ke pengajar dan tidak mengurangi kuota les.';
            }
            modal?.classList.remove('hidden');
        }
        function closeModalIzinSiswa() { document.getElementById('modalIzinSiswa')?.classList.add('hidden'); }
        function openModalCourseBaru() { document.getElementById('modalCourseBaru')?.classList.remove('hidden'); }
        function closeModalCourseBaru() { document.getElementById('modalCourseBaru')?.classList.add('hidden'); }
        function openModalBuktiPembayaran(url, noNota) {
            const modal = document.getElementById('modalBuktiPembayaran');
            const img = document.getElementById('gambarBuktiPembayaran');
            const judul = document.getElementById('judulModalBukti');
            const linkBaru = document.getElementById('linkTabBaruBukti');
            if (judul) judul.textContent = 'No. Nota: ' + noNota;
            if (img) img.src = url;
            if (linkBaru) linkBaru.href = url;
            modal?.classList.remove('hidden');
        }
        function closeModalBuktiPembayaran() {
            const img = document.getElementById('gambarBuktiPembayaran');
            document.getElementById('modalBuktiPembayaran')?.classList.add('hidden');
            if (img) img.src = '';
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeModalProfilSiswa();
                tutupPeringatanPassword();
                closeModalIzinSiswa();
                closeModalCourseBaru();
                closeModalBuktiPembayaran();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            const perluGanti = @json($perluGantiPassword);
            const modalProfil = document.getElementById('modalProfilSiswa');
            const modalWarn = document.getElementById('modalPeringatanPassword');
            if (perluGanti && modalProfil && modalProfil.classList.contains('hidden')) {
                modalWarn?.classList.remove('hidden');
            }
        });
    </script>
@endsection
