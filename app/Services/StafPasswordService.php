<?php

namespace App\Services;

use App\Models\Staf;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StafPasswordService
{
    public function resetKeTanggalLahir(int|string $idStaf): array
    {
        $staf = Staf::findOrFail($idStaf);

        if (empty($staf->tanggal_lahir)) {
            throw ValidationException::withMessages([
                'reset_password' => 'Tanggal lahir ' . $staf->nama_lengkap . ' belum diisi. Lengkapi di menu Edit terlebih dahulu.',
            ]);
        }

        try {
            $passwordDefault = Staf::formatPasswordDefault($staf->tanggal_lahir);
        } catch (\Throwable) {
            throw ValidationException::withMessages([
                'reset_password' => 'Format tanggal lahir ' . $staf->nama_lengkap . ' tidak valid. Perbaiki di menu Edit terlebih dahulu.',
            ]);
        }

        $staf->password             = Hash::make($passwordDefault);
        $staf->must_change_password = true;
        $staf->save();

        return [
            'staf'             => $staf,
            'password_default' => $passwordDefault,
        ];
    }
}