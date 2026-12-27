<?php

namespace App\Services;

use App\Models\Pendaftaran;
use App\Models\Role;
use App\Models\Staf;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StafManagementService
{
    public function ambilDataIndex(): array
    {
        $staf = Staf::cso()->first() ?? Staf::first();
        $stafList = Staf::with('roles')->orderBy('nama_lengkap')->get();
        $pendaftarans = Pendaftaran::with(['instrumen1', 'instrumen2'])
            ->menungguDiproses()
            ->orderByDesc('created_at')
            ->get();
        $rolesList = Role::all();

        return compact('staf', 'stafList', 'pendaftarans', 'rolesList');
    }

    public function ambilDataCreate(): array
    {
        $stafList = Staf::orderBy('nama_lengkap')->get();
        $staf = Staf::cso()->first() ?? Staf::first();

        return compact('staf', 'stafList');
    }

    public function cariStaf(int|string $id): Staf
    {
        return Staf::with('roles')->findOrFail($id);
    }

    public function simpanStaf(array $data, ?UploadedFile $foto = null): Staf
    {
        $passwordDefault = Staf::formatPasswordDefault($data['tanggal_lahir']);
        $namaFoto = $foto ? $this->simpanFoto($foto) : null;

        try {
            return DB::transaction(function () use ($data, $passwordDefault, $namaFoto) {
                $stafBaru = Staf::create([
                    'nama_lengkap'         => $data['nama_lengkap'],
                    'tanggal_lahir'        => $data['tanggal_lahir'],
                    'no_hp_staf'           => $data['no_hp_staf'],
                    'alamat'               => $data['alamat'],
                    'spesialisasi'         => trim($data['spesialisasi']),
                    'foto'                 => $namaFoto,
                    'status'               => $data['status'],
                    'email'                => $data['email'],
                    'password'             => Hash::make($passwordDefault),
                    'must_change_password' => true,
                ]);

                if (!empty($data['roles'])) {
                    $stafBaru->roles()->sync($data['roles']);
                }

                return $stafBaru;
            });
        } catch (\Throwable $e) {
            // Cegah file yatim jika penyimpanan database gagal
            $this->hapusFoto($namaFoto);
            throw $e;
        }
    }

    public function perbaruiStaf(
        int|string $id,
        array $data,
        ?UploadedFile $foto = null,
        int|string|null $editorId = null
    ): array {
        $staf = Staf::findOrFail($id);
        $fotoLama = $staf->foto;
        $fotoBaru = $foto ? $this->simpanFoto($foto) : null;
        $hapusWarningSesi = false;

        try {
            DB::transaction(function () use ($staf, $data, $fotoBaru, $editorId, &$hapusWarningSesi) {
                if ($fotoBaru !== null) {
                    $staf->foto = $fotoBaru;
                }

                $staf->nama_lengkap  = $data['nama_lengkap'];
                $staf->tanggal_lahir = $data['tanggal_lahir'];
                $staf->no_hp_staf    = $data['no_hp_staf'];
                $staf->alamat        = $data['alamat'];
                $staf->spesialisasi  = trim($data['spesialisasi']);
                $staf->status        = $data['status'];
                $staf->email         = $data['email'];

                if (!empty($data['password'])) {
                    $staf->password = Hash::make($data['password']);
                    $hapusWarningSesi = $editorId !== null && (string) $staf->id_staf === (string) $editorId;
                    if ($hapusWarningSesi) {
                        $staf->must_change_password = false;
                    }
                }

                $staf->save();

                // Pastikan cso/staf/edit.blade.php memiliki checkbox roles[],
                // karena jika field roles tidak terkirim, blok else ini akan melepas semua role.
                if (array_key_exists('roles', $data) && is_array($data['roles'])) {
                    $staf->roles()->sync($data['roles']);
                } else {
                    $staf->roles()->detach();
                }
            });
        } catch (\Throwable $e) {
            $this->hapusFoto($fotoBaru);
            throw $e;
        }

        // Hapus foto lama hanya setelah database berhasil di-commit
        if ($fotoBaru !== null) {
            $this->hapusFoto($fotoLama);
        }

        return [
            'staf'                   => $staf,
            'hapus_warning_password' => $hapusWarningSesi,
        ];
    }

    public function gantiPasswordProfil(Staf $staf, string $passwordLama, string $passwordBaru): void
    {
        $inputPasswordLama = trim($passwordLama);
        $isPasswordLamaValid = false;

        if (!empty($staf->password) && Hash::check($inputPasswordLama, $staf->password)) {
            $isPasswordLamaValid = true;
        } elseif (!empty($staf->must_change_password) && !empty($staf->tanggal_lahir)) {
            try {
                $birthDate = Carbon::parse($staf->tanggal_lahir);
                $birthDateVariations = [
                    $birthDate->format('Y-m-d'),
                    $birthDate->format('Ymd'),
                    $birthDate->format('dmY'),
                    $birthDate->format('d-m-Y'),
                ];

                if (in_array($inputPasswordLama, $birthDateVariations, true)) {
                    $isPasswordLamaValid = true;
                }
            } catch (\Throwable) {
                // Abaikan format tanggal lahir rusak agar jatuh ke error password lama salah
            }
        }

        if (!$isPasswordLamaValid) {
            throw ValidationException::withMessages([
                'password_lama' => 'Password lama yang Anda masukkan salah.',
            ]);
        }

        $staf->password = Hash::make($passwordBaru);
        $staf->must_change_password = false;
        $staf->save();
    }

    private function simpanFoto(UploadedFile $file): string
    {
        $ekstensi = $file->extension() ?: 'jpg';
        $namaFoto = 'staf_' . time() . '_' . Str::random(12) . '.' . $ekstensi;
        $tujuan = public_path('images/staf');

        File::ensureDirectoryExists($tujuan, 0755, true);
        $file->move($tujuan, $namaFoto);

        return $namaFoto;
    }

    private function hapusFoto(?string $namaFile): void
    {
        if (empty($namaFile)) {
            return;
        }

        $path = public_path('images/staf/' . $namaFile);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}