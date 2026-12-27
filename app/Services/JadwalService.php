<?php

namespace App\Services;

use App\Models\Instrumen;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use App\Models\Staf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class JadwalService
{
    public function ambilDataIndex(): array
    {
        $jadwals = Jadwal::with(['siswa.instrumen', 'pendaftaran.instrumen1', 'pendaftaran.instrumen2', 'staf', 'kelas', 'instrumen'])
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $siswas = Siswa::with(['instrumen', 'pendaftaran'])
            ->whereRaw('LOWER(TRIM(status_keaktifan)) = ?', ['aktif'])
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $pendaftarans = Pendaftaran::with(['instrumen1', 'instrumen2'])
            ->whereIn('status_pendaftaran', ['Pending', 'Trial', 'Menunggu Jadwal', 'Terjadwal Trial'])
            ->orderByDesc('id_pendaftaran')
            ->get();

        $pengajars = Staf::aktif()
            ->pengajar()
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        $instrumens = Instrumen::orderBy('nama_instrumen', 'asc')->get();

        return [
            'jadwals'      => $jadwals,
            'jadwalLes'    => $jadwals,
            'siswas'       => $siswas,
            'siswaList'    => $siswas,
            'pendaftarans' => $pendaftarans,
            'trialList'    => $pendaftarans,
            'pengajars'    => $pengajars,
            'pengajarList' => $pengajars,
            'kelas'        => $kelas,
            'kelasList'    => $kelas,
            'instrumens'   => $instrumens,
        ];
    }

    public function simpanJadwal(array $data): string
    {
        $jenis    = $data['jenis_kelas'];
        $jamMulai = Carbon::parse($data['jam_mulai']);

        // Default sementara bila jam_selesai tidak dikirim form: 30 menit Trial / 60 menit lainnya
        $jamSelesai = !empty($data['jam_selesai'])
            ? Carbon::parse($data['jam_selesai'])
            : $jamMulai->copy()->addMinutes($jenis === 'Trial' ? 30 : 60);

        DB::transaction(function () use ($data, $jenis, $jamMulai, $jamSelesai) {
            $idInstrumen1 = null;
            $idInstrumen2 = null;

            if ($jenis === 'Trial' && !empty($data['id_pendaftaran'])) {
                $pendaftaran  = Pendaftaran::findOrFail($data['id_pendaftaran']);
                $idInstrumen1 = $pendaftaran->id_instrumen_1 ?? null;
                $idInstrumen2 = $pendaftaran->id_instrumen_2 ?? null;
            } elseif (!empty($data['id_siswa'])) {
                $siswa        = Siswa::findOrFail($data['id_siswa']);
                $idInstrumen1 = $siswa->id_instrumen ?? null;
            }

            Jadwal::create([
                'jenis_kelas'    => $jenis,
                'id_siswa'       => $jenis === 'Trial' ? null : ($data['id_siswa'] ?? null),
                'id_pendaftaran' => $jenis === 'Trial' ? ($data['id_pendaftaran'] ?? null) : null,
                'id_staf'        => $data['id_staf'],
                'id_kelas'       => $data['id_kelas'],
                'id_instrumen'   => $idInstrumen1,
                'hari'           => $data['hari'],
                'tgl_trial'      => $jenis === 'Reguler' ? null : ($data['tgl_trial'] ?? null),
                'jam_mulai'      => $jamMulai->format('H:i:s'),
                'jam_selesai'    => $jamSelesai->format('H:i:s'),
            ]);

            if ($jenis === 'Trial' && !empty($data['id_staf_2'])) {
                $mulaiSesi2   = $jamSelesai->copy();
                $selesaiSesi2 = $mulaiSesi2->copy()->addMinutes(30);

                Jadwal::create([
                    'jenis_kelas'    => 'Trial',
                    'id_siswa'       => null,
                    'id_pendaftaran' => $data['id_pendaftaran'] ?? null,
                    'id_staf'        => $data['id_staf_2'],
                    'id_kelas'       => !empty($data['id_kelas_2']) ? $data['id_kelas_2'] : $data['id_kelas'],
                    'id_instrumen'   => $idInstrumen2 ?? $idInstrumen1,
                    'hari'           => $data['hari'],
                    'tgl_trial'      => $data['tgl_trial'] ?? null,
                    'jam_mulai'      => $mulaiSesi2->format('H:i:s'),
                    'jam_selesai'    => $selesaiSesi2->format('H:i:s'),
                ]);
            }

            if ($jenis === 'Trial' && !empty($data['id_pendaftaran'])) {
                Pendaftaran::where('id_pendaftaran', $data['id_pendaftaran'])
                    ->update(['status_pendaftaran' => 'Terjadwal Trial']);
            }
        });

        return 'Jadwal ' . $jenis . ' berhasil disimpan!';
    }

    public function perbaruiJadwal(int|string $id, array $data): Jadwal
    {
        $jadwal = Jadwal::findOrFail($id);

        $jadwal->update([
            'id_staf'     => $data['id_staf'],
            'hari'        => $data['hari'],
            'id_kelas'    => $data['id_kelas'],
            'jam_mulai'   => Carbon::parse($data['jam_mulai'])->format('H:i:s'),
            'jam_selesai' => Carbon::parse($data['jam_selesai'])->format('H:i:s'),
            'tgl_trial'   => $data['tgl_trial'] ?? $jadwal->tgl_trial,
        ]);

        return $jadwal;
    }

    public function hapusJadwal(int|string $id): void
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();
    }

    /**
     * Parameter $denganPresensi dipertahankan agar cocok dengan JadwalController.
     * Eager load relasi presensi sengaja belum ditambahkan sebelum nama relasinya di Jadwal.php dicek.
     */
    public function ambilJadwalPengajar(int|string $idStaf, bool $denganPresensi = false): Collection
    {
        $today = Carbon::now()->toDateString();

        return Jadwal::with(['siswa.instrumen', 'pendaftaran.instrumen1', 'pendaftaran.instrumen2', 'kelas', 'instrumen'])
            ->where('id_staf', $idStaf)
            ->where(function ($query) use ($today) {
                $query->where('jenis_kelas', 'Reguler')
                    ->orWhereNull('jenis_kelas')
                    ->orWhere(function ($qKhusus) use ($today) {
                        $qKhusus->whereIn('jenis_kelas', ['Trial', 'Pengganti'])
                            ->whereDate('tgl_trial', '>=', $today);
                    });
            })
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
            ->orderBy('jam_mulai', 'asc')
            ->get();
    }
}