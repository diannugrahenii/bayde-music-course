<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\PresensiSiswaJurnal;
use App\Models\ProjectVideo;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class PengajarService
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

    /**
     * Query siswa reguler pengajar.
     * Catatan: tetap memakai whereDoesntHave agar siswa lama tanpa id_pendaftaran tidak hilang;
     * ditambahkan 'Ditolak' supaya pendaftar yang ditolak tidak ikut tampil.
     */

    public function ambilSiswaPengajar(int|string $idStaf): Collection
    {
        return Siswa::with(['instrumen', 'pendaftaran', 'presensis', 'jadwals'])
            ->aktif()
            ->whereDoesntHave('pendaftaran', function ($q) {
                $q->whereIn('status_pendaftaran', [
                    'Pending',
                    'Trial',
                    'Menunggu Jadwal',
                    'Terjadwal Trial',
                    'Ditolak',
                ]);
            })
            ->whereHas('jadwals', function ($q) use ($idStaf) {
                $q->where('id_staf', $idStaf)
                    ->whereNotNull('id_siswa')
                    ->reguler();
            })
            ->orderBy('nama_lengkap', 'asc')
            ->get();
    }

    public function ambilDataDashboard(int|string $idStaf): array
    {
        $sekarang = Carbon::now();
        $today    = $sekarang->toDateString();

        $jadwals = Jadwal::with([
            'siswa',
            'pendaftaran.instrumen1',
            'pendaftaran.instrumen2',
            'kelas',
            'instrumen',
        ])
            ->where('id_staf', $idStaf)
            ->where(function ($query) use ($today) {
                $query->reguler()
                    ->orWhereNull('jenis_kelas')
                    ->orWhere(function ($qKhusus) use ($today) {
                        $qKhusus->whereIn('jenis_kelas', ['Trial', 'Pengganti'])
                            ->whereDate('tgl_trial', '>=', $today);
                    });
            })
            ->orderBy('hari', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $totalSiswa = $jadwals
            ->filter(fn ($j) => in_array($j->jenis_kelas ?? 'Reguler', ['Reguler'], true) && !empty($j->id_siswa))
            ->pluck('id_siswa')
            ->unique()
            ->count();

        $hariIni = self::MAPPING_HARI[$sekarang->dayOfWeek] ?? '';

        $totalJadwalHariIni = $jadwals->filter(function ($item) use ($hariIni, $today) {
            if (in_array($item->jenis_kelas ?? '', ['Trial', 'Pengganti'], true)) {
                return !empty($item->tgl_trial) && Carbon::parse($item->tgl_trial)->toDateString() === $today;
            }

            return strcasecmp(trim((string) $item->hari), trim($hariIni)) === 0;
        })->count();

        $sudahReportIds = PresensiSiswaJurnal::where('id_staf', $idStaf)
            ->whereDate('tgl_pertemuan', $today)
            ->pluck('id_jadwal')
            ->all();

        $daftarSiswa = $this->ambilSiswaPengajar($idStaf);

        $projects = ProjectVideo::with(['siswa.instrumen', 'instrumen', 'staf', 'stafDrum'])
            ->orderByDesc('tgl_pengajuan')
            ->get();

        $daftarIzinPengajar = PresensiSiswaJurnal::with(['siswa.instrumen', 'jadwal', 'instrumen'])
            ->where('id_staf', $idStaf)
            ->izin()
            ->orderByDesc('tgl_pertemuan')
            ->orderByDesc('waktu_input')
            ->limit(20)
            ->get();

        $jumlahIzinHariIni = PresensiSiswaJurnal::where('id_staf', $idStaf)
            ->izin()
            ->whereDate('tgl_pertemuan', $today)
            ->count();

        return compact(
            'jadwals',
            'totalSiswa',
            'totalJadwalHariIni',
            'sudahReportIds',
            'daftarSiswa',
            'projects',
            'daftarIzinPengajar',
            'jumlahIzinHariIni'
        );
    }

    public function hitungPertemuanBerikutnya(Collection $jadwals): array
    {
        $siswaIds = $jadwals
            ->filter(fn ($j) => ($j->jenis_kelas ?? 'Reguler') !== 'Trial' && !empty($j->id_siswa))
            ->pluck('id_siswa')
            ->unique()
            ->values();

        if ($siswaIds->isEmpty()) {
            return [];
        }

        $counts = PresensiSiswaJurnal::query()
            ->whereIn('id_siswa', $siswaIds)
            ->whereIn('status_kehadiran_siswa', ['Hadir', 'Alpha'])
            ->selectRaw('id_siswa, COUNT(*) as total')
            ->groupBy('id_siswa')
            ->pluck('total', 'id_siswa');

        $result = [];
        foreach ($siswaIds as $idSiswa) {
            $result[(string) $idSiswa] = (int) ($counts[$idSiswa] ?? 0) + 1;
        }

        return $result;
    }
}