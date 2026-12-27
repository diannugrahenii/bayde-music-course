<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: "Times New Roman", Times, Georgia, serif;
            color: #1f2937;
            font-size: 10pt;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 9.5pt;
            color: #1f2937;
        }
        .kop-line {
            border-bottom: 3px double #0f172a;
            padding: 6px 6px;
            vertical-align: middle;
        }
        .kop-title {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            color: #0f172a;
        }
        .kop-sub {
            font-size: 9.5pt;
            font-weight: bold;
            text-align: center;
            color: #475569;
        }
        .doc-title {
            font-size: 11.5pt;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            color: #111827;
            border: none;
            border-bottom: 1.5px solid #334155;
            padding: 10px 4px 3px 4px;
        }
        .doc-meta {
            font-size: 9pt;
            text-align: center;
            color: #4b5563;
            border: none;
            padding: 5px 4px 10px 4px;
        }
        .section-title {
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #334155;
            border: none;
            padding: 10px 0 5px 0;
            text-align: left;
        }
        .tbl th,
        .tbl td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: middle;
            background: #ffffff;
        }
        .tbl th {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8.5pt;
            background: #f8fafc;
            color: #0f172a;
            text-align: left;
        }
        .center { text-align: center !important; }
        .spacer td { border: none; height: 10px; }
        .ttd-left {
            border: none;
            font-size: 8.5pt;
            color: #64748b;
            vertical-align: bottom;
            padding: 6px 4px;
        }
        .ttd-right {
            border: none;
            text-align: center;
            font-size: 10pt;
            color: #1f2937;
            padding: 6px 4px;
        }
    </style>
</head>
<body>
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

    <table>
        <!-- KOP LAPORAN -->
        <tr>
            <td class="kop-line" style="width: 90px; text-align: left;">
                <img src="{{ asset('images/logo-hitam.png') }}" height="38" alt="Logo Bayde Music Course">
            </td>
            <td colspan="6" class="kop-line">
                <div class="kop-title">BAYDE MUSIC COURSE</div>
                <div class="kop-sub">Jl. DR. Wahidin No. 3, Potrobangsan, Kota Magelang</div>
            </td>
        </tr>

        <!-- JUDUL & PERIODE -->
        <tr><td colspan="7" class="doc-title">LAPORAN PROJECT VIDEO SISWA</td></tr>
        <tr>
            <td colspan="7" class="doc-meta">
                Periode: {{ $labelPeriode }}
                @if($statusVal !== 'Semua') | Status: {{ $statusVal }} @endif
                | Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
            </td>
        </tr>

        <!-- RINGKASAN -->
        <tr><td colspan="7" class="section-title">RINGKASAN PROJECT VIDEO</td></tr>
        <tr class="tbl">
            <td colspan="2" class="center"><strong>Total Project:</strong> {{ $collectionProject->count() }}</td>
            <td colspan="2" class="center"><strong>Drum:</strong> {{ $totalDrum ?? 0 }}</td>
            <td colspan="2" class="center"><strong>Non-Drum:</strong> {{ $totalNonDrum ?? 0 }}</td>
            <td class="center"><strong>Selesai:</strong> {{ $ringkasanStatus['Selesai'] ?? 0 }}</td>
        </tr>

        <tr class="spacer"><td colspan="7"></td></tr>

        <!-- RINCIAN DATA PROJECT -->
        <tr><td colspan="7" class="section-title">RINCIAN DATA PROJECT VIDEO</td></tr>
        <tr class="tbl">
            <th class="center">No</th>
            <th>Tgl Pengajuan</th>
            <th>Siswa</th>
            <th>Instrumen</th>
            <th>Judul Lagu</th>
            <th>Pembimbing</th>
            <th class="center">Status</th>
        </tr>
        @forelse($collectionProject as $index => $project)
            @php
                $namaInstrumen = $project->instrumen->nama_instrumen
                    ?? ($project->siswa->instrumen->nama_instrumen ?? 'Musik');
                $tglRaw = $project->tgl_pengajuan ?? $project->created_at;
            @endphp
            <tr class="tbl">
                <td class="center">{{ $index + 1 }}</td>
                <td>{{ $tglRaw ? \Carbon\Carbon::parse($tglRaw)->format('d M Y') : '-' }}</td>
                <td>{{ $project->siswa->nama_lengkap ?? '-' }}</td>
                <td>{{ $namaInstrumen }}</td>
                <td>{{ $project->judul_lagu ?? '-' }}</td>
                <td>{{ $project->staf->nama_lengkap ?? '-' }}</td>
                <td class="center">{{ $project->status_project ?? '-' }}</td>
            </tr>
        @empty
            <tr class="tbl">
                <td colspan="7" class="center">Tidak ada data project video pada periode atau status yang dipilih.</td>
            </tr>
        @endforelse

        <tr class="spacer"><td colspan="7"></td></tr>
        <tr class="spacer"><td colspan="7"></td></tr>

        <!-- BLOK PENGESAHAN -->
        <tr>
            <td colspan="4" class="ttd-left">
                Dokumen ini dihasilkan secara otomatis oleh Sistem Informasi Manajemen<br>
                <strong style="color: #334155;">Bayde Music Course Magelang</strong>
            </td>
            <td colspan="3" class="ttd-right">
                Magelang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                <strong>Owner Bayde Music Course,</strong><br><br><br><br>
                <strong style="text-decoration: underline;">{{ Auth::user()->nama_lengkap ?? 'Dean Eka Kurnia Sari' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>