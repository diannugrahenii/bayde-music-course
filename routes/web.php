<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CsoController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Bayde Music Course Management System
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. RUTE PUBLIK (Tanpa Login)
// ==========================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/tentang', [LandingController::class, 'tentang'])->name('tentang');

// Pendaftaran Mandiri Calon Siswa
Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('pendaftaran.store');

// ==========================================
// 2. AUTENTIKASI (STAF & SISWA)
// ==========================================
// Login & Logout Staf
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Login & Logout Siswa (Sesi Manual)
Route::get('/siswa/login', [AuthController::class, 'showSiswaLoginForm'])->name('siswa.login');
Route::post('/siswa/login', [AuthController::class, 'loginSiswa'])
    ->middleware('throttle:10,1')
    ->name('siswa.login.process');
Route::post('/siswa/logout', [AuthController::class, 'logoutSiswa'])->name('siswa.logout');

// ==========================================
// 3. RUTE KHUSUS SISWA (Sesi Manual Siswa)
// ==========================================
Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::post('/project-konfirmasi', [SiswaController::class, 'konfirmasiProject'])->name('project.konfirmasi');
    Route::post('/pendaftaran-course-baru', [SiswaController::class, 'daftarCourseBaru'])->name('course_baru.daftar');
    Route::post('/ganti-instrumen', [SiswaController::class, 'gantiInstrumen'])->name('instrumen.ganti'); // alias lama
    Route::post('/izin', [SiswaController::class, 'ajukanIzin'])->name('izin.store');
    Route::post('/ganti-password', [SiswaController::class, 'gantiPassword'])->name('password.update');
});

// ==========================================
// 4. RUTE GLOBAL STAF
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [CsoController::class, 'profil'])->name('staf.profil');
    Route::put('/profil', [CsoController::class, 'updateProfil'])->name('profil.update');
});

// ==========================================
// 5. RUTE KHUSUS CSO (Operasional & Pelayanan)
// ==========================================
Route::middleware(['auth', 'force.password.change', 'role:cso'])->prefix('cso')->name('cso.')->group(function () {
    Route::get('/dashboard', [CsoController::class, 'csoDashboard'])->name('dashboard');

    // Pendaftaran & Trial
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/cek-baru', [PendaftaranController::class, 'cekPendaftaranBaru'])->name('pendaftaran.cek-baru');
    Route::get('/pendaftaran/{id}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::put('/pendaftaran/{id}/konfirmasi', [PendaftaranController::class, 'konfirmasi'])->name('pendaftaran.konfirmasi');

    // Penjadwalan Rutin & Trial
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('penjadwalan.index');
    Route::get('/jadwal/create-reguler', [JadwalController::class, 'createReguler'])->name('jadwal.create_reguler');
    Route::post('/jadwal/store-reguler', [JadwalController::class, 'storeReguler'])->name('jadwal.store_reguler');
    Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    // Data Siswa Aktif
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::put('/siswa/{id}/ganti-instrumen', [SiswaController::class, 'updateInstrumen'])->name('siswa.ganti-instrumen');
    Route::post('/siswa/{id}/reset-password', [SiswaController::class, 'resetPassword'])->name('siswa.reset-password');
    Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');

    // Keuangan & Pelunasan Project Video
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::post('/tarif-pembayaran', [PembayaranController::class, 'storeTarif'])->name('tarif.store');
    Route::put('/tarif-pembayaran/{id}', [PembayaranController::class, 'updateTarif'])->name('tarif.update');
    Route::delete('/tarif-pembayaran/{id}', [PembayaranController::class, 'destroyTarif'])->name('tarif.destroy');
    Route::get('/project', [CsoController::class, 'indexCso'])->name('project.indexCso');
    Route::post('/project-video/{id}/lunas', [PembayaranController::class, 'lunasProjectVideo'])->name('project.lunas');

    // Data Master Instrumen & Ruang Kelas
    Route::get('/instrumen', [CsoController::class, 'instrumenIndex'])->name('instrumen.index');
    Route::post('/instrumen', [CsoController::class, 'storeInstrumen'])->name('instrumen.store');
    Route::put('/instrumen/{id}', [CsoController::class, 'updateInstrumen'])->name('instrumen.update');
    Route::delete('/instrumen/{id}', [CsoController::class, 'destroyInstrumen'])->name('instrumen.destroy');
    Route::patch('/ganti-instrumen/{id}/selesai', [CsoController::class, 'tandaiGantiInstrumenSelesai'])->name('ganti_instrumen.selesai');

    Route::get('/kelas', [CsoController::class, 'kelasIndex'])->name('kelas.index');
    Route::post('/kelas', [CsoController::class, 'storeKelas'])->name('kelas.store');
    Route::put('/kelas/{id}', [CsoController::class, 'updateKelas'])->name('kelas.update');
    Route::delete('/kelas/{id}', [CsoController::class, 'destroyKelas'])->name('kelas.destroy');

    // Kelola Data Staf
    Route::get('/staf', [CsoController::class, 'index'])->name('staf');
    Route::get('/staf/create', [CsoController::class, 'create'])->name('staf.create');
    Route::post('/staf', [CsoController::class, 'store'])->name('staf.store');
    Route::get('/staf/{id}/edit', [CsoController::class, 'edit'])->name('staf.edit');
    Route::put('/staf/{id}', [CsoController::class, 'update'])->name('staf.update');
    Route::post('/staf/{idStaf}/reset-password', [CsoController::class, 'resetPasswordStaf'])->name('staf.reset-password');

    // Pendaftaran Course Baru
    Route::post('/course-baru/{id}/setujui', [SiswaController::class, 'setujuiCourseBaru'])->name('course_baru.setujui');
    Route::post('/course-baru/{id}/tolak', [SiswaController::class, 'tolakCourseBaru'])->name('course_baru.tolak');
    Route::patch('/pendaftaran-course-baru/{id}/selesai', [CsoController::class, 'tandaiPendaftaranCourseBaruSelesai'])->name('course_baru.selesai');
});

// ==========================================
// 6. RUTE KHUSUS OWNER (Manajerial & Laporan)
// ==========================================
Route::middleware(['auth', 'force.password.change', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'ownerDashboard'])->name('dashboard');

    Route::get('/laporan/keuangan', [OwnerController::class, 'laporanKeuangan'])->name('laporan.keuangan');
    Route::get('/laporan/akademik', [OwnerController::class, 'laporanAkademik'])->name('laporan.akademik');
    Route::get('/laporan/sdm', [OwnerController::class, 'laporanSdm'])->name('laporan.sdm');
    Route::get('/laporan/project', [OwnerController::class, 'laporanProject'])->name('laporan.project');
    Route::get('/laporan/keuangan/excel', [OwnerController::class, 'exportKeuanganExcel'])->name('laporan.keuangan.excel');
    Route::get('/laporan/project/excel', [OwnerController::class, 'exportProjectExcel'])->name('laporan.project.excel');
    Route::get('/laporan/sdm/excel', [OwnerController::class, 'exportSdmExcel'])->name('laporan.sdm.excel');
});

// ==========================================
// 7. RUTE KHUSUS PENGAJAR / GURU & TEAM PROJECT
// ==========================================
Route::middleware(['auth', 'force.password.change', 'role:pengajar'])->prefix('pengajar')->name('pengajar.')->group(function () {
    Route::get('/dashboard', [PengajarController::class, 'dashboard'])->name('dashboard');
    Route::get('/jadwal', [JadwalController::class, 'jadwalPengajar'])->name('jadwal');
    // Pertahankan sementara ke CsoController::siswaPengajar sampai variabel Blade pengajar/siswa dicek ($siswaAmpuan vs $siswaList)
    Route::get('/siswa', [CsoController::class, 'siswaPengajar'])->name('siswa');

    // Jurnal & Report Harian Siswa
    Route::get('/presensi-jurnal', [JadwalController::class, 'presensiJurnalPengajar'])->name('presensi.jurnal');
    Route::post('/report', [PengajarController::class, 'storeReport'])->name('report.store');
    Route::put('/report/{id}', [PengajarController::class, 'updateReport'])->name('report.update');

    // Project Video (Pengajuan Guru & Monitoring Team Project)
    Route::get('/project-video', [PengajarController::class, 'projectVideo'])->name('project');
    Route::post('/project/ajukan', [PengajarController::class, 'ajukanProject'])->name('project.ajukan');
    Route::post('/project-video', [PengajarController::class, 'storeProjectVideo'])->name('project.store');
    Route::put('/project-video/{id}', [PengajarController::class, 'updateProjectVideo'])->name('project.update');
});

// ==========================================
// 8. RUTE ALIAS & ROUTER NAVIGASI CERDAS
// ==========================================
Route::middleware(['auth', 'force.password.change'])->group(function () {
    Route::redirect('/admin', '/owner/dashboard');
    Route::redirect('/admin/dashboard', '/owner/dashboard');
    Route::redirect('/owner', '/owner/dashboard');

    Route::redirect('/cso', '/cso/dashboard');
    Route::redirect('/cos', '/cso/dashboard');

    Route::redirect('/pengajar', '/pengajar/dashboard');

    Route::get('/dashboard', [AuthController::class, 'redirectDashboard'])->name('dashboard');
});