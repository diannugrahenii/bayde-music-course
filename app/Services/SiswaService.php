<?php

namespace App\Services;

use App\Models\Instrumen;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\PendaftaranCourseBaru;
use App\Models\PresensiSiswaJurnal;
use App\Models\ProjectVideo;
use App\Models\Siswa;
use App\Models\Staf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SiswaService
{
    public function __construct(
        protected JadwalService $jadwalService,
    ) {}

    public function ambilDataIndexCso(): array
    {
        $siswas = Siswa::with(['pendaftaran', 'instrumen', 'pendaftaranCourseBaru.instrumenBaru'])
            ->whereHas('pendaftaran', fn ($q) => $q->diterima())
            ->get();

        // Hitung SPP & kuota terpakai secara batch (2 query total, bukan 2 x N)
        $siswaIds = $siswas->pluck('id_siswa')->map(fn ($id) => (string) $id)->all();
        $semuaLookupId = $siswas->flatMap(fn ($s) => array_filter([
            (string) $s->id_siswa,
            !empty($s->id_pendaftaran) ? (string) $s->id_pendaftaran : null,
        ]))->unique()->values()->all();

        $sppByTarget = empty($semuaLookupId)
            ? collect()
            : Pembayaran::lunas()
                ->whereIn('id_siswa', $semuaLookupId)
                ->where('jenis_pembayaran', 'like', '%SPP%')
                ->get(['id_pembayaran', 'id_siswa'])
                ->groupBy(fn ($p) => (string) $p->id_siswa);

        $kuotaTerpakaiMap = empty($siswaIds)
            ? collect()
            : PresensiSiswaJurnal::selectRaw('id_siswa, COUNT(*) as total')
                ->whereIn('id_siswa', $siswaIds)
                ->whereIn('status_kehadiran_siswa', ['Hadir', 'Alpha'])
                ->groupBy('id_siswa')
                ->pluck('total', 'id_siswa');

        $siswas = $siswas->map(function (Siswa $siswa) use ($sppByTarget, $kuotaTerpakaiMap) {
            $barisSpp = collect($sppByTarget->get((string) $siswa->id_siswa, collect()));
            if (!empty($siswa->id_pendaftaran)) {
                $barisSpp = $barisSpp->concat($sppByTarget->get((string) $siswa->id_pendaftaran, collect()));
            }

            $jumlahBayarSpp = $barisSpp->unique('id_pembayaran')->count();
            $kuotaTerpakai  = (int) ($kuotaTerpakaiMap->get($siswa->id_siswa, 0));
            $metrik         = $this->hitungMetrikKuota($siswa, $jumlahBayarSpp, $kuotaTerpakai);

            foreach ($metrik as $key => $value) {
                $siswa->{$key} = $value;
            }
            $siswa->sisa_kuota_calc = $metrik['sisa_kuota'];

            return $siswa;
        });

        $siswaList  = $siswas;
        $instrumens = Instrumen::urutNama()->get();

        $pengajuanCourseBaru = PendaftaranCourseBaru::with(['siswa', 'instrumenLama', 'instrumenBaru'])
            ->menungguCso()
            ->orderByDesc('tanggal_daftar')
            ->get();

        $stafList  = Staf::orderBy('nama_lengkap')->get();
        $kelasList = Kelas::urutNama()->get();

        return compact(
            'siswas',
            'siswaList',
            'instrumens',
            'pengajuanCourseBaru',
            'stafList',
            'kelasList'
        );
    }

    public function setujuiCourseBaru(int|string $id, array $data): void
    {
        DB::transaction(function () use ($id, $data) {
            $pengajuan = PendaftaranCourseBaru::with('siswa')
                ->where('id_pendaftaran_course', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengajuan->status_cso !== 'Menunggu' && !is_null($pengajuan->status_cso)) {
                throw ValidationException::withMessages([
                    'course_baru' => 'Pengajuan course baru ini sudah diproses sebelumnya.',
                ]);
            }

            $jenisKelas = $data['jenis_kelas'] ?? 'Reguler';

            // Pakai cek bentrok terpusat agar Trial/Pengganti masa lalu tidak memblokir jadwal baru
            $bentrokRuangan = $this->jadwalService->cekBentrokRuangan(
                $data['id_kelas'],
                $data['hari'],
                $data['jam_mulai'],
                $data['jam_selesai']
            );
            $bentrokPengajar = $this->jadwalService->cekBentrokPengajar(
                $data['id_staf'],
                $data['hari'],
                $data['jam_mulai'],
                $data['jam_selesai']
            );

            if ($bentrokRuangan || $bentrokPengajar) {
                throw ValidationException::withMessages([
                    'course_baru' => 'Jadwal bentrok dengan pengajar atau ruangan pada hari dan jam tersebut.',
                ]);
            }

            Jadwal::create([
                'id_siswa'     => $pengajuan->id_siswa,
                'id_staf'      => $data['id_staf'],
                'id_kelas'     => $data['id_kelas'],
                'id_instrumen' => $pengajuan->id_instrumen_baru,
                'hari'         => $data['hari'],
                'jam_mulai'    => $data['jam_mulai'],
                'jam_selesai'  => $data['jam_selesai'],
                'jenis_kelas'  => $jenisKelas,
            ]);

            $catatanGabungan = $pengajuan->catatan;
            if (!empty($data['catatan_cso'])) {
                $catatanGabungan = trim(
                    ($catatanGabungan ? $catatanGabungan . ' | ' : '') . 'CSO: ' . trim($data['catatan_cso'])
                );
            }

            $pengajuan->update([
                'status_cso' => 'Disetujui',
                'catatan'    => $catatanGabungan,
            ]);
        });
    }

    public function tolakCourseBaru(int|string $id, string $alasanPenolakan): void
    {
        DB::transaction(function () use ($id, $alasanPenolakan) {
            $pengajuan = PendaftaranCourseBaru::where('id_pendaftaran_course', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengajuan->status_cso !== 'Menunggu' && !is_null($pengajuan->status_cso)) {
                throw ValidationException::withMessages([
                    'course_baru' => 'Pengajuan course baru ini sudah diproses sebelumnya.',
                ]);
            }

            $catatanGabungan = trim(
                ($pengajuan->catatan ? $pengajuan->catatan . ' | ' : '') . 'Ditolak CSO: ' . trim($alasanPenolakan)
            );

            $pengajuan->update([
                'status_cso' => 'Ditolak',
                'catatan'    => $catatanGabungan,
            ]);
        });
    }

    public function ambilSiswaPengajar(int|string $idStaf): Collection
    {
        return Siswa::with(['pendaftaran', 'instrumen', 'presensis', 'jadwals'])
            ->aktif()
            ->whereHas('pendaftaran', fn ($q) => $q->diterima())
            ->whereHas('jadwals', fn ($q) => $q->where('id_staf', $idStaf)->reguler())
            ->orderBy('nama_lengkap')
            ->get();
    }

    public function resetPasswordSiswa(int|string $id): array
    {
        $siswa = Siswa::findOrFail($id);
        $passwordBaru = $this->generatePasswordSiswa($siswa->nama_panggilan ?? $siswa->nama_lengkap);

        $siswa->update([
            'password'             => Hash::make($passwordBaru),
            'wajib_ganti_password' => true,
        ]);

        return [
            'siswa'         => $siswa,
            'password_baru' => $passwordBaru,
        ];
    }

    public function gantiPasswordSiswa(
        Siswa $siswa,
        string $passwordLama,
        string $passwordBaru,
        string $fieldLama = 'current_password',
        string $fieldBaru = 'password',
        ?string $errorBag = null,
        bool $izinkanPlaintextLegacy = true
    ): void {
        $storedPassword = (string) ($siswa->password ?? '');
        $isHashed = str_starts_with($storedPassword, '$2y$')
            || str_starts_with($storedPassword, '$2a$')
            || str_starts_with($storedPassword, '$2b$');

        $currentValid = $isHashed
            ? Hash::check($passwordLama, $storedPassword)
            : ($izinkanPlaintextLegacy && hash_equals($storedPassword, $passwordLama));

        if (!$currentValid) {
            $exception = ValidationException::withMessages([
                $fieldLama => 'Password saat ini tidak sesuai.',
            ]);
            throw $errorBag ? $exception->errorBag($errorBag) : $exception;
        }

        $sameAsOld = $isHashed
            ? Hash::check($passwordBaru, $storedPassword)
            : ($izinkanPlaintextLegacy && hash_equals($storedPassword, $passwordBaru));

        if ($sameAsOld) {
            $exception = ValidationException::withMessages([
                $fieldBaru => 'Password baru tidak boleh sama dengan password lama.',
            ]);
            throw $errorBag ? $exception->errorBag($errorBag) : $exception;
        }

        $siswa->update([
            'password'             => Hash::make($passwordBaru),
            'wajib_ganti_password' => false,
        ]);
    }

    public function perbaruiInstrumen(int|string $id, int|string $idInstrumen): Siswa
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update(['id_instrumen' => $idInstrumen]);

        return $siswa;
    }

    public function perbaruiStatus(int|string $id, string $statusKeaktifan): Siswa
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update(['status_keaktifan' => $statusKeaktifan]);

        return $siswa;
    }

    public function ambilDataDashboard(Siswa $siswa, array $resetIds = [], bool $loginPasswordLama = false): array
    {
        $siswa->loadMissing(['pendaftaran', 'instrumen']);
        $instrumens = Instrumen::urutNama()->get();

        $pendaftaranCourseBaru = PendaftaranCourseBaru::with(['instrumenLama', 'instrumenBaru'])
            ->where('id_siswa', $siswa->id_siswa)
            ->orderByDesc('tanggal_daftar')
            ->get();

        $jadwals = Jadwal::with(['staf', 'kelas', 'instrumen'])
            ->where('id_siswa', $siswa->id_siswa)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $riwayatReport = PresensiSiswaJurnal::with(['staf', 'instrumen'])
            ->where('id_siswa', $siswa->id_siswa)
            ->orderByDesc('tgl_pertemuan')
            ->orderByDesc('waktu_input')
            ->get();

        $riwayatPembayaran = Pembayaran::where(function ($query) use ($siswa) {
            $query->where('id_siswa', $siswa->id_siswa);
            if (!empty($siswa->id_pendaftaran)) {
                $query->orWhere('id_siswa', $siswa->id_pendaftaran);
            }
        })
            ->orderByDesc('tgl_bayar')
            ->get();

        $statusBayar = Pembayaran::evaluasiSiswa($siswa, $riwayatPembayaran);

        $projectVideos = ProjectVideo::with(['instrumen'])
            ->where('id_siswa', $siswa->id_siswa)
            ->orderByDesc('created_at')
            ->get();

        $totalHadir = $riwayatReport->where('status_kehadiran_siswa', 'Hadir')->count();
        $penawaranProject = $projectVideos->where('status_project', 'Menunggu Konfirmasi Siswa')->first();
        $projectAktifSiswa = $projectVideos->whereIn('status_project', [
            'Perencanaan',
            'Proses Take',
            'Editing',
            'Diupload',
        ])->first();

        // Hitung kuota langsung dari koleksi yang sudah diambil (tanpa query ulang)
        $jumlahBayarSpp = $riwayatPembayaran
            ->filter(fn ($b) => strtolower(trim((string) ($b->status_verifikasi ?? ''))) === 'lunas'
                && str_contains(strtolower((string) ($b->jenis_pembayaran ?? '')), 'spp'))
            ->unique('id_pembayaran')
            ->count();

        $kuotaTerpakai = $riwayatReport
            ->whereIn('status_kehadiran_siswa', ['Hadir', 'Alpha'])
            ->count();

        $metrik = $this->hitungMetrikKuota($siswa, $jumlahBayarSpp, $kuotaTerpakai);
        $sisaKuota     = $metrik['sisa_kuota'];
        $batasBayarSpp = $metrik['batas_bayar_spp'];
        $belumBayarSpp = ($siswa->status_keaktifan === 'Aktif') && ($jumlahBayarSpp === 0);

        $perluGantiPassword = (bool) ($siswa->wajib_ganti_password ?? false)
            || in_array((string) $siswa->id_siswa, array_map('strval', $resetIds), true)
            || $loginPasswordLama;

        return compact(
            'siswa',
            'instrumens',
            'pendaftaranCourseBaru',
            'jadwals',
            'riwayatReport',
            'riwayatPembayaran',
            'statusBayar',
            'projectVideos',
            'totalHadir',
            'penawaranProject',
            'projectAktifSiswa',
            'sisaKuota',
            'batasBayarSpp',
            'belumBayarSpp',
            'perluGantiPassword'
        );
    }

    public function konfirmasiProject(Siswa $siswa, int|string $idProject, string $persetujuan): string
    {
        $project = ProjectVideo::where('id_project', $idProject)
            ->where('id_siswa', $siswa->id_siswa)
            ->where('status_project', 'Menunggu Konfirmasi Siswa')
            ->firstOrFail();

        if ($persetujuan === 'Tidak') {
            $project->update(['status_project' => 'Ditolak Siswa']);

            return 'Konfirmasi diterima. Kamu tetap bisa melanjutkan kelas reguler seperti biasa.';
        }

        $project->update(['status_project' => 'Perencanaan']);

        return 'Terima kasih! Konfirmasi berhasil. Project video kamu sekarang masuk tahap Perencanaan.';
    }

    public function daftarCourseBaru(Siswa $siswa, int|string $idInstrumenBaru, ?string $catatan): Instrumen
    {
        if ((string) $siswa->id_instrumen === (string) $idInstrumenBaru) {
            throw ValidationException::withMessages([
                'id_instrumen' => 'Instrumen tersebut sudah menjadi course utama kamu saat ini.',
            ]);
        }

        $instrumenBaru = Instrumen::findOrFail($idInstrumenBaru);

        DB::transaction(function () use ($siswa, $instrumenBaru, $catatan) {
            $sudahMengajukan = PendaftaranCourseBaru::where('id_siswa', $siswa->id_siswa)
                ->where('id_instrumen_baru', $instrumenBaru->id_instrumen)
                ->menungguCso()
                ->lockForUpdate()
                ->exists();

            if ($sudahMengajukan) {
                throw ValidationException::withMessages([
                    'id_instrumen' => 'Pengajuan pendaftaran course untuk instrumen ini masih menunggu proses CSO.',
                ]);
            }

            PendaftaranCourseBaru::create([
                'id_siswa'          => $siswa->id_siswa,
                'id_instrumen_lama' => $siswa->id_instrumen,
                'id_instrumen_baru' => $instrumenBaru->id_instrumen,
                'catatan'           => $catatan,
                'tanggal_daftar'    => now(),
                'status_cso'        => 'Menunggu',
            ]);
        });

        return $instrumenBaru;
    }

    public function ajukanIzin(Siswa $siswa, array $data, ?UploadedFile $foto = null): void
    {
        $jadwal = Jadwal::where('id_jadwal', $data['id_jadwal'])
            ->where('id_siswa', $siswa->id_siswa)
            ->first();

        if (!$jadwal) {
            throw ValidationException::withMessages([
                'id_jadwal' => 'Jadwal tidak sesuai dengan akun siswa Anda.',
            ]);
        }

        $sudahAda = PresensiSiswaJurnal::where('id_siswa', $siswa->id_siswa)
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->whereDate('tgl_pertemuan', $data['tgl_pertemuan'])
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'tgl_pertemuan' => 'Presensi atau pengajuan izin pada jadwal dan tanggal tersebut sudah tercatat.',
            ]);
        }

        $namaFoto = $foto ? $this->simpanFotoIzin($siswa->id_siswa, $foto) : null;

        try {
            PresensiSiswaJurnal::create([
                'id_jadwal'               => $jadwal->id_jadwal,
                'id_siswa'                => $siswa->id_siswa,
                'id_staf'                 => $jadwal->id_staf,
                'id_instrumen'            => $jadwal->id_instrumen ?? $siswa->id_instrumen,
                'tgl_pertemuan'           => $data['tgl_pertemuan'],
                'status_kehadiran_siswa'  => 'Izin',
                // Catatan: tambahkan 'alasan_izin' ke $fillable PresensiSiswaJurnal jika kolomnya ada di DB
                'catatan_progres_belajar' => $data['alasan_izin'],
                'foto_presensi'           => $namaFoto,
                'waktu_input'             => now(),
            ]);
        } catch (\Throwable $e) {
            $this->hapusFotoIzin($namaFoto);
            throw $e;
        }
    }

    private function hitungMetrikKuota(Siswa $siswa, int $jumlahBayarSpp, int $kuotaTerpakai): array
    {
        $totalKuota = $jumlahBayarSpp > 0 ? ($jumlahBayarSpp * 4) : 4;
        $sisaKuota  = max(0, $totalKuota - $kuotaTerpakai);

        $tanggalAcuan = optional($siswa->pendaftaran)->updated_at
            ?? $siswa->created_at
            ?? now();

        $batasBayarSpp = Carbon::parse($tanggalAcuan)
            ->startOfMonth()
            ->addMonthNoOverflow()
            ->day(10);

        return [
            'jumlah_bayar_spp' => $jumlahBayarSpp,
            'total_kuota'      => $totalKuota,
            'kuota_terpakai'   => $kuotaTerpakai,
            'sisa_kuota'       => $sisaKuota,
            'batas_bayar_spp'  => $batasBayarSpp,
            'belum_bayar_spp'  => $jumlahBayarSpp === 0,
        ];
    }

    private function generatePasswordSiswa(?string $namaPanggilan = null): string
    {
        $kataMusik = [
            'nada', 'tempo', 'chord', 'irama', 'ritme',
            'melodi', 'kunci', 'akord', 'harmoni', 'birama',
        ];

        $bagianPertama = $namaPanggilan
            ? Str::of($namaPanggilan)->lower()->ascii()->replaceMatches('/[^a-z]/', '')->substr(0, 8)->toString()
            : '';

        if (strlen($bagianPertama) < 3) {
            $bagianPertama = $kataMusik[array_rand($kataMusik)];
        }

        $kataKedua = $kataMusik[array_rand($kataMusik)];
        if ($kataKedua === $bagianPertama) {
            $kataKedua = 'musik';
        }

        return $bagianPertama . '-' . $kataKedua . '-' . random_int(10, 99);
    }

    private function simpanFotoIzin(string $idSiswa, UploadedFile $file): string
    {
        $ekstensi = $file->extension() ?: 'jpg';
        $namaFoto = 'izin_' . $idSiswa . '_' . time() . '_' . Str::random(8) . '.' . $ekstensi;
        $tujuan = public_path('images/presensi');

        File::ensureDirectoryExists($tujuan, 0755, true);
        $file->move($tujuan, $namaFoto);

        return $namaFoto;
    }

    private function hapusFotoIzin(?string $namaFoto): void
    {
        if (empty($namaFoto)) {
            return;
        }

        $path = public_path('images/presensi/' . $namaFoto);
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public function filterJadwalAktifSiswa($jadwals, $siswa, Collection $daftarCourseBaru): Collection
    {
        $hariIni = Carbon::today();
        $instrumenAktifId = data_get($siswa, 'id_instrumen');

        return collect($jadwals)
            ->filter(function ($j) use ($hariIni, $instrumenAktifId, $daftarCourseBaru) {
                $statusJadwal = strtolower(trim((string) (
                    data_get($j, 'status') ?? data_get($j, 'status_jadwal') ?? 'aktif'
                )));
                if (in_array($statusJadwal, ['nonaktif', 'tidak aktif', 'selesai', 'dibatalkan', 'arsip'], true)) {
                    return false;
                }

                $tglPengganti = data_get($j, 'tgl_pengganti')
                    ?? data_get($j, 'tanggal_pengganti')
                    ?? data_get($j, 'tgl_jadwal')
                    ?? data_get($j, 'tgl_trial');

                $jenisKelas = strtolower(trim((string) (
                    data_get($j, 'jenis_kelas') ?? data_get($j, 'tipe_jadwal') ?? 'reguler'
                )));
                $isPengganti = str_contains($jenisKelas, 'pengganti')
                    || str_contains($jenisKelas, 'ganti')
                    || str_contains($jenisKelas, 'reschedule')
                    || !empty(data_get($j, 'id_jadwal_asal'))
                    || !empty(data_get($j, 'jadwal_pengganti_id'));

                if (!empty($tglPengganti)) {
                    if (Carbon::parse($tglPengganti)->startOfDay()->lt($hariIni)) {
                        return false;
                    }
                } elseif ($isPengganti) {
                    return false;
                }

                $idInstrumenJadwal = data_get($j, 'id_instrumen')
                    ?? data_get($j, 'kelas.id_instrumen')
                    ?? data_get($j, 'staf.id_instrumen');

                if (!empty($instrumenAktifId) && !empty($idInstrumenJadwal)) {
                    if ((string) $idInstrumenJadwal === (string) $instrumenAktifId) {
                        return true;
                    }

                    $sudahDiganti = $daftarCourseBaru->contains(function ($item) use ($idInstrumenJadwal, $instrumenAktifId) {
                        $st = strtolower(trim((string) (data_get($item, 'status_cso') ?? '')));
                        $disetujui = in_array($st, ['disetujui', 'diterima', 'selesai', 'ditindaklanjuti'], true);
                        $lamaId = (string) (data_get($item, 'id_instrumen_lama') ?? '');
                        $baruId = (string) (data_get($item, 'id_instrumen_baru') ?? '');

                        return $disetujui
                            && $lamaId === (string) $idInstrumenJadwal
                            && ($baruId === '' || $baruId === (string) $instrumenAktifId);
                    });

                    if ($sudahDiganti) {
                        return false;
                    }
                }

                return true;
            })
            ->values();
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