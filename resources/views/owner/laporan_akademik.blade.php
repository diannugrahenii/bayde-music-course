@extends('layouts.app')

@section('title', 'Laporan Akademik')
@section('body_class', 'bg-[#F9F7F4] text-[#23150B] flex flex-col lg:flex-row')

@push('styles')
<style>
    @media print {
        @page { size: A4 portrait; margin: 14mm 14mm 16mm 14mm; }
        .no-print { display: none !important; }
        body {
            background: #ffffff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .print-clean {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            background: #ffffff !important;
            border-radius: 0 !important;
        }
        .cb-task-table { min-width: 0 !important; border-collapse: collapse !important; width: 100% !important; }
        .cb-task-table th, .cb-task-table td {
            border: 1px solid #cbd5e1 !important;
            background: #ffffff !important;
            color: #0f172a !important;
            border-radius: 0 !important;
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
        $collectionSiswa = $siswas ?? collect();
        $rekapProject = $jumlahProjectPerSiswa ?? collect();
        $statusVal = $statusFilter ?? 'Semua';
    @endphp

    @include('owner.kop_laporan', [
        'judulLaporan' => 'LAPORAN AKADEMIK SISWA',
        'dari' => now()->toDateString(),
        'sampai' => now()->toDateString(),
    ])

    <div class="space-y-6 text-[#23150B]">

        <!-- HEADER & FILTER -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 print-clean animate-fade-up">
            <div>
                <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight print:text-xl print:text-slate-900">
                    Laporan Akademik Siswa
                </h1>
                <p class="no-print text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Rekapitulasi keaktifan peserta didik, instrumen yang dipelajari, dan capaian project video.
                </p>
                <div class="hidden print:flex items-center justify-between gap-4 mt-1">
                    <p class="text-xs text-slate-800 font-semibold">Filter Status: {{ $statusVal }}</p>
                    <p class="text-xs text-slate-800 font-semibold">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</p>
                </div>
            </div>

            <div class="no-print flex flex-wrap items-end gap-2.5">
                <form method="GET" action="{{ route('owner.laporan.akademik') }}" class="flex items-end gap-2">
                    <div>
                        <label class="block text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E] mb-1">Filter Status</label>
                        <select name="status" onchange="this.form.submit()" class="cb-select px-3.5 py-2.5 text-xs font-extrabold cursor-pointer">
                            @foreach(['Semua', 'Aktif', 'Cuti', 'Non Aktif'] as $optStatus)
                                <option value="{{ $optStatus }}" {{ str_replace(' ', '', strtolower($statusVal)) === str_replace(' ', '', strtolower($optStatus)) ? 'selected' : '' }}>
                                    {{ $optStatus }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <button type="button" onclick="window.print()" class="cb-btn-dark px-5 py-2.5 text-xs font-extrabold cursor-pointer">
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>

        <!-- RINGKASAN KARTU (COLOR-BLOCK GRID) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 print:grid-cols-3 gap-4 print:gap-0 print:border print:border-slate-300 print:divide-x print:divide-slate-300 animate-fade-up">
            <div class="cb-stat-card cb-card-stone print:rounded-none print:bg-white print:border-0 print:p-3">
                <div class="no-print flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-green">Aktif</span>
                </div>
                <div class="mt-4 print:mt-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E] print:text-slate-700">Siswa Aktif</p>
                    <p class="text-3xl print:text-base font-extrabold mt-1 tabular-nums leading-none">{{ $totalSiswaAktif ?? 0 }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-dark print:rounded-none print:bg-white print:border-0 print:p-3">
                <div class="no-print relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-peach">Sementara</span>
                </div>
                <div class="relative z-10 mt-4 print:mt-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#C7B9AC] print:text-slate-700">Cuti</p>
                    <p class="text-3xl print:text-base font-extrabold mt-1 tabular-nums leading-none">{{ $totalSiswaCuti ?? 0 }}</p>
                </div>
            </div>

            <div class="cb-stat-card cb-card-orange print:rounded-none print:bg-white print:border-0 print:p-3">
                <div class="no-print relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-white">Alumni / Berhenti</span>
                </div>
                <div class="relative z-10 mt-4 print:mt-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-white/85 print:text-slate-700">Non Aktif</p>
                    <p class="text-3xl print:text-base font-extrabold mt-1 tabular-nums leading-none">{{ $totalSiswaNonaktif ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- TABEL DAFTAR SISWA -->
        <section class="cb-orange-panel p-5 sm:p-7 space-y-4 print-clean animate-fade-up">
            <div class="flex items-center justify-between gap-3 border-b border-white/20 print:border-slate-300 pb-4">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wider text-white print:text-slate-900">
                        Daftar Siswa Bayde Music Course
                    </h2>
                    <p class="no-print text-xs font-medium text-white/85 mt-0.5">
                        Data siswa berdasarkan instrumen, jumlah project video, dan status
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs tabular-nums print:bg-transparent print:text-slate-900 print:p-0">
                    {{ $collectionSiswa->count() }} Siswa
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table text-left">
                    <thead>
                        <tr>
                            <th class="w-12 text-center">No</th>
                            <th>Nama Siswa</th>
                            <th>Instrumen</th>
                            <th class="text-center">Jumlah Project</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($collectionSiswa as $index => $siswa)
                            @php
                                $jmlProject = (int) $rekapProject->get($siswa->id_siswa, 0);
                                $namaSiswaItem = $siswa->nama_lengkap ?? '-';
                                $inisialSiswa = strtoupper(mb_substr(trim($namaSiswaItem), 0, 1));
                                $stSiswa = $siswa->status_keaktifan ?? '-';
                                $stLower = strtolower($stSiswa);
                                $pillClass = match(true) {
                                    $stLower === 'aktif' => 'cb-pill-green',
                                    $stLower === 'cuti'  => 'cb-pill-peach',
                                    default              => 'cb-pill-white',
                                };
                            @endphp
                            <tr>
                                <td class="text-center font-bold text-[#7A6B5E] tabular-nums">{{ $index + 1 }}</td>
                                <td class="font-extrabold text-[#23150B]">
                                    <div class="flex items-center gap-2.5">
                                        <span class="no-print w-8 h-8 rounded-full bg-[#23150B] text-[#EDF277] font-extrabold text-xs flex items-center justify-center shrink-0">
                                            {{ $inisialSiswa }}
                                        </span>
                                        <span>{{ $namaSiswaItem }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="cb-pill cb-pill-peach text-[11px] print:p-0 print:bg-transparent print:text-slate-900">
                                        {{ $siswa->instrumen->nama_instrumen ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-center font-extrabold tabular-nums">{{ $jmlProject }}</td>
                                <td class="text-center">
                                    <span class="cb-pill {{ $pillClass }} text-[10px] print:p-0 print:bg-transparent print:text-slate-900">
                                        {{ $stSiswa }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center font-bold text-[#5C4331]">
                                    Belum ada data siswa yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- BLOK PENGESAHAN KHUSUS MODE CETAK / PDF -->
        <div class="hidden print:flex justify-end mt-10 pt-4">
            <div class="text-center text-xs text-slate-800 w-56">
                <p>Magelang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p class="font-bold mt-0.5">Owner Bayde Music Course,</p>
                <div class="h-16"></div>
                <p class="font-extrabold underline">{{ Auth::user()->nama_lengkap ?? 'Dean Eka Kurnia Sari' }}</p>
            </div>
        </div>

    </div>
@endsection