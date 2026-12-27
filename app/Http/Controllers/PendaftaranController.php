<?php

namespace App\Http\Controllers;

use App\Services\PendaftaranService;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function __construct(
        protected PendaftaranService $pendaftaranService,
    ) {}

    public function index()
    {
        return view('cso.pendaftaran', $this->pendaftaranService->ambilDataIndex());
    }

    public function create()
    {
        return view('pendaftaran_create', $this->pendaftaranService->ambilDataCreate());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'        => 'required|string|max:100',
            'id_instrumen_1'      => 'required|exists:instrumen,id_instrumen',
            'id_instrumen_2'      => 'nullable|exists:instrumen,id_instrumen|different:id_instrumen_1',
            'instrumens'          => 'nullable|array',
            'instrumens.*'        => 'nullable|exists:instrumen,id_instrumen',
            'nama_panggilan'      => 'required|string|max:50',
            'alamat'              => 'required|string',
            'no_hp_siswa'         => 'required|string|max:20',
            'tempat_lahir'        => 'required|string|max:50',
            'tgl_lahir'           => 'required|date',
            'nama_sekolah'        => 'required|string|max:100',
            'umur'                => 'required|integer|min:1|max:120',
            'nama_orang_tua'      => 'required|string|max:100',
            'pekerjaan_orang_tua' => 'nullable|string|max:100',
        ], [
            'id_instrumen_2.different' => 'Instrumen pilihan ke-2 tidak boleh sama dengan instrumen pertama.',
            'umur.min'                 => 'Umur tidak valid.',
        ]);

        $hasil = $this->pendaftaranService->simpanPendaftaran($validated);

        return redirect()->route('pendaftaran.create')->with([
            'success'            => 'Pendaftaran berhasil dikirim! Nomor pendaftaran Anda: ' . $hasil['id_pendaftaran'],
            'pendaftaran_akun'   => true,
            'nama_siswa'         => $validated['nama_lengkap'],
            'no_hp_login'        => $hasil['no_hp_login'],
            'generated_password' => $hasil['generated_password'],
        ]);
    }

    public function show($id)
    {
        return response()->json($this->pendaftaranService->cariDenganInstrumen($id));
    }

    public function createJadwal($id)
    {
        return view('cso.index', $this->pendaftaranService->ambilDataCreateJadwal($id));
    }

    public function storeJadwalTrial(Request $request, $id)
    {
        $validated = $request->validate([
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'id_staf_1'   => 'required|exists:staf,id_staf',
            'id_staf_2'   => 'nullable|exists:staf,id_staf',
            'id_kelas'    => 'nullable|exists:kelas,id_kelas',
            'tgl_trial'   => 'nullable|date',
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
            'id_staf_1.exists'  => 'Pengajar pertama tidak valid.',
            'id_staf_2.exists'  => 'Pengajar kedua tidak valid.',
        ]);

        $this->pendaftaranService->simpanJadwalTrial($id, $validated);

        return redirect()->route('cso.pendaftaran.index')
            ->with('success', 'Jadwal trial berhasil disimpan!');
    }

    public function konfirmasi(Request $request, $id)
    {
        $validated = $request->validate([
            'id_instrumen_final' => 'required|exists:instrumen,id_instrumen',
        ]);

        $this->pendaftaranService->konfirmasiPendaftaran($id, $validated['id_instrumen_final']);

        return redirect()->route('cso.pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil dikonfirmasi! Data siswa resmi tersimpan ke tabel siswa.');
    }

    public function cekPendaftaranBaru()
    {
        return response()->json([
            'total_pending' => $this->pendaftaranService->hitungPending(),
        ]);
    }
}