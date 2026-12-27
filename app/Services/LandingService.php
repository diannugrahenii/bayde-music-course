<?php

namespace App\Services;

use App\Models\Instrumen;
use App\Models\ProjectVideo;
use App\Models\Staf;

class LandingService
{
    public function ambilDataLanding(): array
    {
        $instrumens = Instrumen::orderBy('nama_instrumen', 'asc')->get();

        $projectVideos = ProjectVideo::with(['siswa:id_siswa,nama_lengkap'])
            ->whereNotNull('link_video')
            ->where('link_video', '!=', '')
            ->orderByDesc('id_project')
            ->take(3)
            ->get()
            ->each(function (ProjectVideo $video) {
                // Pertahankan properti nama_siswa agar kompatibel dengan siswa/landing.blade.php
                $video->setAttribute('nama_siswa', $video->siswa?->nama_lengkap);
            });

        return compact('instrumens', 'projectVideos');
    }

    public function ambilDataTentang(): array
    {
        $instrumens = Instrumen::orderBy('nama_instrumen', 'asc')->get();

        $pengajars = Staf::where('status', 'Aktif')
            ->whereNotNull('spesialisasi')
            ->where('spesialisasi', '!=', '')
            ->orderBy('nama_lengkap', 'asc')
            ->get()
            ->each(function (Staf $staf) {
                // Cegah kolom sensitif ikut terserialisasi ke JSON/array
                // Jika kolom foto di DB sudah pasti (mis. 'foto'), idealnya ganti ->get() dengan select kolom publik saja
                $staf->makeHidden(['password', 'email', 'no_hp_staf', 'alamat', 'tanggal_lahir']);
            });

        return compact('instrumens', 'pengajars');
    }
}