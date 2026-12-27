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
        $collectionStaf = $stafs ?? collect();
        $collectionJadwal = $jadwals ?? collect();
        $rekapJadwal = $jumlahJadwalPerStaf ?? collect();
        $statusVal = $statusFilter ?? 'Semua';
    @endphp

    <table>
        <!-- KOP LAPORAN -->
        <tr>
            <td class="kop-line" style="width: 90px; text-align: left;">
                <img src="{{ asset('images/logo-hitam.png') }}" height="38" alt="Logo Bayde Music Course">
            </td>
            <td colspan="5" class="kop-line">
                <div class="kop-title">BAYDE MUSIC COURSE</div>
                <div class="kop-sub">Jl. DR. Wahidin No. 3, Potrobangsan, Kota Magelang</div>
            </td>
        </tr>

        <!-- JUDUL -->
        <tr><td colspan="6" class="doc-title">LAPORAN SUMBER DAYA MANUSIA (SDM)</td></tr>
        <tr>
            <td colspan="6" class="doc-meta">
                Filter Status: {{ $statusVal }}
                | Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
            </td>
        </tr>

        <!-- RINGKASAN -->
        <tr><td colspan="6" class="section-title">RINGKASAN SDM & JADWAL</td></tr>
        <tr class="tbl">
            <td colspan="2" class="center"><strong>Staf Aktif:</strong> {{ $totalStafAktif ?? 0 }}</td>
            <td class="center"><strong>Staf Nonaktif:</strong> {{ $totalStafNonaktif ?? 0 }}</td>
            <td class="center"><strong>Total Pengajar:</strong> {{ $totalPengajar ?? 0 }}</td>
            <td colspan="2" class="center"><strong>Total Slot Jadwal:</strong> {{ $collectionJadwal->count() }}</td>
        </tr>

        <tr class="spacer"><td colspan="6"></td></tr>

        <!-- DAFTAR STAF & PENGAJAR -->
        <tr><td colspan="6" class="section-title">DAFTAR STAF & PENGAJAR</td></tr>
        <tr class="tbl">
            <th class="center">No</th>
            <th>Nama Lengkap</th>
            <th>Spesialisasi / Role</th>
            <th>No. HP / Email</th>
            <th class="center">Jumlah Jadwal</th>
            <th class="center">Status</th>
        </tr>
        @forelse($collectionStaf as $index => $staf)
            @php
                $roleText = ($staf->roles && $staf->roles->isNotEmpty())
                    ? $staf->roles->pluck('nama_role')->implode(', ')
                    : ($staf->spesialisasi ?? '-');
                $jmlJadwal = $rekapJadwal->get($staf->id_staf, 0);
                $kontak = trim(($staf->no_hp_staf ?? '-') . (!empty($staf->email) ? ' / ' . $staf->email : ''));
            @endphp
            <tr class="tbl">
                <td class="center">{{ $index + 1 }}</td>
                <td>{{ $staf->nama_lengkap ?? '-' }}</td>
                <td>{{ $roleText }}</td>
                <td>{{ $kontak }}</td>
                <td class="center">{{ $jmlJadwal }}</td>
                <td class="center">{{ $staf->status ?? '-' }}</td>
            </tr>
        @empty
            <tr class="tbl">
                <td colspan="6" class="center">Belum ada data staf yang tercatat.</td>
            </tr>
        @endforelse


        <!-- BLOK PENGESAHAN -->
        <tr>
            <td colspan="3" class="ttd-left">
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