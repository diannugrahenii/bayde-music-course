@extends('layouts.app')

@section('title', 'Laporan Keuangan')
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

    .cb-method-card {
        background: #F9F7F4 !important;
        border-radius: 22px !important;
        border: 1px solid rgba(255, 255, 255, 0.7) !important;
        box-shadow: 0 8px 20px rgba(35, 21, 11, 0.08) !important;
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
        .cb-method-card {
            padding: 0.75rem !important;
            border-radius: 18px !important;
        }
        .cb-method-card .cb-pill {
            font-size: 8px !important;
            padding: 0.18rem 0.38rem !important;
        }
    }

    @media print {
        @page { size: A4 portrait; margin: 16mm 16mm; }
        .no-print,
        #app-sidebar,
        #sidebar-backdrop,
        header,
        nav { display: none !important; }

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

        .print-table tr.total-row td {
            background: #f1f5f9 !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            border-top: 1.5px solid #64748b !important;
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
        $collectionBayar = $pembayarans ?? collect();
        $siswaBelumLunas = $siswaBelumLunas ?? collect();
        $dariVal = $dari ?? null;
        $sampaiVal = $sampai ?? null;
        $jenisVal = $jenis ?? 'Semua';
        $minTgl = $collectionBayar->min('tgl_bayar');
        $maxTgl = $collectionBayar->max('tgl_bayar');

        if ($dariVal && $sampaiVal) {
            $labelPeriode = \Carbon\Carbon::parse($dariVal)->format('d M Y') . ' - ' . \Carbon\Carbon::parse($sampaiVal)->format('d M Y');
        } elseif ($dariVal) {
            $labelPeriode = 'Mulai ' . \Carbon\Carbon::parse($dariVal)->format('d M Y');
        } elseif ($sampaiVal) {
            $labelPeriode = 'Sampai ' . \Carbon\Carbon::parse($sampaiVal)->format('d M Y');
        } elseif ($minTgl && $maxTgl) {
            $labelPeriode = \Carbon\Carbon::parse($minTgl)->format('d M Y') . ' - ' . \Carbon\Carbon::parse($maxTgl)->format('d M Y');
        } else {
            $labelPeriode = 'Semua Periode';
        }

        $lunasItems = $collectionBayar->filter(fn($item) => strtolower(trim($item->status_verifikasi ?? '')) === 'lunas');
        $hitungLunas = isset($totalLunas) ? $totalLunas : $lunasItems->sum('nominal');
        $totalSemuaPeriode = $collectionBayar->sum('nominal');

        $rekapMetode = $collectionBayar->groupBy(fn($item) => $item->metode_pembayaran ?: 'Lainnya')
            ->map(fn($group) => ['jumlah' => $group->count(), 'nominal' => $group->sum('nominal')]);

        $opsiJenis = ['Semua', 'Pendaftaran', 'SPP Bulanan', 'Project Video', 'Konser'];
    @endphp

    <div class="space-y-5 sm:space-y-6 text-[#23150B] w-full max-w-full overflow-x-clip">

        <!-- HEADER LAYAR (TIDAK TAMPIL DI PDF) -->
        <div class="no-print flex flex-col sm:flex-row sm:items-end justify-between gap-3 animate-fade-up">
            <div class="min-w-0">
                <h1 class="cb-heading text-xl sm:text-3xl font-extrabold leading-tight">
                    Laporan Keuangan & Pembayaran
                </h1>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Rekapitulasi pemasukan, metode pembayaran, serta daftar siswa yang belum menyelesaikan tagihan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0 relative z-30">
                <a href="{{ route('owner.laporan.keuangan.excel', request()->only(['dari', 'sampai', 'jenis'])) }}"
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
                <div class="print-doc-title">Laporan Keuangan & Pembayaran</div>
                <p class="print-doc-meta">
                    Periode: {{ $labelPeriode }}
                    @if($jenisVal !== 'Semua')  |  Jenis: {{ $jenisVal }} @endif
                     |  Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
                </p>
            </div>
        </div>

        <!-- BAR FILTER -->
        <form method="GET" action="{{ route('owner.laporan.keuangan') }}"
              class="no-print cb-filter-dark rounded-[22px] p-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs animate-fade-up">
            <div class="relative z-10">
                <label class="block text-[10px] font-extrabold uppercase tracking-wider text-[#C7B9AC] mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dariVal }}" onchange="this.form.submit()" class="cb-input w-full px-3.5 py-2.5 font-semibold cursor-pointer bg-[#F9F7F4] text-[#23150B]">
            </div>
            <div class="relative z-10">
                <label class="block text-[10px] font-extrabold uppercase tracking-wider text-[#C7B9AC] mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampaiVal }}" onchange="this.form.submit()" class="cb-input w-full px-3.5 py-2.5 font-semibold cursor-pointer bg-[#F9F7F4] text-[#23150B]">
            </div>
            <div class="relative z-10">
                <label class="block text-[10px] font-extrabold uppercase tracking-wider text-[#C7B9AC] mb-1">Jenis Pembayaran</label>
                <select name="jenis" onchange="this.form.submit()" class="cb-select w-full px-3.5 py-2.5 font-extrabold cursor-pointer bg-[#F9F7F4] text-[#23150B]">
                    @foreach($opsiJenis as $optJenis)
                        <option value="{{ $optJenis }}" {{ $jenisVal === $optJenis ? 'selected' : '' }}>{{ $optJenis }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <!-- RINGKASAN KARTU LAYAR (3 KOLOM) -->
        <div class="no-print grid grid-cols-3 gap-2 sm:gap-4 animate-fade-up">
            <div class="cb-stat-card cb-card-dark min-w-0">
                <div class="relative z-10 flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-lime">Terverifikasi</span>
                </div>
                <div class="relative z-10 mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#C7B9AC] truncate">Pendapatan Lunas</p>
                    <p class="text-sm sm:text-2xl font-extrabold mt-1 tabular-nums leading-tight truncate">
                        Rp {{ number_format($hitungLunas, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-orange min-w-0">
                <div class="relative z-10 flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-white">Masuk</span>
                </div>
                <div class="relative z-10 mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-white/85 truncate">Total Transaksi</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $collectionBayar->count() }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-stone min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-peach">Tertunda</span>
                </div>
                <div class="mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E] truncate">Belum Lunas</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $siswaBelumLunas->count() }}</p>
                </div>
            </div>
        </div>

        <!-- RINGKASAN KHUSUS PDF -->
        <div class="hidden print:block mb-3">
            <p class="print-section-title">Ringkasan Keuangan</p>
            <table class="print-table">
                <tbody>
                    <tr>
                        <td style="width: 45%;"><strong>Pendapatan Lunas:</strong> Rp {{ number_format($hitungLunas, 0, ',', '.') }}</td>
                        <td style="width: 27%; text-align: center;"><strong>Total Transaksi:</strong> {{ $collectionBayar->count() }}</td>
                        <td style="width: 28%; text-align: center;"><strong>Siswa Belum Lunas:</strong> {{ $siswaBelumLunas->count() }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- NOMINAL PER METODE PEMBAYARAN -->
        <section class="cb-orange-panel rounded-[24px] p-4 sm:p-6 space-y-3.5 print-clean animate-fade-up">
            <h2 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-white print:hidden">
                Nominal per Metode Pembayaran
            </h2>

            <div class="no-print grid grid-cols-3 gap-2.5 sm:gap-3.5 text-xs">
                @foreach(['Cash', 'QRIS', 'Transfer'] as $metode)
                    @php
                        $infoMetode = $rekapMetode->get($metode, ['jumlah' => 0, 'nominal' => 0]);
                        $pillMetode = match($metode) {
                            'Cash' => 'cb-pill-green',
                            'QRIS' => 'cb-pill-purple',
                            default => 'cb-pill-sky',
                        };
                    @endphp
                    <div class="cb-method-card p-4 text-[#23150B] flex flex-col justify-between gap-2.5 min-w-0">
                        <div class="flex items-center justify-between gap-1.5">
                            <span class="cb-pill {{ $pillMetode }} text-[10px]">{{ $metode }}</span>
                            <span class="text-[10px] text-[#7A6B5E] font-bold tabular-nums whitespace-nowrap">{{ $infoMetode['jumlah'] }} trx</span>
                        </div>
                        <p class="text-xs sm:text-base font-extrabold text-[#23150B] tabular-nums truncate" title="Rp {{ number_format($infoMetode['nominal'], 0, ',', '.') }}">
                            Rp {{ number_format($infoMetode['nominal'], 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="hidden print:block">
                <p class="print-section-title">Nominal per Metode Pembayaran</p>
                <table class="print-table">
                    <thead>
                        <tr>
                            <th>Metode Pembayaran</th>
                            <th style="text-align:center;">Jumlah Transaksi</th>
                            <th style="text-align:right;">Total Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(['Cash', 'QRIS', 'Transfer'] as $metode)
                            @php $infoMetode = $rekapMetode->get($metode, ['jumlah' => 0, 'nominal' => 0]); @endphp
                            <tr>
                                <td>{{ $metode }}</td>
                                <td style="text-align:center;" class="tabular-nums">{{ $infoMetode['jumlah'] }}</td>
                                <td style="text-align:right;" class="tabular-nums">Rp {{ number_format($infoMetode['nominal'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- TABEL 1: RINCIAN TRANSAKSI PEMBAYARAN -->
        <section class="cb-orange-panel p-4 sm:p-7 space-y-4 print-clean animate-fade-up">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/20 print:border-none pb-3 print:pb-0">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wider text-white print:hidden">
                        Rincian Transaksi Pembayaran
                    </h2>
                    <p class="print-section-title hidden print:block">Rincian Transaksi Pembayaran</p>
                    <p class="no-print text-xs font-medium text-white/85 mt-0.5">Daftar detail transaksi masuk sesuai filter aktif</p>
                </div>
                <span class="no-print cb-pill cb-pill-lime text-xs tabular-nums">
                    {{ $collectionBayar->count() }} Transaksi
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table print-table text-left w-full">
                    <thead>
                        <tr>
                            <th class="w-10 text-center">No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Jenis Pembayaran</th>
                            <th>Metode</th>
                            <th class="text-right">Nominal</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($collectionBayar as $index => $bayar)
                            @php
                                $jenisBayar = $bayar->jenis_pembayaran ?? 'Pembayaran';
                                $labelStatus = $bayar->status_verifikasi ?: 'Lunas';
                                $isLunas = strtolower(trim($labelStatus)) === 'lunas';
                                $pillJenis = match($jenisBayar) {
                                    'Project Video' => 'cb-pill-purple',
                                    'SPP Bulanan'   => 'cb-pill-sky',
                                    'Konser'        => 'cb-pill-lime',
                                    default         => 'cb-pill-peach',
                                };
                            @endphp
                            <tr>
                                <td class="text-center font-bold text-[#7A6B5E] print:text-[#4b5563] tabular-nums">{{ $index + 1 }}</td>
                                <td class="whitespace-nowrap font-semibold text-[#5C4331] print:text-[#1f2937] tabular-nums">
                                    {{ $bayar->tgl_bayar ? \Carbon\Carbon::parse($bayar->tgl_bayar)->format('d M Y') : '-' }}
                                </td>
                                <td class="font-extrabold text-[#23150B] print:text-[#111827] print:font-normal">{{ $bayar->siswa->nama_lengkap ?? '-' }}</td>
                                <td>
                                    <span class="cb-pill {{ $pillJenis }} text-[10px] print-badge">
                                        {{ $jenisBayar }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap font-semibold text-[#5C4331] print:text-[#1f2937]">{{ $bayar->metode_pembayaran ?? '-' }}</td>
                                <td class="whitespace-nowrap text-right font-extrabold text-[#23150B] print:text-[#111827] tabular-nums">
                                    Rp {{ number_format($bayar->nominal ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap text-center">
                                    <span class="cb-pill {{ $isLunas ? 'cb-pill-green' : 'cb-pill-peach' }} text-[10px] print-badge">
                                        {{ $labelStatus }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center font-bold text-[#5C4331] print:text-[#4b5563]">
                                    Belum ada data transaksi pembayaran yang tercatat pada filter ini.
                                </td>
                            </tr>
                        @endforelse

                        @if($collectionBayar->isNotEmpty())
                            <tr class="total-row">
                                <td colspan="5" class="text-right font-bold uppercase text-[#0f172a]">Total Nominal</td>
                                <td class="text-right font-bold text-[#0f172a] tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($totalSemuaPeriode, 0, ',', '.') }}
                                </td>
                                <td></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

        <!-- TABEL 2: DAFTAR SISWA BELUM LUNAS -->
        <section class="cb-orange-panel rounded-[24px] p-4 sm:p-7 space-y-4 print-clean animate-fade-up">
            <div class="flex items-center justify-between gap-3 border-b border-white/20 print:border-none pb-3 print:pb-0">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wider text-white print:hidden">
                        Daftar Siswa Belum Lunas
                    </h2>
                    <p class="print-section-title hidden print:block">Daftar Siswa Belum Lunas</p>
                    <p class="no-print text-xs text-white/85 font-medium mt-0.5">
                        Siswa yang memiliki kewajiban pembayaran yang belum diselesaikan
                    </p>
                </div>
                <span class="no-print cb-pill cb-pill-lime text-xs tabular-nums">
                    {{ $siswaBelumLunas->count() }} Siswa
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table print-table text-left w-full">
                    <thead>
                        <tr>
                            <th class="w-10 text-center">No</th>
                            <th>Nama Siswa</th>
                            <th>Instrumen</th>
                            <th>Jenis Pembayaran</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswaBelumLunas as $idx => $s)
                            @php
                                $belumList = $s->jenis_belum_lunas ?? [];
                                $teksBelum = !empty($belumList) ? implode(', ', $belumList) : 'Menunggu Verifikasi / Belum Bayar';
                            @endphp
                            <tr>
                                <td class="text-center font-bold text-[#7A6B5E] print:text-[#4b5563] tabular-nums">{{ $idx + 1 }}</td>
                                <td class="font-extrabold text-[#23150B] print:text-[#111827] print:font-normal">{{ $s->nama_lengkap ?? '-' }}</td>
                                <td>
                                    <span class="cb-pill cb-pill-peach text-[10px] print-badge">
                                        {{ $s->nama_instrumen ?? ($s->instrumen->nama_instrumen ?? '-') }}
                                    </span>
                                </td>
                                <td class="font-semibold text-[#5C4331] print:text-[#1f2937]">{{ $teksBelum }}</td>
                                <td class="text-center">
                                    <span class="cb-pill cb-pill-peach text-[10px] print-badge">
                                        Belum Lunas
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center font-bold text-[#5C4331] print:text-[#4b5563]">
                                    Seluruh siswa sudah menyelesaikan semua jenis pembayaran wajib.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- BLOK PENGESAHAN KHUSUS PDF -->
        <div class="hidden print:block">
            @include('owner.ttd_laporan')
        </div>

    </div>
@endsection