<?php

namespace App\Http\Controllers;

use App\Services\PengajarService;
use App\Services\PresensiService;
use App\Services\ProjectVideoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajarController extends Controller
{
    public function __construct(
        protected PengajarService $pengajarService,
        protected PresensiService $presensiService,
        protected ProjectVideoService $projectVideoService,
    ) {}

    private function resolveIdStaf(): int|string|null
    {
        $pengajar = Auth::user();

        return $pengajar?->id_staf ?? session('staf_id') ?? Auth::id();
    }

    // ==========================================
    // 1. DASHBOARD & DAFTAR SISWA PENGAJAR
    // ==========================================

    public function daftarSiswa()
    {
        $pengajar  = Auth::user();
        $siswaList = $this->pengajarService->ambilSiswaPengajar($this->resolveIdStaf());

        return view('pengajar.siswa', compact('siswaList', 'pengajar'));
    }

    public function dashboard()
    {
        $pengajar = Auth::user();
        $data     = $this->pengajarService->ambilDataDashboard($this->resolveIdStaf());

        if (!array_key_exists('pertemuanBerikutnyaMap', $data)) {
            $tanggalHariIni = \Carbon\Carbon::today()->toDateString();
            $jadwalAktifList = collect($data['jadwals'] ?? [])->filter(function ($item) use ($tanggalHariIni) {
                $jenis = $item->jenis_kelas ?? 'Reguler';
                if ($jenis === 'Trial') {
                    return !empty($item->tgl_trial) && \Carbon\Carbon::parse($item->tgl_trial)->toDateString() >= $tanggalHariIni;
                }

                return true;
            });

            $jadwalEloquent = new \Illuminate\Database\Eloquent\Collection($jadwalAktifList->values()->all());
            $data['pertemuanBerikutnyaMap'] = $this->pengajarService->hitungPertemuanBerikutnya($jadwalEloquent);
        }

        return view('pengajar.dashboard', array_merge(compact('pengajar'), $data));
    }

    // ==========================================
    // 2. PRESENSI & DAILY REPORT
    // ==========================================

    public function storeReport(Request $request)
    {
        $validated = $request->validate([
            'id_jadwal'               => 'required|exists:jadwal,id_jadwal',
            'id_siswa'                => 'nullable|exists:siswa,id_siswa',
            'status_kehadiran_siswa'  => 'required|in:Hadir,Izin,Alpha',
            'materi_lagu'             => 'required_if:status_kehadiran_siswa,Hadir|nullable|string|max:150',
            'catatan_progres_belajar' => 'required_if:status_kehadiran_siswa,Hadir|nullable|string',
            'alasan_izin'             => 'required_if:status_kehadiran_siswa,Izin|nullable|string',
            'foto_presensi'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'materi_lagu.required_if'             => 'Materi/lagu wajib diisi jika siswa hadir.',
            'catatan_progres_belajar.required_if' => 'Catatan perkembangan wajib diisi jika siswa hadir.',
            'alasan_izin.required_if'             => 'Alasan izin wajib diisi jika siswa berstatus Izin.',
            'foto_presensi.image'                 => 'File dokumentasi harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_presensi.mimes'                 => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_presensi.max'                   => 'Ukuran foto dokumentasi maksimal 3MB.',
        ]);

        $pesanSukses = $this->presensiService->simpanReport(
            $this->resolveIdStaf(),
            $validated,
            $request->file('foto_presensi')
        );

        return redirect()->back()->with('success', $pesanSukses);
    }

    public function updateReport(Request $request, $id)
    {
        $validated = $request->validate([
            'status_kehadiran_siswa'  => 'required|in:Hadir,Izin,Alpha',
            'materi_lagu'             => 'nullable|string|max:150',
            'catatan_progres_belajar' => 'required|string',
            'foto_presensi'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'catatan_progres_belajar.required' => 'Catatan perkembangan wajib diisi.',
            'foto_presensi.image'              => 'File dokumentasi harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_presensi.mimes'              => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_presensi.max'                => 'Ukuran foto dokumentasi maksimal 3MB.',
        ]);

        $this->presensiService->perbaruiReport(
            $this->resolveIdStaf(),
            $id,
            $validated,
            $request->file('foto_presensi')
        );

        return redirect()->back()->with('success', 'Riwayat pembelajaran berhasil diperbarui!');
    }

    // ==========================================
    // 3. PROJECT VIDEO (TIM UMUM & DRUM)
    // ==========================================

    public function projectVideo()
    {
        $staf = Auth::user();

        if (!$this->projectVideoService->punyaAksesProject($staf)) {
            return redirect()->route('pengajar.dashboard')
                ->with('error', 'Anda tidak memiliki hak akses ke menu Project Video.');
        }

        return view('pengajar.project', $this->projectVideoService->ambilDataProjectTim($staf));
    }

    public function storeProjectVideo(Request $request)
    {
        return $this->ajukanProject($request);
    }

    public function updateProjectVideo(Request $request, $id)
    {
        $validated = $request->validate([
            'status_project' => 'required|string|max:50',
            'link_video'     => 'nullable|url',
            'id_staf_drum'   => 'nullable|exists:staf,id_staf',
        ], [
            'link_video.url' => 'Format link video harus berupa URL yang valid (contoh: https://youtube.com/...).',
        ]);

        $this->projectVideoService->perbaruiProject($id, $validated);

        return redirect()->back()->with('success', 'Status, tim, & Link Project Video berhasil diperbarui!');
    }

    public function ajukanProject(Request $request)
    {
        $validated = $request->validate([
            'id_siswa'     => 'required|exists:siswa,id_siswa',
            'judul_lagu'   => 'required|string|max:255',
            'id_staf_drum' => 'nullable|exists:staf,id_staf',
        ], [
            'id_siswa.required'   => 'Siswa wajib dipilih.',
            'judul_lagu.required' => 'Judul lagu wajib diisi.',
        ]);

        $this->projectVideoService->ajukanProject($this->resolveIdStaf(), $validated);

        return back()->with('success', 'Penawaran project video berhasil dikirim ke siswa!');
    }
}
