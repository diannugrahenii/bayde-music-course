<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\PendaftaranCourseBaru;
use App\Models\PresensiSiswaJurnal;
use App\Models\ProjectVideo;
use App\Models\Siswa;
use App\Models\Staf;
use Illuminate\Database\Eloquent\Collection;

class StafDashboardService
{
    private const MAPPING_HARI = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    public function ambilDataCsoDashboard(): array
    {
        $sekarang = now();
        $tahunIni = $sekarang->year;

        $totalSiswaAktif = Siswa::aktif()->count();
        $totalGuru = Staf::pengajar()->count();
        $totalPendaftaranBaru = Pendaftaran::pending()->count();

        $projectDiupload = ProjectVideo::with(['siswa.pendaftaran', 'instrumen'])
            ->diupload()
            ->orderByDesc('updated_at')
            ->get();

        $tagihanProject = $this->filterTagihanProjectBelumLunas(
            $projectDiupload,
            $this->ambilSiswaLunasProject()
        );

        $daftarIzinCso = PresensiSiswaJurnal::with(['siswa.instrumen', 'staf', 'jadwal', 'instrumen'])
            ->izin()
            ->orderByDesc('tgl_pertemuan')
            ->orderByDesc('waktu_input')
            ->limit(20)
            ->get();

        $jumlahIzinBulanIni = PresensiSiswaJurnal::izin()
            ->bulanTahun($sekarang->month, $tahunIni)
            ->count();

        $notifPendaftaranCourseBaru = PendaftaranCourseBaru::with(['siswa', 'instrumenLama', 'instrumenBaru'])
            ->menungguCso()
            ->orderByDesc('tanggal_daftar')
            ->orderByDesc('id_pendaftaran_course')
            ->get();

        // 1 query GROUP BY (syntax MySQL/MariaDB) menggantikan 12 query dalam loop
        $rekapBulanan = Pembayaran::selectRaw('MONTH(tgl_bayar) as bulan, SUM(nominal) as total')
            ->periode($tahunIni)
            ->lunas()
            ->groupByRaw('MONTH(tgl_bayar)')
            ->pluck('total', 'bulan');

        $pendapatanBulanan = [];
        for ($m = 1; $m <= 12; $m++) {
            $pendapatanBulanan[] = (float) $rekapBulanan->get($m, 0);
        }

        return compact(
            'totalSiswaAktif',
            'totalGuru',
            'totalPendaftaranBaru',
            'pendapatanBulanan',
            'tagihanProject',
            'daftarIzinCso',
            'jumlahIzinBulanIni',
            'notifPendaftaranCourseBaru'
        );
    }

    public function ambilDataProjectCso(): array
    {
        $projects = ProjectVideo::with(['siswa.pendaftaran', 'siswa.instrumen', 'instrumen', 'staf'])
            ->aktif()
            ->orderByDesc('updated_at')
            ->get();

        $siswaLunasProject = $this->ambilSiswaLunasProject();
        $tagihanProject = $this->filterTagihanProjectBelumLunas($projects, $siswaLunasProject);

        return compact('projects', 'tagihanProject', 'siswaLunasProject');
    }

    public function tandaiCourseBaruSelesai(int|string $id): void
    {
        $item = PendaftaranCourseBaru::findOrFail($id);

        if ($item->status_cso === 'Menunggu' || is_null($item->status_cso)) {
            $item->update([
                'status_cso' => 'Ditindaklanjuti',
            ]);
        }
    }

    public function ambilDataOwnerDashboard($user): array
    {
        $idStaf = $user->id_staf ?? $user->id;
        $sekarang = now();

        $totalSiswaAktif = Siswa::aktif()->count();
        $totalStaf = Staf::count();

        $totalPendapatanBulanIni = (float) Pembayaran::periode($sekarang->year, $sekarang->month)
            ->lunas()
            ->sum('nominal');

        $hariIni = self::MAPPING_HARI[$sekarang->dayOfWeek] ?? '';

        $jadwalHariIni = Jadwal::with(['siswa', 'pendaftaran', 'kelas', 'instrumen'])
            ->where('id_staf', $idStaf)
            ->hari($hariIni)
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $totalJadwalMengajar = Jadwal::where('id_staf', $idStaf)->count();

        $projects = ProjectVideo::with(['siswa', 'staf', 'instrumen'])
            ->orderByDesc('tgl_pengajuan')
            ->get();

        return compact(
            'totalSiswaAktif',
            'totalStaf',
            'totalPendapatanBulanIni',
            'jadwalHariIni',
            'hariIni',
            'totalJadwalMengajar',
            'projects'
        );
    }

    public function ambilSiswaPengajar($user): Collection
    {
        $idStaf = $user->id_staf ?? $user->id;

        return Siswa::with(['instrumen', 'pendaftaran', 'jadwals'])
            ->aktif()
            ->whereHas('pendaftaran', fn ($q) => $q->diterima())
            ->whereHas('jadwals', fn ($q) => $q->where('id_staf', $idStaf)->reguler())
            ->orderBy('nama_lengkap', 'asc')
            ->get();
    }

    private function ambilSiswaLunasProject(): array
    {
        return Pembayaran::jenisProject()
            ->lunas()
            ->pluck('id_siswa')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function filterTagihanProjectBelumLunas(Collection $projects, array $siswaLunasProject): Collection
    {
        return $projects->filter(function (ProjectVideo $item) use ($siswaLunasProject) {
            $status = strtolower(trim((string) ($item->status_project ?? '')));
            $isDiupload = in_array($status, ['diupload', 'di upload'], true);
            $sudahBayar = in_array($item->id_siswa, $siswaLunasProject);

            return $isDiupload && !$sudahBayar;
        })->values();
    }
}