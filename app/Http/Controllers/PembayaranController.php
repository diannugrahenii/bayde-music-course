<?php

namespace App\Http\Controllers;

use App\Services\PembayaranService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function __construct(
        protected PembayaranService $pembayaranService,
    ) {}

    public function index()
    {
        return view('cso.pembayaran', $this->pembayaranService->ambilDataIndex());
    }

    public function storeTarif(Request $request)
    {
        $validated = $request->validate($this->tarifRules(), $this->tarifMessages());

        $this->pembayaranService->simpanTarif($validated);

        return redirect()->route('cso.pembayaran.index')
            ->with('success', 'Master jenis & nominal pembayaran berhasil ditambahkan!');
    }

    public function updateTarif(Request $request, $id)
    {
        $validated = $request->validate($this->tarifRules($id), $this->tarifMessages());

        $this->pembayaranService->perbaruiTarif($id, $validated);

        return redirect()->route('cso.pembayaran.index')
            ->with('success', 'Nominal pembayaran berhasil diperbarui!');
    }

    public function destroyTarif($id)
    {
        try {
            $this->pembayaranService->hapusTarif($id);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()->route('cso.pembayaran.index')
                    ->withErrors(['hapus' => 'Tarif pembayaran tidak bisa dihapus karena masih terkait dengan data lain.']);
            }

            throw $e;
        }

        return redirect()->route('cso.pembayaran.index')
            ->with('success', 'Jenis pembayaran berhasil dihapus!');
    }

    public function store(Request $request)
    {
       $validated = $request->validate([
            'id_siswa'          => 'required',
            'jenis_pembayaran'  => ['required', Rule::in(PembayaranService::JENIS_PEMBAYARAN)],
            'nominal'           => 'required|numeric|min:1',
            'pakai_diskon'      => 'nullable|boolean',
            'nominal_diskon'    => 'nullable|numeric|min:0',
            'keterangan_diskon' => 'required_if:pakai_diskon,1|nullable|string|max:150',
            'tgl_bayar'         => 'required|date',
            'metode_pembayaran' => ['required', Rule::in(PembayaranService::METODE_PEMBAYARAN)],
            'bukti_pembayaran'  => 'required_unless:metode_pembayaran,Cash|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'id_project'        => 'nullable|exists:project_video,id_project',
        ], [
            'jenis_pembayaran.in'              => 'Jenis pembayaran harus berupa Pendaftaran, SPP Bulanan, Project Video, atau Konser.',
            'bukti_pembayaran.required_unless' => 'Bukti pembayaran wajib diunggah untuk metode Transfer atau QRIS.',
            'bukti_pembayaran.mimes'           => 'Format bukti pembayaran harus JPG, PNG, WEBP, atau PDF.',
            'bukti_pembayaran.max'             => 'Ukuran file bukti pembayaran maksimal 5MB.',
            'id_project.exists'                => 'Data project video tidak ditemukan.',
        ]);

        $this->pembayaranService->simpanPembayaran($validated, $request->file('bukti_pembayaran'));

        return redirect()->route('cso.pembayaran.index')
            ->with('success', 'Pembayaran berhasil disimpan!');
    }

    public function lunasProjectVideo(Request $request, $id)
    {
        $validated = $request->validate([
            'nominal'           => 'required|numeric|min:1',
            'metode_pembayaran' => ['nullable', Rule::in(PembayaranService::METODE_PEMBAYARAN)],
        ]);

        $this->pembayaranService->lunasiProjectVideo($id, $validated);

        return redirect()->back()
            ->with('success', 'Pembayaran Project Video berhasil dicatat dan status project telah Selesai!');
    }

    private function tarifRules(int|string|null $ignoreId = null): array
    {
        $uniqueRule = Rule::unique('tarif_pembayaran', 'jenis_pembayaran');
        if ($ignoreId !== null) {
            $uniqueRule->ignore($ignoreId, 'id_tarif');
        }

        return [
            'jenis_pembayaran' => ['required', Rule::in(PembayaranService::JENIS_PEMBAYARAN), $uniqueRule],
            'nominal'          => 'required|integer|min:0',
        ];
    }

    private function tarifMessages(): array
    {
        return [
            'jenis_pembayaran.in'     => 'Jenis pembayaran harus berupa Pendaftaran, SPP Bulanan, Project Video, atau Konser.',
            'jenis_pembayaran.unique' => 'Jenis pembayaran tersebut sudah ada.',
            'nominal.min'             => 'Nominal tidak boleh kurang dari 0.',
        ];
    }
}