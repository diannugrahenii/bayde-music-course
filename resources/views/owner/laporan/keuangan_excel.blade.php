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
        .total-row td {
            background: #f1f5f9 !important;
            font-weight: bold;
            color: #0f172a;
            border-top: 1.5px solid #64748b;
        }
        .center { text-align: center !important; }
        .right { text-align: right !important; }
        .bold { font-weight: bold; }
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
        $collectionBayar = $pembayarans ?? collect();
        $belumLunasList = $siswaBelumLunas ?? collect();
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

        $lunasVal = isset($totalLunas)
            ? $totalLunas
            : $collectionBayar->filter(fn($item) => strtolower(trim($item->status_verifikasi ?? '')) === 'lunas')->sum('nominal');
        $totalSemuaVal = isset($totalSemua) ? $totalSemua : $collectionBayar->sum('nominal');
        $rekapMetodeVal = isset($rekapMetode)
            ? $rekapMetode
            : $collectionBayar->groupBy(fn($item) => $item->metode_pembayaran ?: 'Lainnya')
                ->map(fn($group) => ['jumlah' => $group->count(), 'nominal' => $group->sum('nominal')]);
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
        <tr><td colspan="7" class="doc-title">LAPORAN KEUANGAN & PEMBAYARAN</td></tr>
        <tr>
            <td colspan="7" class="doc-meta">
                Periode: {{ $labelPeriode }}
                @if($jenisVal !== 'Semua') | Jenis: {{ $jenisVal }} @endif
                | Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
            </td>
        </tr>

        <!-- RINGKASAN KEUANGAN -->
        <tr><td colspan="7" class="section-title">RINGKASAN KEUANGAN</td></tr>
        <tr class="tbl">
            <td colspan="3"><strong>Pendapatan Lunas:</strong> Rp {{ number_format($lunasVal, 0, ',', '.') }}</td>
            <td colspan="2" class="center"><strong>Total Transaksi:</strong> {{ $collectionBayar->count() }}</td>
            <td colspan="2" class="center"><strong>Siswa Belum Lunas:</strong> {{ $belumLunasList->count() }}</td>
        </tr>

        <tr class="spacer"><td colspan="7"></td></tr>

        <!-- NOMINAL PER METODE PEMBAYARAN -->
        <tr><td colspan="7" class="section-title">NOMINAL PER METODE PEMBAYARAN</td></tr>
        <tr class="tbl">
            <th colspan="3">Metode Pembayaran</th>
            <th colspan="2" class="center">Jumlah Transaksi</th>
            <th colspan="2" class="right">Total Nominal</th>
        </tr>
        @foreach(['Cash', 'QRIS', 'Transfer'] as $metode)
            @php $infoMetode = $rekapMetodeVal->get($metode, ['jumlah' => 0, 'nominal' => 0]); @endphp
            <tr class="tbl">
                <td colspan="3">{{ $metode }}</td>
                <td colspan="2" class="center">{{ $infoMetode['jumlah'] }}</td>
                <td colspan="2" class="right">Rp {{ number_format($infoMetode['nominal'], 0, ',', '.') }}</td>
            </tr>
        @endforeach

        <tr class="spacer"><td colspan="7"></td></tr>

        <!-- RINCIAN TRANSAKSI PEMBAYARAN -->
        <tr><td colspan="7" class="section-title">RINCIAN TRANSAKSI PEMBAYARAN</td></tr>
        <tr class="tbl">
            <th class="center">No</th>
            <th>Tanggal</th>
            <th>Siswa</th>
            <th>Jenis Pembayaran</th>
            <th>Metode</th>
            <th class="right">Nominal</th>
            <th class="center">Status</th>
        </tr>
        @forelse($collectionBayar as $i => $b)
            <tr class="tbl">
                <td class="center">{{ $i + 1 }}</td>
                <td>{{ $b->tgl_bayar ? \Carbon\Carbon::parse($b->tgl_bayar)->format('d M Y') : '-' }}</td>
                <td>{{ $b->siswa->nama_lengkap ?? '-' }}</td>
                <td>{{ $b->jenis_pembayaran ?? 'Pembayaran' }}</td>
                <td>{{ $b->metode_pembayaran ?? '-' }}</td>
                <td class="right">Rp {{ number_format($b->nominal ?? 0, 0, ',', '.') }}</td>
                <td class="center">{{ $b->status_verifikasi ?: 'Lunas' }}</td>
            </tr>
        @empty
            <tr class="tbl">
                <td colspan="7" class="center">Belum ada data transaksi pembayaran yang tercatat pada filter ini.</td>
            </tr>
        @endforelse
        @if($collectionBayar->isNotEmpty())
            <tr class="tbl total-row">
                <td colspan="5" class="right bold">TOTAL NOMINAL</td>
                <td class="right bold">Rp {{ number_format($totalSemuaVal, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        @endif

        <tr class="spacer"><td colspan="7"></td></tr>

        <!-- DAFTAR SISWA BELUM LUNAS -->
        <tr><td colspan="7" class="section-title">DAFTAR SISWA BELUM LUNAS</td></tr>
        <tr class="tbl">
            <th class="center">No</th>
            <th colspan="2">Nama Siswa</th>
            <th>Instrumen</th>
            <th colspan="2">Jenis Pembayaran</th>
            <th class="center">Status</th>
        </tr>
        @forelse($belumLunasList as $idx => $s)
            @php
                $belumList = $s->jenis_belum_lunas ?? [];
                $teksBelum = !empty($belumList) ? implode(', ', $belumList) : 'Menunggu Verifikasi / Belum Bayar';
            @endphp
            <tr class="tbl">
                <td class="center">{{ $idx + 1 }}</td>
                <td colspan="2">{{ $s->nama_lengkap ?? '-' }}</td>
                <td>{{ $s->nama_instrumen ?? ($s->instrumen->nama_instrumen ?? '-') }}</td>
                <td colspan="2">{{ $teksBelum }}</td>
                <td class="center">Belum Lunas</td>
            </tr>
        @empty
            <tr class="tbl">
                <td colspan="7" class="center">Seluruh siswa sudah menyelesaikan semua jenis pembayaran wajib.</td>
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