<?php

namespace App\Services;

use App\Models\Instrumen;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Collection;

class MasterDataService
{
    public function semuaInstrumen(): Collection
    {
        return Instrumen::urutNama()->get();
    }

    public function simpanInstrumen(array $data): Instrumen
    {
        return Instrumen::create([
            'nama_instrumen' => trim($data['nama_instrumen']),
        ]);
    }

    public function perbaruiInstrumen(int|string $id, array $data): Instrumen
    {
        $instrumen = Instrumen::findOrFail($id);
        $instrumen->update([
            'nama_instrumen' => trim($data['nama_instrumen']),
        ]);

        return $instrumen;
    }

    public function hapusInstrumen(int|string $id): void
    {
        Instrumen::findOrFail($id)->delete();
    }

    public function semuaKelas(): Collection
    {
        return Kelas::urutNama()->get();
    }

    public function simpanKelas(array $data): Kelas
    {
        return Kelas::create([
            'nama_kelas' => trim($data['nama_kelas']),
        ]);
    }

    public function perbaruiKelas(int|string $id, array $data): Kelas
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->update([
            'nama_kelas' => trim($data['nama_kelas']),
        ]);

        return $kelas;
    }

    public function hapusKelas(int|string $id): void
    {
        Kelas::findOrFail($id)->delete();
    }
}