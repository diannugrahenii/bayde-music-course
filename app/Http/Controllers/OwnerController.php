<?php

namespace App\Http\Controllers;

use App\Services\LaporanOwnerService;
use App\Services\StafDashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OwnerController extends Controller
{
    public function __construct(
        protected StafDashboardService $dashboardService,
        protected LaporanOwnerService $laporanService,
    ) {}

    // ==========================================
    // 1. DASHBOARD OWNER
    // ==========================================

    public function ownerDashboard()
    {
        return view('owner.dashboard', $this->dashboardService->ambilDataOwnerDashboard(Auth::user()));
    }

    // ==========================================
    // 2. LAPORAN EKSKLUSIF (OUTPUT)
    // ==========================================

    public function laporanKeuangan(Request $request)
    {
        $validated = $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', Rule::when($request->filled('dari'), ['after_or_equal:dari'])],
            'jenis'  => ['nullable', 'string', 'max:50'],
        ], [
            'dari.date'             => 'Format tanggal awal tidak valid.',
            'sampai.date'           => 'Format tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        $data = $this->laporanService->ambilLaporanKeuangan(
            $validated['dari'] ?? null,
            $validated['sampai'] ?? null,
            $validated['jenis'] ?? 'Semua'
        );

        return view('owner.laporan_keuangan', $data);
    }

    public function laporanAkademik(Request $request)
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $data = $this->laporanService->ambilLaporanAkademik(
            $validated['status'] ?? 'Semua'
        );

        return view('owner.laporan_akademik', $data);
    }

    public function laporanSdm(Request $request)
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $data = $this->laporanService->ambilLaporanSdm(
            $validated['status'] ?? 'Semua'
        );

        return view('owner.laporan_sdm', $data);
    }

    public function laporanProject(Request $request)
    {
        $validated = $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', Rule::when($request->filled('dari'), ['after_or_equal:dari'])],
            'status' => ['nullable', 'string', 'max:50'],
        ], [
            'dari.date'             => 'Format tanggal awal tidak valid.',
            'sampai.date'           => 'Format tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        $data = $this->laporanService->ambilLaporanProject(
            $validated['dari'] ?? null,
            $validated['sampai'] ?? null,
            $validated['status'] ?? 'Semua'
        );

        return view('owner.laporan_project', $data);
    }

public function exportKeuanganExcel(Request $request)
    {
        $validated = $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', Rule::when($request->filled('dari'), ['after_or_equal:dari'])],
            'jenis'  => ['nullable', 'string', 'max:50'],
        ]);

        $dari   = $validated['dari'] ?? null;
        $sampai = $validated['sampai'] ?? null;
        $jenis  = $validated['jenis'] ?? 'Semua';

        $data = $this->laporanService->ambilLaporanKeuangan($dari, $sampai, $jenis);

        $filename = 'Laporan-Keuangan-' . now()->format('Ymd-Hi') . '.xls';

        $html = view('owner.laporan.keuangan_excel', array_merge($data, [
            'dari'   => $dari,
            'sampai' => $sampai,
            'jenis'  => $jenis,
        ]))->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    public function exportProjectExcel(Request $request)
    {
        $validated = $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', Rule::when($request->filled('dari'), ['after_or_equal:dari'])],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $dari   = $validated['dari'] ?? null;
        $sampai = $validated['sampai'] ?? null;
        $status = $validated['status'] ?? 'Semua';

        $data = $this->laporanService->ambilLaporanProject($dari, $sampai, $status);

        $filename = 'Laporan-Project-Video-' . now()->format('Ymd-Hi') . '.xls';

        $html = view('owner.laporan.project_excel', array_merge($data, [
            'dari'   => $dari,
            'sampai' => $sampai,
            'status' => $status,
        ]))->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    public function exportSdmExcel(Request $request)
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $status = $validated['status'] ?? 'Semua';
        $data = $this->laporanService->ambilLaporanSdm($status);

        $filename = 'Laporan-SDM-' . now()->format('Ymd-Hi') . '.xls';

        $html = view('owner.laporan.sdm_excel', array_merge($data, [
            'statusFilter' => $status,
        ]))->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }
}