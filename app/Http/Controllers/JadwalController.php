<?php

namespace App\Http\Controllers;

use App\Services\JadwalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function __construct(
        protected JadwalService $jadwalService,
    ) {}

    public function index()
    {
        return view('cso.jadwal', $this->jadwalService->ambilDataIndex());
    }

    public function createReguler()
    {
        return redirect()->route('cso.penjadwalan.index');
    }

    public function storeReguler(Request $request)
    {
        $validated = $request->validate([
            'jenis_kelas'    => 'required|in:Reguler,Trial,Pengganti',
            'id_siswa'       => 'required_if:jenis_kelas,Reguler,Pengganti|nullable|exists:siswa,id_siswa',
            'id_pendaftaran' => 'required_if:jenis_kelas,Trial|nullable|exists:pendaftaran,id_pendaftaran',
            'id_staf'        => 'required|exists:staf,id_staf',
            'id_staf_2'      => 'nullable|exists:staf,id_staf',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'tgl_trial'      => 'required_if:jenis_kelas,Trial,Pengganti|nullable|date',
            'id_kelas'       => 'required|exists:kelas,id_kelas',
            'id_kelas_2'     => 'nullable|exists:kelas,id_kelas',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'nullable|after:jam_mulai',
        ], [
            'id_siswa.required_if'       => 'Silakan pilih siswa aktif terlebih dahulu.',
            'id_pendaftaran.required_if' => 'Silakan pilih calon siswa untuk jadwal trial.',
            'hari.in'                    => 'Hari yang dipilih tidak valid.',
            'id_kelas.exists'            => 'Ruangan studio yang dipilih tidak valid.',
            'id_kelas_2.exists'          => 'Ruangan studio sesi 2 yang dipilih tidak valid.',
            'tgl_trial.required_if'      => 'Tanggal pelaksanaan kelas Trial / Pengganti wajib diisi.',
            'jam_selesai.after'          => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        $pesan = $this->jadwalService->simpanJadwal($validated);

        return redirect()->back()->with('success', $pesan);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'id_staf'     => 'required|exists:staf,id_staf',
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'id_kelas'    => 'required|exists:kelas,id_kelas',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'tgl_trial'   => 'nullable|date',
        ], [
            'id_staf.required'  => 'Pengajar wajib dipilih.',
            'id_staf.exists'    => 'Pengajar yang dipilih tidak valid.',
            'id_kelas.exists'   => 'Ruangan studio yang dipilih tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        $this->jadwalService->perbaruiJadwal($id, $validated);

        return redirect()->route('cso.penjadwalan.index')
            ->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->jadwalService->hapusJadwal($id);

        return redirect()->route('cso.penjadwalan.index')
            ->with('success', 'Jadwal berhasil dihapus!');
    }

    /**
     * Catatan: idealnya dipindah ke PengajarController agar terpisah dari modul CSO.
     */
    public function jadwalPengajar()
    {
        $idStaf = Auth::user()?->id_staf ?? Auth::id();
        $jadwalMengajar = $this->jadwalService->ambilJadwalPengajar($idStaf, false);
        $jadwals = $jadwalMengajar;

        return view('pengajar.jadwal', compact('jadwalMengajar', 'jadwals'));
    }

    /**
     * Catatan: idealnya dipindah ke PengajarController agar terpisah dari modul CSO.
     */
    public function presensiJurnalPengajar()
    {
        $idStaf = Auth::user()?->id_staf ?? Auth::id();
        $jadwalMengajar = $this->jadwalService->ambilJadwalPengajar($idStaf, true);
        $jadwals = $jadwalMengajar;

        return view('pengajar.presensi', compact('jadwalMengajar', 'jadwals'));
    }
}