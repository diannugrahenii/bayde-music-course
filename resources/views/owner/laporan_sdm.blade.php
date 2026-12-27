@extends('layouts.app')

@section('title', 'Laporan SDM')
@section('body_class', 'bg-[#F9F7F4] text-[#23150B] overflow-x-hidden')

@push('styles')
<style>
    .cb-filter-dark {
        background: #23150B !important;
        color: #FFFFFF !important;
        position: relative;
        overflow: hidden;
    }
    .cb-filter-dark::before,
    .cb-filter-dark::after {
        display: none !important;
        content: none !important;
    }

    @media (max-width: 639.98px) {
        .cb-stat-card {
            padding: 0.65rem !important;
            border-radius: 16px !important;
        }
        .cb-stat-card .cb-pill {
            font-size: 8px !important;
            padding: 0.2rem 0.4rem !important;
        }
        .cb-stat-card p.text-2xl,
        .cb-stat-card p.text-xl,
        .cb-stat-card p.text-3xl {
            font-size: 0.9rem !important;
            line-height: 1.2 !important;
        }
    }

    @media print {
        @page { size: A4 portrait; margin: 16mm 16mm; }
        .no-print,
        #app-sidebar,
        #sidebar-backdrop,
        header,
        nav { display: none !important; }

        /* Paksa seluruh section jadwal & isinya tidak muncul di PDF */
        section.no-print,
        section.no-print *,
        #tabelJadwalSdm,
        #tabelJadwalSdm *,
        #cariGuruJadwal,
        #cariTanggalJadwal,
        #resetCariJadwal,
        #jadwalCountBadge {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        html, body, main {
            background: #ffffff !important;
            color: #1f2937 !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            display: block !important;
            box-shadow: none !important;
            font-family: "Times New Roman", Times, Georgia, serif !important;
            font-size: 10pt !important;
            line-height: 1.45 !important;
        }

        .print-clean {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            margin: 0 0 16px 0 !important;
        }

        .print-doc-header {
            text-align: center;
            margin: 8px 0 14px 0;
        }
        .print-doc-title {
            font-size: 12pt !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #111827 !important;
            border-bottom: 1.5px solid #334155;
            display: inline-block;
            padding-bottom: 3px;
        }
        .print-doc-meta {
            font-size: 9pt !important;
            color: #4b5563 !important;
            margin-top: 5px;
        }

        .print-section-title {
            font-size: 9.5pt !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #334155 !important;
            margin: 14px 0 6px 0 !important;
        }

        .print-table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 9.5pt !important;
            color: #1f2937 !important;
        }

        .print-table th,
        .print-table td {
            border: 1px solid #cbd5e1 !important;
            padding: 6px 8px !important;
            background: #ffffff !important;
            color: #1f2937 !important;
            border-radius: 0 !important;
            vertical-align: middle !important;
        }

        .print-table th {
            font-weight: 700 !important;
            text-transform: uppercase;
            font-size: 8.5pt !important;
            letter-spacing: 0.03em;
            background: #f8fafc !important;
            color: #0f172a !important;
        }

        .print-badge {
            background: transparent !important;
            color: #334155 !important;
            padding: 0 !important;
            border-radius: 0 !important;
            font-weight: 600 !important;
        }

        .animate-fade-up { animation: none !important; opacity: 1 !important; transform: none !important; }
        table { page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
        thead { display: table-header-group; }
    }
</style>
@endpush

@section('navbar')
    <div class="no-print">
        @include('owner.navbar')
    </div>
@endsection

@section('content')
    @php
        $collectionStaf = $stafs ?? collect();
        $collectionJadwal = $jadwals ?? collect();
        $rekapJadwal = $jumlahJadwalPerStaf ?? collect();
        $statusVal = $statusFilter ?? 'Semua';
    @endphp

    <div class="space-y-5 sm:space-y-6 text-[#23150B] w-full max-w-full overflow-x-clip">

        <!-- HEADER LAYAR (TIDAK TAMPIL DI PDF) -->
        <div class="no-print flex flex-col sm:flex-row sm:items-end justify-between gap-3 animate-fade-up">
            <div class="min-w-0">
                <h1 class="cb-heading text-xl sm:text-3xl font-extrabold leading-tight">
                    Laporan Data SDM & Jadwal Mengajar
                </h1>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Rekapitulasi keaktifan staf, beban jadwal pengajar, serta distribusi ruang studio.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0 relative z-30">
                <a href="{{ route('owner.laporan.sdm.excel', request()->only(['status'])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#23150B] hover:bg-[#EC6907] text-[#EDF277] hover:text-white text-xs font-extrabold cursor-pointer transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Cetak Excel</span>
                </a>

                <button type="button"
                        id="btnCetakPdf"
                        onclick="window.print()"
                        class="cb-btn-orange inline-flex items-center gap-2 px-4 py-2.5 text-xs font-extrabold cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Cetak / Simpan PDF</span>
                </button>
            </div>
        </div>

        <!-- KOP & JUDUL KHUSUS PDF -->
        <div class="hidden print:block">
            @include('owner.kop_laporan')
            <div class="print-doc-header">
                <div class="print-doc-title">Laporan Sumber Daya Manusia (SDM)</div>
                <p class="print-doc-meta">
                    Filter Status: {{ $statusVal }}
                     |  Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
                </p>
            </div>
        </div>

        <!-- BAR FILTER (AUTO-SUBMIT) -->
        <form method="GET" action="{{ route('owner.laporan.sdm') }}"
              class="no-print cb-filter-dark rounded-[22px] p-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs animate-fade-up">
            <div class="relative z-10 sm:col-span-2">
                <label class="block text-[10px] font-extrabold uppercase tracking-wider text-[#C7B9AC] mb-1">Filter Status Staf</label>
                <select name="status" onchange="this.form.submit()" class="cb-select w-full px-3.5 py-2.5 font-extrabold cursor-pointer bg-[#F9F7F4] text-[#23150B]">
                    @foreach(['Semua', 'Aktif', 'Nonaktif'] as $optStatus)
                        <option value="{{ $optStatus }}" {{ strtolower($statusVal) === strtolower($optStatus) ? 'selected' : '' }}>{{ $optStatus }}</option>
                    @endforeach
                </select>
            </div>
            <div class="relative z-10 flex items-end">
                <a href="{{ route('owner.laporan.sdm') }}"
                   class="w-full text-center px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold transition">
                    Reset Filter
                </a>
            </div>
        </form>

        <!-- RINGKASAN KARTU LAYAR -->
        <div class="no-print grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 animate-fade-up">
            <div class="cb-stat-card cb-card-stone min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-green">Bertugas</span>
                </div>
                <div class="mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E] truncate">Staf Aktif</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $totalStafAktif ?? 0 }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-dark min-w-0">
                <div class="relative z-10 flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-white">Arsip / Cuti</span>
                </div>
                <div class="relative z-10 mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#C7B9AC] truncate">Staf Nonaktif</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $totalStafNonaktif ?? 0 }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-orange min-w-0">
                <div class="relative z-10 flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-white">Instruktur</span>
                </div>
                <div class="relative z-10 mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-white/85 truncate">Total Pengajar</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $totalPengajar ?? 0 }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-stone min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-sky">Sesi</span>
                </div>
                <div class="mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E] truncate">Total Slot Jadwal</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $collectionJadwal->count() }}</p>
                </div>
            </div>
        </div>

        <!-- RINGKASAN KHUSUS PDF -->
        <div class="hidden print:block mb-3">
            <p class="print-section-title">Ringkasan SDM</p>
            <table class="print-table">
                <tbody>
                    <tr>
                        <td style="width: 34%; text-align: center;"><strong>Staf Aktif:</strong> {{ $totalStafAktif ?? 0 }}</td>
                        <td style="width: 33%; text-align: center;"><strong>Staf Nonaktif:</strong> {{ $totalStafNonaktif ?? 0 }}</td>
                        <td style="width: 33%; text-align: center;"><strong>Total Pengajar:</strong> {{ $totalPengajar ?? 0 }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- TABEL 1: DAFTAR STAF & PENGAJAR -->
        <section class="cb-orange-panel p-4 sm:p-7 space-y-4 print-clean animate-fade-up">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/20 print:border-none pb-3 print:pb-0">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wider text-white print:hidden">
                        Daftar Staf & Pengajar
                    </h2>
                    <p class="print-section-title hidden print:block">Daftar Staf & Pengajar</p>
                    <p class="no-print text-xs font-medium text-white/85 mt-0.5">
                        Profil singkat, peran, kontak, dan beban jadwal per staf
                    </p>
                </div>
                <span class="no-print cb-pill cb-pill-lime text-xs tabular-nums">
                    {{ $collectionStaf->count() }} Orang
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table print-table text-left w-full">
                    <thead>
                        <tr>
                            <th class="w-10 text-center">No</th>
                            <th>Nama Lengkap</th>
                            <th>Spesialisasi / Role</th>
                            <th>No. HP / Email</th>
                            <th class="text-center">Jumlah Jadwal</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($collectionStaf as $index => $staf)
                            @php
                                $roleText = ($staf->roles && $staf->roles->isNotEmpty())
                                    ? $staf->roles->pluck('nama_role')->implode(', ')
                                    : ($staf->spesialisasi ?? '-');
                                $jmlJadwal = $rekapJadwal->get($staf->id_staf, 0);
                                $namaStafItem = $staf->nama_lengkap ?? '-';
                                $inisialStaf = strtoupper(mb_substr(trim($namaStafItem), 0, 1));
                                $isAktif = strtolower($staf->status ?? '') === 'aktif';
                            @endphp
                            <tr>
                                <td class="text-center font-bold text-[#7A6B5E] print:text-[#4b5563] tabular-nums">{{ $index + 1 }}</td>
                                <td class="font-extrabold text-[#23150B] print:text-[#111827] print:font-normal">
                                    <div class="flex items-center gap-2.5">
                                        <span class="no-print w-8 h-8 rounded-full bg-[#23150B] text-[#EDF277] font-extrabold text-xs flex items-center justify-center shrink-0">
                                            {{ $inisialStaf }}
                                        </span>
                                        <span>{{ $namaStafItem }}</span>
                                    </div>
                                </td>
                                <td class="font-semibold text-[#5C4331] print:text-[#1f2937]">
                                    <span class="block font-extrabold text-[#23150B] print:text-[#111827] print:font-normal">{{ $staf->spesialisasi ?? '-' }}</span>
                                    @if($staf->roles && $staf->roles->isNotEmpty())
                                        <span class="block text-[11px] text-[#7A6B5E] print:text-[#4b5563]">Role: {{ $roleText }}</span>
                                    @endif
                                </td>
                                <td class="font-semibold text-[#5C4331] print:text-[#1f2937]">
                                    <span class="block font-bold text-[#23150B] print:text-[#111827] print:font-normal">{{ $staf->no_hp_staf ?? '-' }}</span>
                                    @if(!empty($staf->email))
                                        <span class="block text-[11px] text-[#7A6B5E] print:text-[#4b5563]">{{ $staf->email }}</span>
                                    @endif
                                </td>
                                <td class="text-center font-extrabold tabular-nums">
                                    <span class="cb-pill cb-pill-peach text-xs print-badge">{{ $jmlJadwal }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="cb-pill {{ $isAktif ? 'cb-pill-green' : 'cb-pill-white' }} text-[10px] print-badge">
                                        {{ $staf->status ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center font-bold text-[#5C4331] print:text-[#4b5563]">
                                    Belum ada data staf yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- TABEL 2: RINCIAN JADWAL MENGAJAR (LAYAR SAJA, DENGAN BACKGROUND CARD) -->
        <section class="no-print cb-orange-panel rounded-[24px] p-4 sm:p-7 space-y-4 animate-fade-up">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/20 pb-3">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wider text-white">
                        Rincian Jadwal Mengajar
                    </h2>
                    <p class="text-xs text-white/85 font-medium mt-0.5">
                        Pemetaan sesi pengajar, waktu kursus, peserta, dan ruangan
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs tabular-nums" id="jadwalCountBadge">
                    {{ $collectionJadwal->count() }} Jadwal
                </span>
            </div>

            <!-- PENCARIAN NAMA GURU & TANGGAL -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
                <div class="sm:col-span-2">
                    <label for="cariGuruJadwal" class="block text-[10px] font-extrabold uppercase tracking-wider text-white/85 mb-1">
                        Cari Nama Guru / Staf
                    </label>
                    <input type="text"
                           id="cariGuruJadwal"
                           placeholder="Ketik nama pengajar..."
                           class="cb-input w-full px-3.5 py-2 font-semibold bg-[#F9F7F4] text-[#23150B]">
                </div>
                <div>
                    <label for="cariTanggalJadwal" class="block text-[10px] font-extrabold uppercase tracking-wider text-white/85 mb-1">
                        Filter Tanggal / Hari
                    </label>
                    <div class="flex items-center gap-1.5">
                        <input type="date"
                               id="cariTanggalJadwal"
                               class="cb-input w-full px-3 py-2 font-semibold bg-[#F9F7F4] text-[#23150B]">
                        <button type="button"
                                id="resetCariJadwal"
                                class="px-3 py-2 rounded-xl bg-[#23150B] hover:bg-[#3a2516] text-[#EDF277] font-extrabold shrink-0 cursor-pointer transition">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table text-left w-full" id="tabelJadwalSdm">
                    <thead>
                        <tr>
                            <th class="w-10 text-center">No</th>
                            <th>Pengajar / Staf</th>
                            <th>Tanggal / Hari & Jam</th>
                            <th>Siswa / Pendaftar</th>
                            <th>Kelas / Ruangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($collectionJadwal as $idx => $jadwal)
                            @php
                                $namaGuru = $jadwal->staf->nama_lengkap ?? '-';
                                $namaPeserta = $jadwal->siswa->nama_lengkap ?? ($jadwal->pendaftaran->nama_lengkap ?? '-');
                                $jamTampil = trim(($jadwal->jam_mulai ?? '') . (!empty($jadwal->jam_selesai) ? ' - ' . $jadwal->jam_selesai : ''));
                                $tglRaw = $jadwal->tanggal ?? $jadwal->tgl_jadwal ?? null;
                                $tglIso = $tglRaw ? \Carbon\Carbon::parse($tglRaw)->toDateString() : '';
                                $tglLabel = $tglRaw ? \Carbon\Carbon::parse($tglRaw)->format('d M Y') : ($jadwal->hari ?? '-');
                            @endphp
                            <tr class="jadwal-row"
                                data-guru="{{ mb_strtolower(trim($namaGuru)) }}"
                                data-tanggal="{{ $tglIso }}"
                                data-hari="{{ mb_strtolower(trim($jadwal->hari ?? '')) }}">
                                <td class="text-center font-bold text-[#7A6B5E] tabular-nums row-no">{{ $idx + 1 }}</td>
                                <td class="font-extrabold text-[#23150B]">{{ $namaGuru }}</td>
                                <td class="whitespace-nowrap font-bold text-[#23150B]">
                                    <span>{{ $tglLabel }}</span>
                                    @if($tglRaw && !empty($jadwal->hari))
                                        <span class="text-[#7A6B5E] font-semibold">({{ $jadwal->hari }})</span>
                                    @endif
                                    @if($jamTampil !== '')
                                        <span class="text-[#EC6907]">• {{ $jamTampil }}</span>
                                    @endif
                                </td>
                                <td class="font-semibold text-[#5C4331]">{{ $namaPeserta }}</td>
                                <td>
                                    <span class="cb-pill cb-pill-sky text-[10px]">
                                        {{ $jadwal->kelas->nama_kelas ?? ($jadwal->ruangan ?? '-') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center font-bold text-[#5C4331]">
                                    Belum ada data jadwal mengajar yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="jadwalEmptyFilterRow" class="hidden">
                            <td colspan="5" class="py-8 text-center font-bold text-[#5C4331]">
                                Tidak ada jadwal yang cocok dengan pencarian guru atau tanggal.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- BLOK PENGESAHAN KHUSUS PDF -->
        <div class="hidden print:block">
            @include('owner.ttd_laporan')
        </div>

    </div>

    <script>
        (function () {
            const guruInput = document.getElementById('cariGuruJadwal');
            const tglInput = document.getElementById('cariTanggalJadwal');
            const resetBtn = document.getElementById('resetCariJadwal');
            const badge = document.getElementById('jadwalCountBadge');
            const emptyRow = document.getElementById('jadwalEmptyFilterRow');
            const rows = Array.from(document.querySelectorAll('#tabelJadwalSdm tbody tr.jadwal-row'));

            if (!rows.length) return;

            function filterJadwal() {
                const qGuru = (guruInput?.value || '').trim().toLowerCase();
                const qTgl = (tglInput?.value || '').trim();
                let visibleCount = 0;

                rows.forEach((row) => {
                    const guru = row.dataset.guru || '';
                    const tgl = row.dataset.tanggal || '';
                    const matchGuru = !qGuru || guru.includes(qGuru);
                    const matchTgl = !qTgl || tgl === qTgl;
                    const show = matchGuru && matchTgl;

                    row.style.display = show ? '' : 'none';
                    if (show) {
                        visibleCount += 1;
                        const noCell = row.querySelector('.row-no');
                        if (noCell) noCell.textContent = visibleCount;
                    }
                });

                if (badge) badge.textContent = visibleCount + ' Jadwal';
                if (emptyRow) emptyRow.classList.toggle('hidden', visibleCount > 0);
            }

            guruInput?.addEventListener('input', filterJadwal);
            tglInput?.addEventListener('change', filterJadwal);
            resetBtn?.addEventListener('click', function () {
                if (guruInput) guruInput.value = '';
                if (tglInput) tglInput.value = '';
                filterJadwal();
            });
        })();
    </script>
@endsection