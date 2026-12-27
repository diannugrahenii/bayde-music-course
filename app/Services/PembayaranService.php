<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\ProjectVideo;
use App\Models\Siswa;
use App\Models\TarifPembayaran;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PembayaranService
{
    public const JENIS_PEMBAYARAN = [
        'Pendaftaran',
        'SPP Bulanan',
        'Project Video',
        'Konser',
    ];

    public const METODE_PEMBAYARAN = [
        'Cash',
        'QRIS',
        'Transfer',
    ];

    public function ambilDataIndex(): array
    {
        $pembayaranList = Pembayaran::with(['siswa', 'pendaftaran'])
            ->orderByDesc('id_pembayaran')
            ->get();

        $tarifList = TarifPembayaran::orderBy('id_tarif', 'asc')->get();

        $siswaList = Siswa::select('id_siswa', 'nama_lengkap')
            ->get()
            ->map(fn ($s) => (object) [
                'id_siswa'     => (string) $s->id_siswa,
                'nama_lengkap' => $s->nama_lengkap,
            ]);

        $pendaftaranList = Pendaftaran::whereNotIn('status_pendaftaran', ['Diterima', 'Dikonfirmasi', 'Ditolak'])
            ->select('id_pendaftaran', 'nama_lengkap')
            ->get()
            ->map(fn ($p) => (object) [
                'id_siswa'     => (string) $p->id_pendaftaran,
                'nama_lengkap' => $p->nama_lengkap . ' (Pendaftar)',
            ]);

        $gabungSiswa = $siswaList->concat($pendaftaranList)
            ->unique('id_siswa')
            ->values();

        return compact('pembayaranList', 'gabungSiswa', 'tarifList');
    }

    public function simpanTarif(array $data): TarifPembayaran
    {
        return TarifPembayaran::create([
            'jenis_pembayaran' => $data['jenis_pembayaran'],
            'nominal'          => $data['nominal'],
        ]);
    }

    public function perbaruiTarif(int|string $id, array $data): TarifPembayaran
    {
        $tarif = TarifPembayaran::findOrFail($id);
        $tarif->update([
            'jenis_pembayaran' => $data['jenis_pembayaran'],
            'nominal'          => $data['nominal'],
        ]);

        return $tarif;
    }

    public function hapusTarif(int|string $id): void
    {
        TarifPembayaran::findOrFail($id)->delete();
    }

    public function simpanPembayaran(array $data, ?UploadedFile $bukti = null): Pembayaran
    {
        $idSiswaInput = trim((string) ($data['id_siswa'] ?? ''));

        if ($idSiswaInput === '' || $idSiswaInput === '0') {
            throw ValidationException::withMessages([
                'id_siswa' => 'Pilih siswa atau calon siswa yang valid dari daftar terlebih dahulu.',
            ]);
        }

        $namaFileBukti = $bukti ? $this->simpanBukti($bukti) : null;

        try {
            return DB::transaction(function () use ($data, $idSiswaInput, $namaFileBukti) {
                $siswa = Siswa::where('id_siswa', $idSiswaInput)
                    ->orWhere('id_pendaftaran', $idSiswaInput)
                    ->first();

                if (!$siswa) {
                    $pendaftaran = Pendaftaran::where('id_pendaftaran', $idSiswaInput)->firstOrFail();

                    $siswa = Siswa::create([
                        'id_siswa'         => (string) $pendaftaran->id_pendaftaran,
                        'id_pendaftaran'   => (string) $pendaftaran->id_pendaftaran,
                        'id_instrumen'     => $pendaftaran->id_instrumen_1,
                        'nama_lengkap'     => $pendaftaran->nama_lengkap,
                        'nama_panggilan'   => $pendaftaran->nama_panggilan,
                        'no_hp_siswa'      => $pendaftaran->no_hp_siswa,
                        'tgl_lahir'        => $pendaftaran->tgl_lahir,
                        'password'         => Hash::make(Str::upper(Str::random(6))),
                        'status_keaktifan' => 'Calon Siswa',
                    ]);
                }

                $idSiswaFinal = (string) $siswa->id_siswa;
                $idPembayaran = $this->generateIdPembayaran();

                $tarif = TarifPembayaran::whereRaw('LOWER(TRIM(jenis_pembayaran)) = ?', [
                    strtolower(trim((string) $data['jenis_pembayaran'])),
                ])->first();

                $nominalAwal = $tarif ? (int) $tarif->nominal : (int) ($data['nominal'] ?? 0);
                $pakaiDiskon = !empty($data['pakai_diskon']);
                $nominalDiskon = $pakaiDiskon ? max(0, (int) ($data['nominal_diskon'] ?? 0)) : 0;
                $keteranganDiskon = $pakaiDiskon ? trim((string) ($data['keterangan_diskon'] ?? '')) : null;

                if ($pakaiDiskon && $nominalDiskon <= 0) {
                    throw ValidationException::withMessages([
                        'nominal_diskon' => 'Nominal diskon harus lebih dari 0 jika diskon diaktifkan.',
                    ]);
                }

                if ($nominalDiskon > $nominalAwal) {
                    throw ValidationException::withMessages([
                        'nominal_diskon' => 'Nominal diskon tidak boleh melebihi nominal default (Rp ' . number_format($nominalAwal, 0, ',', '.') . ').',
                    ]);
                }

                $nominalAkhir = max(0, $nominalAwal - $nominalDiskon);

                $payload = [
                    'id_pembayaran'     => $idPembayaran,
                    'id_siswa'          => $idSiswaFinal,
                    'tgl_bayar'         => $data['tgl_bayar'],
                    'jenis_pembayaran'  => $data['jenis_pembayaran'],
                    'nominal'           => $nominalAkhir,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'bukti_pembayaran'  => $namaFileBukti,
                    'status_verifikasi' => 'Lunas',
                ];

                if (Schema::hasColumn('pembayaran', 'nominal_awal')) {
                    $payload['nominal_awal'] = $nominalAwal;
                }
                if (Schema::hasColumn('pembayaran', 'nominal_diskon')) {
                    $payload['nominal_diskon'] = $nominalDiskon;
                }
                if (Schema::hasColumn('pembayaran', 'keterangan_diskon')) {
                    $payload['keterangan_diskon'] = $keteranganDiskon !== '' ? $keteranganDiskon : null;
                }

                $pembayaran = Pembayaran::create($payload);

                if (strtolower(trim((string) $data['jenis_pembayaran'])) === 'project video') {
                    $queryProject = ProjectVideo::where('id_siswa', $idSiswaFinal)
                        ->whereRaw("LOWER(TRIM(status_project)) IN ('diupload', 'di upload', 'menunggu pembayaran')");

                    if (!empty($data['id_project'])) {
                        $queryProject->where('id_project', $data['id_project']);
                    }

                    $queryProject->update(['status_project' => 'Selesai']);
                }

                return $pembayaran;
            });
        } catch (\Throwable $e) {
            $this->hapusBukti($namaFileBukti);
            throw $e;
        }
    }

    public function lunasiProjectVideo(int|string $idProject, array $data): Pembayaran
    {
        return DB::transaction(function () use ($idProject, $data) {
            $project = ProjectVideo::with('siswa')
                ->where('id_project', $idProject)
                ->lockForUpdate()
                ->firstOrFail();

            $status = strtolower(trim((string) ($project->status_project ?? '')));
            if ($status === 'selesai') {
                throw ValidationException::withMessages([
                    'project' => 'Project video ini sudah ditandai Selesai / Lunas sebelumnya.',
                ]);
            }

            if ($status === 'ditolak siswa') {
                throw ValidationException::withMessages([
                    'project' => 'Project video yang ditolak siswa tidak dapat ditagih.',
                ]);
            }

            $pembayaran = Pembayaran::create([
                'id_pembayaran'     => $this->generateIdPembayaran(),
                'id_siswa'          => $project->id_siswa,
                'tgl_bayar'         => now()->toDateString(),
                'nominal'           => $data['nominal'],
                'jenis_pembayaran'  => 'Project Video',
                'metode_pembayaran' => $data['metode_pembayaran'] ?? 'Transfer',
                'status_verifikasi' => 'Lunas',
            ]);

            $project->update([
                'status_project' => 'Selesai',
            ]);

            return $pembayaran;
        });
    }

    private function generateIdPembayaran(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';

        $existingIds = Pembayaran::where('id_pembayaran', 'like', $prefix . '%')
            ->lockForUpdate()
            ->pluck('id_pembayaran');

        $maxNumber = 0;
        foreach ($existingIds as $id) {
            $suffix = substr((string) $id, strlen($prefix));
            if (ctype_digit($suffix)) {
                $maxNumber = max($maxNumber, (int) $suffix);
            }
        }

        return $prefix . str_pad((string) ($maxNumber + 1), 3, '0', STR_PAD_LEFT);
    }

    private function simpanBukti(UploadedFile $file): string
    {
        $ekstensi = $file->extension() ?: 'jpg';
        $namaFile = 'bukti_' . time() . '_' . Str::random(12) . '.' . $ekstensi;
        $tujuan = public_path('images/bukti_pembayaran');

        File::ensureDirectoryExists($tujuan, 0755, true);
        $file->move($tujuan, $namaFile);

        return $namaFile;
    }

    private function hapusBukti(?string $namaFile): void
    {
        if (empty($namaFile)) {
            return;
        }

        $path = public_path('images/bukti_pembayaran/' . $namaFile);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}