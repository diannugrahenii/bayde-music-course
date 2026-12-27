<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\PresensiSiswaJurnal;
use App\Models\Siswa;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PresensiService
{
    public function simpanReport(int|string $idStaf, array $data, ?UploadedFile $foto = null): string
    {
        $today = now()->toDateString();
        $namaFoto = $foto ? $this->simpanFoto($foto) : null;
        $pertemuanKe = null;

        try {
            DB::transaction(function () use ($idStaf, $data, $today, $namaFoto, &$pertemuanKe) {
                $jadwal = Jadwal::where('id_jadwal', $data['id_jadwal'])
                    ->where('id_staf', $idStaf)
                    ->lockForUpdate()
                    ->first();

                if (!$jadwal) {
                    throw ValidationException::withMessages([
                        'report' => 'Anda tidak berhak mengisi report untuk jadwal ini.',
                    ]);
                }

                $sudahAda = PresensiSiswaJurnal::where('id_jadwal', $jadwal->id_jadwal)
                    ->whereDate('tgl_pertemuan', $today)
                    ->exists();

                if ($sudahAda) {
                    throw ValidationException::withMessages([
                        'report' => 'Report untuk kelas ini pada hari ini sudah pernah diisi.',
                    ]);
                }

                $idSiswaFinal = !empty($data['id_siswa']) ? $data['id_siswa'] : $jadwal->id_siswa;
                $siswa = $idSiswaFinal
                    ? Siswa::where('id_siswa', $idSiswaFinal)->lockForUpdate()->first()
                    : null;

                // Prioritaskan instrumen pada jadwal agar akurat untuk siswa yang mengambil 2 course
                $idInstrumen = $jadwal->id_instrumen ?? $siswa?->id_instrumen;

                if ($data['status_kehadiran_siswa'] !== 'Izin') {
                    $pertemuanKe = $idSiswaFinal
                        ? PresensiSiswaJurnal::where('id_siswa', $idSiswaFinal)
                            ->whereIn('status_kehadiran_siswa', ['Hadir', 'Alpha'])
                            ->count() + 1
                        : 1;
                }

                $materiFinal = $data['status_kehadiran_siswa'] === 'Izin'
                    ? null
                    : ($data['materi_lagu'] ?? null);

                $catatanFinal = $data['status_kehadiran_siswa'] === 'Izin'
                    ? '[Izin] ' . trim((string) ($data['alasan_izin'] ?? ''))
                    : ($data['catatan_progres_belajar'] ?? '-');

                PresensiSiswaJurnal::create([
                    'id_jadwal'               => $jadwal->id_jadwal,
                    'id_siswa'                => $idSiswaFinal ?: null,
                    'id_instrumen'            => $idInstrumen,
                    'id_staf'                 => $idStaf,
                    'tgl_pertemuan'           => $today,
                    'pertemuan_ke'            => $pertemuanKe,
                    'waktu_input'             => now(),
                    'status_kehadiran_siswa'  => $data['status_kehadiran_siswa'],
                    'materi_lagu'             => $materiFinal,
                    'catatan_progres_belajar' => $catatanFinal,
                    'foto_presensi'           => $namaFoto,
                ]);
            });
        } catch (\Throwable $e) {
            $this->hapusFoto($namaFoto);
            throw $e;
        }

        return $data['status_kehadiran_siswa'] === 'Izin'
            ? 'Data izin siswa berhasil disimpan!'
            : 'Daily report pertemuan ke-' . $pertemuanKe . ' dan presensi berhasil disimpan!';
    }

    public function perbaruiReport(int|string $idStaf, int|string $idPresensi, array $data, ?UploadedFile $foto = null): PresensiSiswaJurnal
    {
        $presensi = PresensiSiswaJurnal::findOrFail($idPresensi);

        abort_if(
            (string) $presensi->id_staf !== (string) $idStaf,
            403,
            'Anda tidak berhak mengubah catatan presensi milik pengajar lain.'
        );

        $fotoLama = $presensi->foto_presensi;
        $fotoBaru = $foto ? $this->simpanFoto($foto) : null;

        try {
            DB::transaction(function () use ($presensi, $data, $fotoBaru) {
                $dataUpdate = [
                    'status_kehadiran_siswa'  => $data['status_kehadiran_siswa'],
                    'materi_lagu'             => $data['materi_lagu'] ?? null,
                    'catatan_progres_belajar' => $data['catatan_progres_belajar'],
                ];

                if ($fotoBaru !== null) {
                    $dataUpdate['foto_presensi'] = $fotoBaru;
                }

                // pertemuan_ke tetap terkunci sesuai perhitungan sistem saat input awal
                $presensi->update($dataUpdate);
            });
        } catch (\Throwable $e) {
            $this->hapusFoto($fotoBaru);
            throw $e;
        }

        if ($fotoBaru !== null) {
            $this->hapusFoto($fotoLama);
        }

        return $presensi;
    }

    private function simpanFoto(UploadedFile $file): string
    {
        $ekstensi = $file->extension() ?: 'jpg';
        $namaFoto = 'presensi_' . time() . '_' . Str::random(12) . '.' . $ekstensi;
        $tujuan   = public_path('images/presensi');

        File::ensureDirectoryExists($tujuan, 0755, true);
        $file->move($tujuan, $namaFoto);

        return $namaFoto;
    }

    private function hapusFoto(?string $namaFoto): void
    {
        if (empty($namaFoto)) {
            return;
        }

        $path = public_path('images/presensi/' . $namaFoto);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}