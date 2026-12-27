@extends('layouts.app')

@section('title', 'Laporan Project Video')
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
        $collectionProject = $projects ?? collect();
        $dariVal = $dari ?? null;
        $sampaiVal = $sampai ?? null;
        $statusVal = $status ?? 'Semua';

        $tglList = $collectionProject->map(function ($p) {
            return $p->tgl_pengajuan ?? ($p->created_at ? \Carbon\Carbon::parse($p->created_at)->toDateString() : null);
        })->filter();

        $minTgl = $tglList->min();
        $maxTgl = $tglList->max();

        if ($dariVal && $sampaiVal) {
            $labelPeriode = \Carbon\Carbon::parse($dariVal)->format('d M Y') . ' - ' . \Carbon\Carbon::parse($sampaiVal)->format('d M Y');
        } elseif ($dariVal) {
            $labelPeriode = 'Mulai ' . \Carbon\Carbon::parse($dariVal)->format('d M Y');
        } elseif ($sampaiVal) {
            $labelPeriode = 'Sampai ' . \Carbon\Carbon::parse($sampaiVal)->format('d M Y');
        } elseif ($minTgl && $maxTgl) {
            $labelPeriode = 'Semua Periode (' . \Carbon\Carbon::parse($minTgl)->format('d M Y') . ' - ' . \Carbon\Carbon::parse($maxTgl)->format('d M Y') . ')';
        } else {
            $labelPeriode = 'Semua Periode';
        }
    @endphp

    <div class="space-y-5 sm:space-y-6 text-[#23150B] w-full max-w-full overflow-x-clip">

        <!-- HEADER LAYAR (TIDAK TAMPIL DI PDF) -->
        <div class="no-print flex flex-col sm:flex-row sm:items-end justify-between gap-3 animate-fade-up">
            <div class="min-w-0">
                <h1 class="cb-heading text-xl sm:text-3xl font-extrabold leading-tight">
                    Laporan Project Video Siswa
                </h1>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Pemantauan progres produksi video musik siswa dari tahap perencanaan hingga rilis YouTube.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0 relative z-30">
                <a href="{{ route('owner.laporan.project.excel', request()->only(['dari', 'sampai', 'status'])) }}"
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
                <div class="print-doc-title">Laporan Project Video Siswa</div>
                <p class="print-doc-meta">
                    Periode: {{ $labelPeriode }}
                    @if($statusVal !== 'Semua')  |  Status: {{ $statusVal }} @endif
                     |  Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
                </p>
            </div>
        </div>

        <!-- BAR FILTER (AUTO-SUBMIT) -->
        <form method="GET" action="{{ route('owner.laporan.project') }}"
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
                <label class="block text-[10px] font-extrabold uppercase tracking-wider text-[#C7B9AC] mb-1">Status Project</label>
                <select name="status" onchange="this.form.submit()" class="cb-select w-full px-3.5 py-2.5 font-extrabold cursor-pointer bg-[#F9F7F4] text-[#23150B]">
                    @foreach(['Semua', 'Perencanaan', 'Proses Take', 'Editing', 'Diupload', 'Selesai'] as $optStatus)
                        <option value="{{ $optStatus }}" {{ $statusVal === $optStatus ? 'selected' : '' }}>{{ $optStatus }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <!-- RINGKASAN KARTU LAYAR -->
        <div class="no-print grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 animate-fade-up">
            <div class="cb-stat-card cb-card-stone min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-lime">Semua</span>
                </div>
                <div class="mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E] truncate">Total Project</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $collectionProject->count() }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-orange min-w-0">
                <div class="relative z-10 flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-white">Instrumen</span>
                </div>
                <div class="relative z-10 mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-white/85 truncate">Project Drum</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $totalDrum ?? 0 }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-dark min-w-0">
                <div class="relative z-10 flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-peach">Band & Vokal</span>
                </div>
                <div class="relative z-10 mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#C7B9AC] truncate">Project Non-Drum</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $totalNonDrum ?? 0 }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-stone min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="cb-pill cb-pill-green">Tuntas</span>
                </div>
                <div class="mt-3 sm:mt-4">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E] truncate">Selesai</p>
                    <p class="text-lg sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">{{ $ringkasanStatus['Selesai'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- RINGKASAN KHUSUS PDF -->
        <div class="hidden print:block mb-3">
            <p class="print-section-title">Ringkasan Project Video</p>
            <table class="print-table">
                <tbody>
                    <tr>
                        <td style="width: 25%; text-align: center;"><strong>Total Project:</strong> {{ $collectionProject->count() }}</td>
                        <td style="width: 25%; text-align: center;"><strong>Drum:</strong> {{ $totalDrum ?? 0 }}</td>
                        <td style="width: 25%; text-align: center;"><strong>Non-Drum:</strong> {{ $totalNonDrum ?? 0 }}</td>
                        <td style="width: 25%; text-align: center;"><strong>Selesai:</strong> {{ $ringkasanStatus['Selesai'] ?? 0 }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- TABEL DATA PROJECT -->
        <section class="cb-orange-panel p-4 sm:p-7 space-y-4 print-clean animate-fade-up">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/20 print:border-none pb-3 print:pb-0">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wider text-white print:hidden">
                        Rincian Data Project Video
                    </h2>
                    <p class="print-section-title hidden print:block">Rincian Data Project Video</p>
                    <p class="no-print text-xs font-medium text-white/85 mt-0.5">
                        Daftar seluruh pengajuan karya video siswa & tautan publikasi
                    </p>
                </div>
                <span class="no-print cb-pill cb-pill-lime text-xs tabular-nums">
                    {{ $collectionProject->count() }} Project
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table print-table text-left w-full">
                    <thead>
                        <tr>
                            <th class="w-10 text-center">No</th>
                            <th>Tgl Pengajuan</th>
                            <th>Siswa</th>
                            <th>Instrumen</th>
                            <th>Judul Lagu</th>
                            <th>Pembimbing</th>
                            <th class="text-center">Status</th>
                            <th class="no-print text-center">Link Video</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($collectionProject as $index => $project)
                            @php
                                $namaInstrumen = $project->instrumen->nama_instrumen
                                    ?? ($project->siswa->instrumen->nama_instrumen ?? 'Musik');
                                $isDrum = str_contains(strtolower($namaInstrumen), 'drum');
                                $tglRaw = $project->tgl_pengajuan ?? $project->created_at;
                                $stProj = $project->status_project ?? '-';
                                $pillStatus = match($stProj) {
                                    'Perencanaan' => 'cb-pill-peach',
                                    'Proses Take' => 'cb-pill-sky',
                                    'Editing'     => 'cb-pill-purple',
                                    'Diupload'    => 'cb-pill-lime',
                                    'Selesai'     => 'cb-pill-green',
                                    default       => 'cb-pill-white',
                                };
                            @endphp
                            <tr>
                                <td class="text-center font-bold text-[#7A6B5E] print:text-[#4b5563] tabular-nums">{{ $index + 1 }}</td>
                                <td class="whitespace-nowrap font-semibold text-[#5C4331] print:text-[#1f2937] tabular-nums">
                                    {{ $tglRaw ? \Carbon\Carbon::parse($tglRaw)->format('d M Y') : '-' }}
                                </td>
                                <td class="font-extrabold text-[#23150B] print:text-[#111827] print:font-normal">{{ $project->siswa->nama_lengkap ?? '-' }}</td>
                                <td>
                                    <span class="cb-pill {{ $isDrum ? 'cb-pill-peach' : 'cb-pill-sky' }} text-[10px] print-badge">
                                        {{ $namaInstrumen }}
                                    </span>
                                </td>
                                <td class="font-bold text-[#23150B] print:text-[#111827] print:font-normal">{{ $project->judul_lagu ?? '-' }}</td>
                                <td class="font-semibold text-[#5C4331] print:text-[#1f2937]">{{ $project->staf->nama_lengkap ?? '-' }}</td>
                                <td class="whitespace-nowrap text-center">
                                    <span class="cb-pill {{ $pillStatus }} text-[10px] print-badge">
                                        {{ $stProj }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap no-print text-center">
                                    @if(!empty($project->link_video))
                                        <a href="{{ $project->link_video }}" target="_blank" rel="noopener noreferrer"
                                           class="cb-btn-dark px-3 py-1.5 text-[11px] font-extrabold">
                                            Buka Link
                                        </a>
                                    @else
                                        <span class="text-[#7A6B5E] italic">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center font-bold text-[#5C4331] print:text-[#4b5563]">
                                    Tidak ada data project video pada periode atau status yang dipilih.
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