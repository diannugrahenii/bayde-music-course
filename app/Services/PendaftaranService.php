<?php

namespace App\Services;

use App\Models\Instrumen;
use App\Models\Jadwal;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use App\Models\Staf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PendaftaranService
{
    public function __construct(
        protected JadwalService $jadwalService,
    ) {}

    public function ambilDataIndex(): array
    {
        $instrumens = Instrumen::urutNama()->get();
        $stafList = Staf::orderBy('nama_lengkap')->get();

        $pendaftaran = Pendaftaran::with(['instrumenSatu', 'instrumenDua'])
            ->menungguDiproses()
            ->orderByDesc('created_at')
            ->get();

        $pendingCount = $pendaftaran->count();

        // 1 query pembayaran menggantikan N query exists() dalam loop
        $lookupIds = $pendaftaran->flatMap(fn ($item) => [
            (string) $item->id_pendaftaran,
            'S' . $item->id_pendaftaran,
        ])->unique()->values();

        $idLunasRegistrasi = $lookupIds->isEmpty()
            ? collect()
            : Pembayaran::lunas()
                ->whereIn('id_siswa', $lookupIds)
                // Mendukung data baru ('Pendaftaran') dan data lama ('Registrasi')
                ->whereRaw("LOWER(TRIM(jenis_pembayaran)) IN ('pendaftaran', 'registrasi')")
                ->pluck('id_siswa')
                ->map(fn ($id) => (string) $id)
                ->flip();

        foreach ($pendaftaran as $item) {
            $idStr = (string) $item->id_pendaftaran;
            $item->sudah_bayar_registrasi = $idLunasRegistrasi->has($idStr)
                || $idLunasRegistrasi->has('S' . $idStr);
        }

        return compact('pendaftaran', 'stafList', 'pendingCount', 'instrumens');
    }

    public function ambilDataCreate(): array
    {
        $instrumens = Instrumen::urutNama()->get();

        return compact('instrumens');
    }

    public function simpanPendaftaran(array $data): array
    {
        $noHp = $this->normalisasiNoHp($data['no_hp_siswa']);
        $generatedPassword = Str::upper(Str::random(6));
        $akunBaruDibuat = false;
        $idPendaftaran = '';

        DB::transaction(function () use ($data, $noHp, $generatedPassword, &$idPendaftaran, &$akunBaruDibuat) {
            $idPendaftaran = $this->generateIdPendaftaran();
            $akunSudahAda = Siswa::where('no_hp_siswa', $noHp)->lockForUpdate()->exists();

            $pendaftaran = Pendaftaran::create([
                'id_pendaftaran'      => $idPendaftaran,
                'id_instrumen_1'      => $data['id_instrumen_1'],
                'id_instrumen_2'      => $data['id_instrumen_2'] ?? null,
                'nama_lengkap'        => $data['nama_lengkap'],
                'nama_panggilan'      => $data['nama_panggilan'],
                'alamat'              => $data['alamat'],
                'no_hp_siswa'         => $noHp,
                'tempat_lahir'        => $data['tempat_lahir'],
                'tgl_lahir'           => $data['tgl_lahir'],
                'nama_sekolah'        => $data['nama_sekolah'],
                'umur'                => $data['umur'],
                'nama_orang_tua'      => $data['nama_orang_tua'],
                'pekerjaan_orang_tua' => $data['pekerjaan_orang_tua'] ?? null,
                'status_pendaftaran'  => 'Pending',
            ]);


            if (!$akunSudahAda) {
                Siswa::create([
                    'id_siswa'         => $idPendaftaran,
                    'id_pendaftaran'   => $idPendaftaran,
                    'id_instrumen'     => $data['id_instrumen_1'],
                    'nama_lengkap'     => $data['nama_lengkap'],
                    'nama_panggilan'   => $data['nama_panggilan'],
                    'no_hp_siswa'      => $noHp,
                    'password'         => Hash::make($generatedPassword),
                    // 'tgl_lahir'        => $data['tgl_lahir'],
                    'status_keaktifan' => 'Calon Siswa',
                ]);
                $akunBaruDibuat = true;
            }
        });

        return [
            'id_pendaftaran'     => $idPendaftaran,
            'no_hp_login'        => $noHp,
            'generated_password' => $akunBaruDibuat ? $generatedPassword : null,
        ];
    }

    public function cariDenganInstrumen(int|string $id): Pendaftaran
    {
        return Pendaftaran::with('instrumen1','instrumen2')->findOrFail($id);
    }

    public function ambilDataCreateJadwal(int|string $id): array
    {
        $pendaftaran = $this->cariDenganInstrumen($id);
        $stafList = Staf::orderBy('nama_lengkap')->get();

        return compact('pendaftaran', 'stafList');
    }

    public function simpanJadwalTrial(int|string $id, array $data): void
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $tglTrial = $data['tgl_trial'] ?? Carbon::now()->toDateString();
        $idKelas = $data['id_kelas'] ?? null;

        DB::transaction(function () use ($data, $pendaftaran, $tglTrial, $idKelas) {
            $this->jadwalService->pastikanTidakBentrok(
                $idKelas,
                $data['id_staf_1'],
                $data['hari'],
                $data['jam_mulai'],
                $data['jam_selesai'],
                null,
                $tglTrial,
                'Sesi 1 '
            );

            Jadwal::create([
                'id_pendaftaran' => $pendaftaran->id_pendaftaran,
                'id_instrumen'   => $pendaftaran->id_instrumen_1,
                'id_staf'        => $data['id_staf_1'],
                'id_kelas'       => $idKelas,
                'hari'           => $data['hari'],
                'jam_mulai'      => $data['jam_mulai'],
                'jam_selesai'    => $data['jam_selesai'],
                'jenis_kelas'    => 'Trial',
                'tgl_trial'      => $tglTrial,
            ]);

            if (!empty($data['id_staf_2'])) {
                $this->jadwalService->pastikanTidakBentrok(
                    null,
                    $data['id_staf_2'],
                    $data['hari'],
                    $data['jam_mulai'],
                    $data['jam_selesai'],
                    null,
                    $tglTrial,
                    'Sesi 2 '
                );

                Jadwal::create([
                    'id_pendaftaran' => $pendaftaran->id_pendaftaran,
                    'id_instrumen'   => $pendaftaran->id_instrumen_2 ?? $pendaftaran->id_instrumen_1,
                    'id_staf'        => $data['id_staf_2'],
                    'id_kelas'       => $idKelas,
                    'hari'           => $data['hari'],
                    'jam_mulai'      => $data['jam_mulai'],
                    'jam_selesai'    => $data['jam_selesai'],
                    'jenis_kelas'    => 'Trial',
                    'tgl_trial'      => $tglTrial,
                ]);
            }

            $pendaftaran->update([
                'status_pendaftaran' => 'Terjadwal Trial',
            ]);
        });
    }

    public function konfirmasiPendaftaran(int|string $id, int|string $idInstrumenFinal): void
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        DB::transaction(function () use ($pendaftaran, $idInstrumenFinal) {
            // Prioritaskan id_pendaftaran; fallback no_hp_siswa hanya jika belum terikat pendaftaran lain
            $siswa = Siswa::where('id_pendaftaran', (string) $pendaftaran->id_pendaftaran)->first();

            if (!$siswa && !empty($pendaftaran->no_hp_siswa)) {
                $siswa = Siswa::where('no_hp_siswa', $pendaftaran->no_hp_siswa)
                    ->whereNull('id_pendaftaran')
                    ->first();
            }

            if ($siswa) {
                $siswa->update([
                    'id_pendaftaran'   => (string) $pendaftaran->id_pendaftaran,
                    'id_instrumen'     => $idInstrumenFinal,
                    'nama_lengkap'     => $pendaftaran->nama_lengkap,
                    'nama_panggilan'   => $pendaftaran->nama_panggilan,
                    'no_hp_siswa'      => $pendaftaran->no_hp_siswa,
                    'tgl_lahir'        => $siswa->tgl_lahir ?: $pendaftaran->tgl_lahir,
                    'status_keaktifan' => 'Aktif',
                ]);
            } else {
                Siswa::create([
                    'id_siswa'         => (string) $pendaftaran->id_pendaftaran,
                    'id_pendaftaran'   => (string) $pendaftaran->id_pendaftaran,
                    'id_instrumen'     => $idInstrumenFinal,
                    'nama_lengkap'     => $pendaftaran->nama_lengkap,
                    'nama_panggilan'   => $pendaftaran->nama_panggilan,
                    'no_hp_siswa'      => $pendaftaran->no_hp_siswa,
                    'password'         => Hash::make(Str::upper(Str::random(6))),
                    // 'tgl_lahir'        => $pendaftaran->tgl_lahir,
                    'status_keaktifan' => 'Aktif',
                ]);
            }

            $pendaftaran->update([
                'status_pendaftaran' => 'Diterima',
                'id_instrumen_1'     => $idInstrumenFinal,
            ]);
        });
    }

    public function hitungPending(): int
    {
        return Pendaftaran::pending()->count();
    }

    private function normalisasiNoHp(string $raw): string
    {
        $noHp = preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($noHp, '62')) {
            $noHp = '0' . substr($noHp, 2);
        }

        return $noHp;
    }

    private function generateIdPendaftaran(): string
    {
        $tahunSekarang = now()->format('Y');

        $maxUrut = Pendaftaran::where('id_pendaftaran', 'LIKE', $tahunSekarang . '%')
            ->lockForUpdate()
            ->pluck('id_pendaftaran')
            ->filter(fn ($id) => ctype_digit((string) $id))
            ->map(fn ($id) => (int) $id)
            ->max();

        return (string) ($maxUrut ? $maxUrut + 1 : (int) ($tahunSekarang . '001'));
    }
}