<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Services\SiswaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class SiswaController extends Controller
{
    public function __construct(
        protected SiswaService $siswaService,
    ) {}

    // ==========================================
    // 1. MODUL CSO (MANAJEMEN SISWA & COURSE BARU)
    // ==========================================

    public function index()
    {
        return view('cso.siswa', $this->siswaService->ambilDataIndexCso());
    }

    public function setujuiCourseBaru(Request $request, $id)
    {
        $validated = $request->validate([
            'id_staf'     => ['required', 'exists:staf,id_staf'],
            'id_kelas'    => ['required', 'exists:kelas,id_kelas'],
            'hari'        => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'jenis_kelas' => ['nullable', 'in:Reguler,Trial'],
            'catatan_cso' => ['nullable', 'string', 'max:255'],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $this->siswaService->setujuiCourseBaru($id, $validated);

        return back()->with('success', 'Course baru disetujui dan jadwal terpisah berhasil dibuat. Instrumen utama siswa tidak berubah.');
    }

    public function tolakCourseBaru(Request $request, $id)
    {
        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:255'],
        ], [
            'alasan_penolakan.required' => 'Catatan/alasan penolakan wajib diisi.',
        ]);

        $this->siswaService->tolakCourseBaru($id, $validated['alasan_penolakan']);

        return back()->with('success', 'Pengajuan course baru telah ditolak dengan catatan.');
    }

    public function resetPassword($id)
    {
        $hasil = $this->siswaService->resetPasswordSiswa($id);
        $siswa = $hasil['siswa'];

        return back()
            ->with('success', 'Password siswa ' . $siswa->nama_lengkap . ' berhasil direset!')
            ->with('password_siswa_baru', $hasil['password_baru'])
            ->with('reset_password_result', [
                'nama'      => $siswa->nama_lengkap,
                'no_hp'     => $siswa->no_hp_siswa,
                'kode_baru' => $hasil['password_baru'],
            ]);
    }

    public function updateInstrumen(Request $request, $id)
    {
        $validated = $request->validate([
            'id_instrumen' => 'required|exists:instrumen,id_instrumen',
        ]);

        $this->siswaService->perbaruiInstrumen($id, $validated['id_instrumen']);

        return redirect()->back()->with('success', 'Instrumen siswa berhasil diperbarui!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status_keaktifan' => 'required|in:Calon Siswa,Aktif,Cuti,Nonaktif',
        ]);

        $this->siswaService->perbaruiStatus($id, $validated['status_keaktifan']);

        return redirect()->back()->with('success', 'Status keaktifan siswa berhasil diperbarui!');
    }

    // ==========================================
    // 2. MODUL PENGAJAR
    //    (Catatan: idealnya dipindah ke PengajarController)
    // ==========================================

    public function indexPengajar()
    {
        $pengajar = Auth::user();
        $idStaf   = $pengajar?->id_staf ?? session('staf_id') ?? Auth::id();
        $siswaList = $this->siswaService->ambilSiswaPengajar($idStaf);

        return view('pengajar.siswa', compact('siswaList', 'pengajar'));
    }

    // ==========================================
    // 3. PORTAL SISWA
    //    (Catatan: idealnya dipindah ke SiswaPortalController)
    // ==========================================

    public function dashboard(Request $request)
    {
        $siswa = $this->resolveSiswaSession($request, true);
        if ($siswa instanceof RedirectResponse) {
            return $siswa;
        }

        $data = $this->siswaService->ambilDataDashboard(
            $siswa,
            session('siswa_wajib_ganti_password', []),
            (bool) session('siswa_login_password_lama_' . $siswa->id_siswa, false)
        );

        return view('siswa.dashboard', $data);
    }

    public function gantiPassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
            'password.min'              => 'Password baru minimal 6 karakter.',
        ]);

        $siswaId = session('siswa_id') ?? session('id_siswa');
        $siswa = $siswaId ? Siswa::find($siswaId) : null;

        if (!$siswa) {
            return redirect()->route('siswa.login')
                ->withErrors(['login' => 'Sesi siswa berakhir, silakan login kembali.']);
        }

        $this->siswaService->gantiPasswordSiswa(
            $siswa,
            $validated['current_password'],
            $validated['password'],
            'current_password',
            'password',
            'gantiPassword',
            true
        );

        $this->bersihkanFlagGantiPassword($siswa->id_siswa);

        return back()->with('success', 'Password akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $siswa = $this->resolveSiswaSession($request, true);
        if ($siswa instanceof RedirectResponse) {
            return $siswa;
        }

        $validated = $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_lama.required'  => 'Password lama wajib diisi.',
            'password_baru.required'  => 'Password baru wajib diisi.',
            'password_baru.min'       => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $this->siswaService->gantiPasswordSiswa(
            $siswa,
            $validated['password_lama'],
            $validated['password_baru'],
            'password_lama',
            'password_baru',
            null,
            false
        );

        $this->bersihkanFlagGantiPassword($siswa->id_siswa);

        return back()->with('success', 'Password akun berhasil diperbarui!');
    }

    public function konfirmasiProject(Request $request)
    {
        $siswa = $this->resolveSiswaSession($request, true);
        if ($siswa instanceof RedirectResponse) {
            return $siswa;
        }

        $validated = $request->validate([
            'id_project'   => 'required|exists:project_video,id_project',
            'persetujuan'  => 'required|in:Setuju,Tidak',
            'setuju_biaya' => 'required_if:persetujuan,Setuju',
        ], [
            'setuju_biaya.required_if' => 'Anda harus mencentang persetujuan biaya untuk mengikuti project video.',
        ]);

        $pesan = $this->siswaService->konfirmasiProject($siswa, $validated['id_project'], $validated['persetujuan']);

        return back()->with('success', $pesan);
    }

    public function daftarCourseBaru(Request $request)
    {
        $siswa = $this->resolveSiswaSession($request, true);
        if ($siswa instanceof RedirectResponse) {
            return $siswa;
        }

        $validated = $request->validate([
            'id_instrumen' => 'required|exists:instrumen,id_instrumen',
            'catatan'      => 'nullable|string|max:255',
        ], [
            'id_instrumen.required' => 'Silakan pilih instrumen course baru yang diinginkan.',
            'id_instrumen.exists'   => 'Instrumen yang dipilih tidak valid.',
        ]);

        $instrumenBaru = $this->siswaService->daftarCourseBaru(
            $siswa,
            $validated['id_instrumen'],
            $validated['catatan'] ?? null
        );

        return back()->with('success', 'Pengajuan pendaftaran course baru (' . $instrumenBaru->nama_instrumen . ') berhasil dikirim. Course lama kamu tetap berjalan.');
    }

    /**
     * @deprecated Pertahankan sementara jika route lama masih mengarah ke gantiInstrumen.
     */
    public function gantiInstrumen(Request $request)
    {
        return $this->daftarCourseBaru($request);
    }

    public function ajukanIzin(Request $request)
    {
        $siswa = $this->resolveSiswaSession($request, true);
        if ($siswa instanceof RedirectResponse) {
            return $siswa;
        }

        $validated = $request->validate([
            'id_jadwal'     => 'required|exists:jadwal,id_jadwal',
            'tgl_pertemuan' => 'required|date|after_or_equal:today',
            'alasan_izin'   => 'required|string|max:1000',
            'foto_presensi' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $this->siswaService->ajukanIzin($siswa, $validated, $request->file('foto_presensi'));

        return back()->with('success', 'Pengajuan izin berhasil dikirim. Kuota pertemuan Anda tetap aman.');
    }

    private function resolveSiswaSession(Request $request, bool $loadRelations = false): Siswa|RedirectResponse
    {
        if (!session()->has('siswa_id')) {
            return redirect()->route('siswa.login')
                ->withErrors(['no_hp_siswa' => 'Silakan login terlebih dahulu.']);
        }

        $query = Siswa::query();
        if ($loadRelations) {
            $query->with(['pendaftaran', 'instrumen']);
        }

        $siswa = $query->where('id_siswa', session('siswa_id'))->first();

        if (!$siswa) {
            $request->session()->forget('siswa_id');

            return redirect()->route('siswa.login')
                ->withErrors(['no_hp_siswa' => 'Data siswa tidak ditemukan.']);
        }

        return $siswa;
    }

    private function bersihkanFlagGantiPassword(string $idSiswa): void
    {
        $resetIds = array_values(array_filter(
            session('siswa_wajib_ganti_password', []),
            fn ($id) => (string) $id !== $idSiswa
        ));
        session(['siswa_wajib_ganti_password' => $resetIds]);
        session()->forget('siswa_login_password_lama_' . $idSiswa);
    }
}