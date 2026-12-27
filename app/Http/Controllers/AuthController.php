<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
    ) {}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $hasil = $this->authService->verifikasiLoginStaf(
            $validated['email'],
            $validated['password']
        );

        Auth::login($hasil['staf']);
        $request->session()->regenerate();
        session(['staf_roles' => $hasil['roles']]);

        if ($hasil['warning_password']) {
            session(['warning_password' => true]);
        } else {
            session()->forget('warning_password');
        }

        return redirect()->intended(route($hasil['redirect_route']));
    }

    // ==========================================
    // LOGIN KHUSUS SISWA
    // ==========================================

    public function showSiswaLoginForm()
    {
        return view('siswa.login');
    }

    public function loginSiswa(Request $request)
    {
        if (!$request->filled('login') && $request->filled('no_hp_siswa')) {
            $request->merge(['login' => $request->input('no_hp_siswa')]);
        }

        $validated = $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required'    => 'Silahkan masukkan nomor handphone.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $siswa = $this->authService->verifikasiLoginSiswa(
            $validated['login'],
            $validated['password']
        );

        $request->session()->put('siswa_id', $siswa->id_siswa);
        $request->session()->regenerate();

        return redirect()->route('siswa.dashboard');
    }

    // ==========================================
    // LOGOUT
    // ==========================================

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function logoutSiswa(Request $request)
    {
        $request->session()->forget('siswa_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('siswa.login');
    }

    public function redirectDashboard()
    {
        $user  = Auth::user();
        $roles = session('staf_roles', []);

        if (empty($roles) && $user) {
            $roles = $this->authService->ambilDaftarRoleStaf($user);
        }

        return redirect()->route($this->authService->tentukanRouteDashboard($roles));
    }
}