<?php

namespace App\Services;

use App\Models\Instrumen;
use App\Models\Jadwal;
use App\Models\Pembayaran;
use App\Models\PendaftaranCourseBaru;
use App\Models\ProjectVideo;
use App\Models\Siswa;
use App\Models\Staf;
use Carbon\Carbon;

class LaporanOwnerService
{
    private const OPSI_JENIS_PEMBAYARAN = ['Pendaftaran', 'SPP Bulanan', 'Project Video', 'Konser'];

    private function getInstrumenAktifPerSiswa($siswas): array
    {
        $siswaIds = collect($siswas)->pluck('id_siswa')->filter()->unique()->values();
        if ($siswaIds->isEmpty()) {
            return [];
        }

        $masterInstrumen = Instrumen::pluck('nama_instrumen', 'id_instrumen');

        $tambahanDisetujui = PendaftaranCourseBaru::whereIn('id_siswa', $siswaIds)
            ->where('status_cso', 'Disetujui')
            ->get()
            ->groupBy('id_siswa');

        $jadwalInstrumen = Jadwal::whereIn('id_siswa', $siswaIds)
            ->whereNotNull('id_instrumen')
            ->get()
            ->groupBy('id_siswa');

        $result = [];
        foreach ($siswas as $siswa) {
            $ids = collect([$siswa->id_instrumen]);

            foreach ($tambahanDisetujui->get($siswa->id_siswa, collect()) as $pg) {
                $ids->push($pg->id_instrumen_baru);
            }

            foreach ($jadwalInstrumen->get($siswa->id_siswa, collect()) as $jdw) {
                $ids->push($jdw->id_instrumen);
            }

            $names = $ids->filter()
                ->unique()
                ->map(fn ($id) => $masterInstrumen->get($id))
                ->filter()
                ->values();

            if ($names->isEmpty() && $siswa->instrumen?->nama_instrumen) {
                $names = collect([$siswa->instrumen->nama_instrumen]);
            }

            $result[$siswa->id_siswa] = $names;
        }

        return $result;
    }

    public function ambilLaporanKeuangan(?string $dari, ?string $sampai, ?string $jenis = 'Semua'): array
    {
        $jenis = (!empty($jenis) && in_array($jenis, self::OPSI_JENIS_PEMBAYARAN, true))
            ? $jenis
            : 'Semua';

        $query = Pembayaran::with(['siswa.instrumen'])
            ->orderByDesc('tgl_bayar')
            ->orderByDesc('id_pembayaran');

        if ($dari && $sampai) {
            $query->whereDate('tgl_bayar', '>=', $dari)
                ->whereDate('tgl_bayar', '<=', $sampai);
        } elseif ($dari) {
            $query->whereDate('tgl_bayar', '>=', $dari);
        } elseif ($sampai) {
            $query->whereDate('tgl_bayar', '<=', $sampai);
        }

        if ($jenis === 'Pendaftaran') {
            $query->whereRaw("LOWER(TRIM(jenis_pembayaran)) IN ('pendaftaran', 'registrasi')");
        } elseif ($jenis !== 'Semua') {
            $query->where('jenis_pembayaran', $jenis);
        }

        $pembayarans = $query->get();

        $lunasCollection = $pembayarans->filter(
            fn ($item) => strtolower(trim((string) ($item->status_verifikasi ?? ''))) === 'lunas'
        );

        $totalLunas           = (float) $lunasCollection->sum('nominal');
        $totalSemua           = (float) $pembayarans->sum('nominal');
        $jumlahTransaksiLunas = $lunasCollection->count();

        $rekapMetode = $pembayarans
            ->groupBy(fn ($item) => trim((string) ($item->metode_pembayaran ?? '')) ?: 'Lainnya')
            ->map(fn ($group) => [
                'jumlah'  => $group->count(),
                'nominal' => (float) $group->sum('nominal'),
            ]);

        $siswaAktif = Siswa::with('instrumen')
            ->whereRaw('LOWER(TRIM(status_keaktifan)) = ?', ['aktif'])
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $siswaIds = $siswaAktif->pluck('id_siswa')->filter()->unique()->values()->all();
        $lookupIds = $siswaAktif->flatMap(fn ($s) => array_filter([
            (string) $s->id_siswa,
            !empty($s->id_pendaftaran) ? (string) $s->id_pendaftaran : null,
        ]))->unique()->values()->all();

        $pembayaranByTarget = empty($lookupIds)
            ? collect()
            : Pembayaran::whereIn('id_siswa', $lookupIds)
                ->get()
                ->groupBy(fn ($p) => (string) $p->id_siswa);

        $projectsDiupload = empty($siswaIds)
            ? collect()
            : ProjectVideo::whereIn('id_siswa', $siswaIds)
                ->whereRaw('LOWER(TRIM(status_project)) = ?', ['diupload'])
                ->get()
                ->groupBy('id_siswa');

        $instrumenAktifMap = $this->getInstrumenAktifPerSiswa($siswaAktif);

        $rekapSiswaPembayaran = $siswaAktif->map(function ($siswa) use ($pembayaranByTarget, $projectsDiupload, $instrumenAktifMap) {
            $bayarSiswa = collect($pembayaranByTarget->get((string) $siswa->id_siswa, collect()));
            if (!empty($siswa->id_pendaftaran)) {
                $bayarSiswa = $bayarSiswa->concat($pembayaranByTarget->get((string) $siswa->id_pendaftaran, collect()));
            }
            $bayarSiswa = $bayarSiswa->unique('id_pembayaran')->values();

            $eval = Pembayaran::evaluasiSiswa($siswa, $bayarSiswa) ?? [];
            $jenisBelum = collect($eval['jenis_belum_lunas'] ?? [])
                ->map(fn ($j) => trim((string) $j))
                ->filter()
                ->values();

            $pvSiswa = $projectsDiupload->get($siswa->id_siswa, collect());
            $adaProjectBelumLunas = $pvSiswa->contains(function ($pv) use ($bayarSiswa) {
                $idProject = $pv->id_project ?? $pv->id ?? null;
                $tglAcuan  = $pv->updated_at ?? $pv->tgl_pengajuan ?? $pv->created_at ?? null;

                $sudahLunas = $bayarSiswa->contains(function ($p) use ($idProject, $tglAcuan) {
                    $isProject = str_contains(strtolower((string) ($p->jenis_pembayaran ?? '')), 'project');
                    $isLunas   = strtolower(trim((string) ($p->status_verifikasi ?? ''))) === 'lunas';
                    if (!($isProject && $isLunas)) {
                        return false;
                    }

                    if ($idProject && !empty($p->id_project)) {
                        return (string) $p->id_project === (string) $idProject;
                    }

                    if ($tglAcuan && !empty($p->tgl_bayar)) {
                        return Carbon::parse($p->tgl_bayar)
                            ->gte(Carbon::parse($tglAcuan)->startOfDay());
                    }

                    return true;
                });

                return !$sudahLunas;
            });

            if ($adaProjectBelumLunas && !$jenisBelum->contains('Project Video')) {
                $jenisBelum->push('Project Video');
            }

            $isLunas = $jenisBelum->isEmpty();
            $daftarInstrumen = $instrumenAktifMap[$siswa->id_siswa] ?? collect();
            $labelInstrumen = $daftarInstrumen->isNotEmpty()
                ? $daftarInstrumen->implode(', ')
                : ($siswa->instrumen->nama_instrumen ?? '-');

            return (object) [
                'id_siswa'          => $siswa->id_siswa,
                'nama_lengkap'      => $siswa->nama_lengkap ?? '-',
                'nama_instrumen'    => $labelInstrumen,
                'instrumen_aktif'   => $daftarInstrumen->all(),
                'is_lunas'          => $isLunas,
                'status_label'      => $isLunas ? 'Lunas' : 'Belum Lunas',
                'spp_belum_lunas'   => $jenisBelum->contains('SPP Bulanan'),
                'jenis_belum_lunas' => $jenisBelum->all(),
                'total_sudah_bayar' => $eval['total_sudah_bayar'] ?? $bayarSiswa
                    ->filter(fn ($p) => strtolower(trim((string) ($p->status_verifikasi ?? ''))) === 'lunas')
                    ->sum('nominal'),
            ];
        });

        $siswaBelumLunas = $rekapSiswaPembayaran
            ->where('is_lunas', false)
            ->when($jenis !== 'Semua', fn ($col) => $col->filter(
                fn ($s) => in_array($jenis, $s->jenis_belum_lunas ?? [], true)
                    || ($jenis === 'Pendaftaran' && in_array('Registrasi', $s->jenis_belum_lunas ?? [], true))
            ))
            ->values();

        return compact(
            'dari',
            'sampai',
            'jenis',
            'pembayarans',
            'totalLunas',
            'totalSemua',
            'jumlahTransaksiLunas',
            'rekapMetode',
            'siswaAktif',
            'siswaBelumLunas',
            'rekapSiswaPembayaran'
        );
    }

    public function ambilLaporanAkademik(?string $statusFilter = 'Semua'): array
    {
        $statusFilter = $statusFilter ?: 'Semua';

        $querySiswa = Siswa::with('instrumen')
            ->orderBy('nama_lengkap', 'asc');

        if (strtolower(trim($statusFilter)) !== 'semua') {
            $norm = str_replace(' ', '', strtolower(trim($statusFilter)));
            $querySiswa->whereRaw("REPLACE(LOWER(TRIM(status_keaktifan)), ' ', '') = ?", [$norm]);
        }

        $siswas = $querySiswa->get();
        $instrumenAktifPerSiswa = $this->getInstrumenAktifPerSiswa($siswas);

        $jumlahProjectPerSiswa = ProjectVideo::selectRaw('id_siswa, COUNT(*) as total')
            ->groupBy('id_siswa')
            ->pluck('total', 'id_siswa');

        $statusCounts = Siswa::selectRaw("REPLACE(LOWER(TRIM(status_keaktifan)), ' ', '') as status_norm, COUNT(*) as total")
            ->groupByRaw("REPLACE(LOWER(TRIM(status_keaktifan)), ' ', '')")
            ->pluck('total', 'status_norm');

        $totalSiswaAktif    = (int) ($statusCounts->get('aktif', 0));
        $totalSiswaCuti     = (int) ($statusCounts->get('cuti', 0));
        $totalSiswaNonaktif = (int) ($statusCounts->get('nonaktif', 0));

        $rekapInstrumen = Jadwal::with('instrumen')
            ->whereNotNull('id_instrumen')
            ->where(function ($q) {
                $q->where('jenis_kelas', 'Reguler')
                    ->orWhereNull('jenis_kelas');
            })
            ->get()
            ->groupBy('id_instrumen')
            ->map(function ($rows) {
                return (object) [
                    'nama_instrumen' => $rows->first()->instrumen?->nama_instrumen ?? '-',
                    'jumlah_jadwal'  => $rows->count(),
                    'jumlah_siswa'   => $rows->pluck('id_siswa')->filter()->unique()->count(),
                ];
            })
            ->values();

        return compact(
            'statusFilter',
            'siswas',
            'instrumenAktifPerSiswa',
            'jumlahProjectPerSiswa',
            'totalSiswaAktif',
            'totalSiswaCuti',
            'totalSiswaNonaktif',
            'rekapInstrumen'
        );
    }

    public function ambilLaporanSdm(?string $statusFilter = 'Semua'): array
    {
        $statusFilter = $statusFilter ?: 'Semua';
        $isSemua = strtolower(trim($statusFilter)) === 'semua';

        $queryStaf = Staf::with('roles')
            ->orderBy('nama_lengkap', 'asc');

        if (!$isSemua) {
            $queryStaf->whereRaw('LOWER(TRIM(status)) = ?', [strtolower(trim($statusFilter))]);
        }

        $stafs = $queryStaf->get();

        $jadwals = Jadwal::with(['staf', 'siswa', 'pendaftaran', 'kelas', 'instrumen'])
            ->orderBy('hari', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $jumlahJadwalPerStaf = $jadwals->groupBy('id_staf')->map->count();

        $semuaStaf = $isSemua ? $stafs : Staf::with('roles')->get();
        $totalStafAktif = $semuaStaf->filter(fn ($s) => strtolower(trim((string) ($s->status ?? ''))) === 'aktif')->count();
        $totalStafNonaktif = $semuaStaf->filter(fn ($s) => strtolower(trim((string) ($s->status ?? ''))) === 'nonaktif')->count();
        $totalPengajar = $semuaStaf->filter(function ($s) {
            $spes = strtolower((string) ($s->spesialisasi ?? ''));
            $roleNames = $s->roles ? $s->roles->pluck('nama_role')->implode(' ') : '';
            $gabung = $spes . ' ' . strtolower($roleNames);

            return str_contains($gabung, 'pengajar')
                || str_contains($gabung, 'guru')
                || str_contains($gabung, 'tentor');
        })->count();

        return compact(
            'statusFilter',
            'stafs',
            'jadwals',
            'jumlahJadwalPerStaf',
            'totalStafAktif',
            'totalStafNonaktif',
            'totalPengajar'
        );
    }

    public function ambilLaporanProject(?string $dari, ?string $sampai, ?string $status = 'Semua'): array
    {
        $status = $status ?: 'Semua';

        $query = ProjectVideo::with(['siswa.instrumen', 'staf', 'instrumen']);

        if ($dari && $sampai) {
            $query->whereRaw('COALESCE(tgl_pengajuan, DATE(created_at)) BETWEEN ? AND ?', [$dari, $sampai]);
        } elseif ($dari) {
            $query->whereRaw('COALESCE(tgl_pengajuan, DATE(created_at)) >= ?', [$dari]);
        } elseif ($sampai) {
            $query->whereRaw('COALESCE(tgl_pengajuan, DATE(created_at)) <= ?', [$sampai]);
        }

        if ($status !== 'Semua') {
            $query->where('status_project', $status);
        }

        $projects = $query
            ->orderByRaw('COALESCE(tgl_pengajuan, DATE(created_at)) DESC')
            ->orderByDesc('id_project')
            ->get();

        $ringkasanStatus = [
            'Perencanaan' => $projects->where('status_project', 'Perencanaan')->count(),
            'Proses Take' => $projects->where('status_project', 'Proses Take')->count(),
            'Editing'     => $projects->where('status_project', 'Editing')->count(),
            'Diupload'    => $projects->where('status_project', 'Diupload')->count(),
            'Selesai'     => $projects->where('status_project', 'Selesai')->count(),
        ];

        $instrumenAktifMap = $this->getInstrumenAktifPerSiswa(
            $projects->pluck('siswa')->filter()->unique('id_siswa')
        );

        $totalDrum = $projects->filter(function ($p) use ($instrumenAktifMap) {
            $namaProject = strtolower((string) ($p->instrumen->nama_instrumen ?? ''));
            if ($namaProject !== '') {
                return str_contains($namaProject, 'drum');
            }

            $daftar = collect($instrumenAktifMap[$p->id_siswa] ?? []);
            if ($daftar->isNotEmpty()) {
                return $daftar->contains(fn ($n) => str_contains(strtolower((string) $n), 'drum'));
            }

            return str_contains(strtolower((string) ($p->siswa->instrumen->nama_instrumen ?? '')), 'drum');
        })->count();

        $totalNonDrum = $projects->count() - $totalDrum;

        return compact(
            'dari',
            'sampai',
            'status',
            'projects',
            'ringkasanStatus',
            'totalDrum',
            'totalNonDrum'
        );
    }
}