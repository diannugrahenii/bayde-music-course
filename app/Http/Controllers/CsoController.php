<?php

namespace App\Http\Controllers;

use App\Services\MasterDataService;
use App\Services\StafDashboardService;
use App\Services\StafManagementService;
use App\Services\StafPasswordService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CsoController extends Controller
{
    public function __construct(
        protected StafDashboardService $dashboardService,
        protected StafManagementService $managementService,
        protected StafPasswordService $stafPasswordService,
        protected MasterDataService $masterDataService,
    ) {}

    // ==========================================
    // 1. DASHBOARD & OPERASIONAL CSO
    // ==========================================

    public function csoDashboard()
    {
        return view('cso.dashboard', $this->dashboardService->ambilDataCsoDashboard());
    }

    public function indexCso()
    {
        return view('cso.project', $this->dashboardService->ambilDataProjectCso());
    }

    public function tandaiPendaftaranCourseBaruSelesai($id)
    {
        $this->dashboardService->tandaiCourseBaruSelesai($id);

        return back()->with('success', 'Status pendaftaran course baru telah diperbarui.');
    }

    /**
     * @deprecated Pertahankan sementara jika masih ada route lama yang memanggil method ini.
     */
    public function tandaiGantiInstrumenSelesai($id)
    {
        return $this->tandaiPendaftaranCourseBaruSelesai($id);
    }

    public function resetPasswordStaf($idStaf)
    {
        $hasil = $this->stafPasswordService->resetKeTanggalLahir($idStaf);

        return back()->with(
            'success',
            'Password ' . $hasil['staf']->nama_lengkap . ' berhasil direset ke tanggal lahir (' . $hasil['password_default'] . '). Staf akan diminta mengganti password saat login.'
        );
    }

    // ==========================================
    // 2. MANAJEMEN STAF & PROFIL
    // ==========================================

    public function index()
    {
        return view('cso.staf', $this->managementService->ambilDataIndex());
    }

    public function create()
    {
        return view('cso.staf.create', $this->managementService->ambilDataCreate());
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->stafRules(), $this->stafMessages());

        $stafBaru = $this->managementService->simpanStaf($validated, $request->file('foto'));

        return redirect()->route('cso.staf')
            ->with('success', 'Staf baru "' . $stafBaru->nama_lengkap . '" berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = $this->managementService->ambilDataEdit($id);

        if (is_array($data)) {
            return view('cso.staf.edit', $data);
        }

        return view('cso.staf.edit', ['staf' => $data]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->stafRules($id), $this->stafMessages());

        $editorId = Auth::user()?->id_staf ?? Auth::id();
        $hasil = $this->managementService->perbaruiStaf(
            $id,
            $validated,
            $request->file('foto'),
            $editorId
        );

        if (!empty($hasil['hapus_warning_password'])) {
            session()->forget('warning_password');
        }

        return redirect()->route('cso.staf')
            ->with('success', 'Data staf berhasil diperbarui.');
    }

    public function profil()
    {
        $staf = Auth::user();

        return view('profil', compact('staf'));
    }

    public function updateProfil(Request $request)
    {
        $staf = Auth::user();
        abort_if(!$staf, 401);

        $validated = $request->validate([
            'password_lama' => 'required|string',
            'password'      => 'required|string|min:6|confirmed|different:password_lama',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password.required'      => 'Password baru wajib diisi.',
            'password.min'           => 'Password baru minimal 6 karakter.',
            'password.confirmed'     => 'Konfirmasi password baru tidak cocok.',
            'password.different'     => 'Password baru tidak boleh sama dengan password lama.',
        ]);

        $this->managementService->gantiPasswordProfil(
            $staf,
            $validated['password_lama'],
            $validated['password']
        );

        session()->forget('warning_password');

        return back()->with('success', 'Password Anda berhasil diperbarui!');
    }

    // ==========================================
    // 3. MENU DATA MASTER & PENGAJAR
    // ==========================================

    public function instrumenIndex()
    {
        $instrumens = $this->masterDataService->semuaInstrumen();

        return view('cso.instrumen', compact('instrumens'));
    }

    public function storeInstrumen(Request $request)
    {
        $validated = $request->validate($this->instrumenRules(), $this->instrumenMessages());

        $this->masterDataService->simpanInstrumen($validated);

        return redirect()->route('cso.instrumen.index')
            ->with('success', 'Instrumen baru berhasil ditambahkan!');
    }

    public function updateInstrumen(Request $request, $id)
    {
        $validated = $request->validate($this->instrumenRules($id), $this->instrumenMessages());

        $this->masterDataService->perbaruiInstrumen($id, $validated);

        return redirect()->route('cso.instrumen.index')
            ->with('success', 'Nama instrumen berhasil diperbarui!');
    }

    public function destroyInstrumen($id)
    {
        try {
            $this->masterDataService->hapusInstrumen($id);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()->route('cso.instrumen.index')
                    ->withErrors(['hapus' => 'Instrumen tidak bisa dihapus karena masih digunakan oleh data siswa, pendaftaran, atau jadwal.']);
            }

            throw $e;
        }

        return redirect()->route('cso.instrumen.index')
            ->with('success', 'Data instrumen berhasil dihapus!');
    }

    public function kelasIndex()
    {
        $kelas = $this->masterDataService->semuaKelas();

        return view('cso.kelas', compact('kelas'));
    }

    public function storeKelas(Request $request)
    {
        $validated = $request->validate($this->kelasRules(), $this->kelasMessages());

        $this->masterDataService->simpanKelas($validated);

        return redirect()->route('cso.kelas.index')
            ->with('success', 'Data kelas baru berhasil ditambahkan!');
    }

    public function updateKelas(Request $request, $id)
    {
        $validated = $request->validate($this->kelasRules($id), $this->kelasMessages());

        $this->masterDataService->perbaruiKelas($id, $validated);

        return redirect()->route('cso.kelas.index')
            ->with('success', 'Nama kelas berhasil diperbarui!');
    }

    public function destroyKelas($id)
    {
        try {
            $this->masterDataService->hapusKelas($id);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()->route('cso.kelas.index')
                    ->withErrors(['hapus' => 'Kelas/studio tidak bisa dihapus karena masih digunakan oleh jadwal aktif.']);
            }

            throw $e;
        }

        return redirect()->route('cso.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus!');
    }

    public function siswaPengajar()
    {
        $staf = Auth::user();
        abort_if(!$staf, 401);

        $siswaAmpuan = $this->dashboardService->ambilSiswaPengajar($staf);

        return view('pengajar.siswa', compact('siswaAmpuan'));
    }

    // ==========================================
    // HELPER VALIDASI INTERNAL
    // ==========================================

    private function stafRules(int|string|null $ignoreId = null): array
    {
        $emailRule = Rule::unique('staf', 'email');
        if ($ignoreId !== null) {
            $emailRule->ignore($ignoreId, 'id_staf');
        }

        $rules = [
            'nama_lengkap'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'no_hp_staf'    => 'required|string|max:15',
            'alamat'        => 'required|string',
            'spesialisasi'  => 'required|string|max:100',
            'roles'         => 'nullable|array',
            'roles.*'       => 'exists:role,id_role',
            'status'        => 'required|in:Aktif,Nonaktif',
            'email'         => ['required', 'email', 'max:100', $emailRule],
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];

        if ($ignoreId !== null) {
            $rules['password'] = 'nullable|string|min:6';
        }

        return $rules;
    }

    private function stafMessages(): array
    {
        return [
            'nama_lengkap.required'  => 'Nama lengkap staf wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'no_hp_staf.required'    => 'Nomor HP staf wajib diisi.',
            'alamat.required'        => 'Alamat wajib diisi.',
            'spesialisasi.required'  => 'Spesialisasi staf wajib diisi.',
            'status.in'              => 'Status staf tidak valid.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Email ini sudah terdaftar oleh staf lain.',
            'password.min'           => 'Password minimal 6 karakter.',
            'roles.*.exists'         => 'Role yang dipilih tidak valid.',
            'foto.image'             => 'File harus berupa gambar.',
            'foto.mimes'             => 'Format foto harus JPEG, PNG, JPG, atau WEBP.',
            'foto.max'               => 'Ukuran foto maksimal 2MB.',
        ];
    }

    private function instrumenRules(int|string|null $ignoreId = null): array
    {
        $uniqueRule = Rule::unique('instrumen', 'nama_instrumen');
        if ($ignoreId !== null) {
            $uniqueRule->ignore($ignoreId, 'id_instrumen');
        }

        return [
            'nama_instrumen' => ['required', 'string', 'max:100', $uniqueRule],
        ];
    }

    private function instrumenMessages(): array
    {
        return [
            'nama_instrumen.required' => 'Nama instrumen wajib diisi.',
            'nama_instrumen.unique'   => 'Nama instrumen ini sudah terdaftar.',
        ];
    }

    private function kelasRules(int|string|null $ignoreId = null): array
    {
        $uniqueRule = Rule::unique('kelas', 'nama_kelas');
        if ($ignoreId !== null) {
            $uniqueRule->ignore($ignoreId, 'id_kelas');
        }

        return [
            'nama_kelas' => ['required', 'string', 'max:100', $uniqueRule],
        ];
    }

    private function kelasMessages(): array
    {
        return [
            'nama_kelas.required' => 'Nama kelas/studio wajib diisi.',
            'nama_kelas.unique'   => 'Nama kelas ini sudah terdaftar.',
        ];
    }
}