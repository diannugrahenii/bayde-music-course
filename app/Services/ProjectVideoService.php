<?php

namespace App\Services;

use App\Models\ProjectVideo;
use App\Models\Siswa;
use App\Models\Staf;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProjectVideoService
{
    public const STATUS_PROJECT_AKTIF = [
        'Menunggu Konfirmasi Siswa',
        'Perencanaan',
        'Proses Take',
        'Editing',
        'Diupload',
    ];

    private const INSTRUMEN_TIM_UMUM = ['gitar', 'vokal', 'piano', 'biola'];

    public function punyaAksesProject(?Staf $staf): bool
    {
        if (!$staf) {
            return false;
        }

        $staf->loadMissing('roles');
        $spesialisasiUser = strtolower(trim((string) ($staf->spesialisasi ?? '')));

        if (
            $staf->hasRole('team project')
            || str_contains($spesialisasiUser, 'project')
            || str_contains($spesialisasiUser, 'drum')
        ) {
            return true;
        }

        return $staf->roles->contains(function ($role) {
            $nama = strtolower(trim((string) $role->nama_role));

            return str_contains($nama, 'project') || str_contains($nama, 'drum');
        });
    }

    public function ambilDataProjectTim(Staf $staf): array
    {
        $spesialisasiUser = strtolower(trim((string) ($staf->spesialisasi ?? '')));
        $namaStaf         = strtolower(trim((string) ($staf->nama_lengkap ?? '')));
        $isYeriDrum       = str_contains($namaStaf, 'yeri') || str_contains($spesialisasiUser, 'drum');

        $matchTimUmum = function ($qi) {
            $qi->where(function ($sub) {
                foreach (self::INSTRUMEN_TIM_UMUM as $inst) {
                    $sub->orWhereRaw('LOWER(nama_instrumen) LIKE ?', ['%' . $inst . '%']);
                }
            })->whereRaw('LOWER(nama_instrumen) NOT LIKE ?', ['%drum%']);
        };

        $daftarSiswa = Siswa::with(['instrumen', 'pendaftaran'])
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
            ->whereHas('jadwals', function ($q) {
                $q->whereNotNull('id_siswa')->reguler();
            })
            ->when(
                $isYeriDrum,
                fn ($q) => $q->whereHas('instrumen', fn ($qi) => $qi->whereRaw('LOWER(nama_instrumen) LIKE ?', ['%drum%'])),
                fn ($q) => $q->whereHas('instrumen', $matchTimUmum)
            )
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $projects = ProjectVideo::with(['siswa.instrumen', 'instrumen', 'staf', 'stafDrum'])
            ->when($isYeriDrum, function ($q) {
                $q->where(function ($outer) {
                    $outer->whereHas('instrumen', fn ($qi) => $qi->whereRaw('LOWER(nama_instrumen) LIKE ?', ['%drum%']))
                        ->orWhere(function ($fb) {
                            $fb->whereNull('id_instrumen')
                                ->whereHas('siswa.instrumen', fn ($qi) => $qi->whereRaw('LOWER(nama_instrumen) LIKE ?', ['%drum%']));
                        });
                });
            }, function ($q) use ($matchTimUmum) {
                $q->where(function ($outer) use ($matchTimUmum) {
                    $outer->whereHas('instrumen', $matchTimUmum)
                        ->orWhere(function ($fb) use ($matchTimUmum) {
                            $fb->whereNull('id_instrumen')
                                ->whereHas('siswa.instrumen', $matchTimUmum);
                        });
                });
            })
            ->orderByDesc('tgl_pengajuan')
            ->get();

        $kategoriTimProject = $isYeriDrum ? 'Drum' : 'Gitar, Vokal, Piano & Biola';

        return compact('daftarSiswa', 'projects', 'kategoriTimProject', 'isYeriDrum');
    }

    public function ajukanProject(int|string $idStaf, array $data): ProjectVideo
    {
        return DB::transaction(function () use ($idStaf, $data) {
            $siswa = Siswa::where('id_siswa', $data['id_siswa'])
                ->lockForUpdate()
                ->firstOrFail();

            $masihAktif = ProjectVideo::where('id_siswa', $siswa->id_siswa)
                ->whereIn('status_project', self::STATUS_PROJECT_AKTIF)
                ->exists();

            if ($masihAktif) {
                throw ValidationException::withMessages([
                    'project' => 'Siswa ini masih memiliki project video yang sedang berjalan atau menunggu konfirmasi.',
                ]);
            }

            return ProjectVideo::create([
                'id_siswa'       => $siswa->id_siswa,
                'id_instrumen'   => $siswa->id_instrumen,
                'id_staf'        => $idStaf,
                'id_staf_drum'   => !empty($data['id_staf_drum']) ? $data['id_staf_drum'] : null,
                'judul_lagu'     => trim($data['judul_lagu']),
                'tgl_pengajuan'  => now()->toDateString(),
                'status_project' => 'Menunggu Konfirmasi Siswa',
            ]);
        });
    }

    public function perbaruiProject(int|string $id, array $data): ProjectVideo
    {
        $project = ProjectVideo::findOrFail($id);

        $dataUpdate = [
            'status_project' => $data['status_project'],
        ];

        // Hanya ubah jika field ikut dikirim form agar tidak menimpa data lama menjadi null
        if (array_key_exists('link_video', $data)) {
            $dataUpdate['link_video'] = $data['link_video'];
        }

        if (array_key_exists('id_staf_drum', $data)) {
            $dataUpdate['id_staf_drum'] = !empty($data['id_staf_drum']) ? $data['id_staf_drum'] : null;
        }

        $project->update($dataUpdate);

        return $project;
    }
}