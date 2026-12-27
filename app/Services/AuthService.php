<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Staf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function verifikasiLoginStaf(string $email, string $password): array
    {
        $staf = Staf::with('roles')
            ->where('email', trim($email))
            ->first();

        if (!$staf) {
            throw ValidationException::withMessages([
                'email' => 'Email atau Password staf salah.',
            ]);
        }

        $inputPassword   = trim($password);
        $variasiTglLahir = $this->buatVariasiTanggalLahir($staf->tanggal_lahir);
        $storedPassword  = (string) ($staf->password ?? '');
        $cocokPassword   = false;
        $cocokPlaintext  = false;

        if ($storedPassword !== '') {
            if ($this->isHashed($storedPassword)) {
                $cocokPassword = Hash::check($inputPassword, $storedPassword);
            } else {
                $cocokPlaintext = hash_equals($storedPassword, $inputPassword);
                $cocokPassword  = $cocokPlaintext;
            }
        }

        $cocokTanggalLahir = !empty($staf->must_change_password)
            && in_array($inputPassword, $variasiTglLahir, true);

        if (!$cocokPassword && !$cocokTanggalLahir) {
            throw ValidationException::withMessages([
                'email' => 'Email atau Password staf salah.',
            ]);
        }

        if (strtolower(trim((string) ($staf->status ?? ''))) === 'nonaktif') {
            throw ValidationException::withMessages([
                'email' => 'Akun Anda sudah dinonaktifkan.',
            ]);
        }

        // Migrasi diam-diam password plaintext legacy ke bcrypt setelah kredensial & status tervalidasi
        if ($cocokPlaintext) {
            $staf->update(['password' => Hash::make($inputPassword)]);
        }

        $userRoles = $this->ambilDaftarRoleStaf($staf);
        $warningPassword = !empty($staf->must_change_password)
            || in_array($inputPassword, $variasiTglLahir, true);

        return [
            'staf'             => $staf,
            'roles'            => $userRoles,
            'warning_password' => $warningPassword,
            'redirect_route'   => $this->tentukanRouteDashboard($userRoles),
        ];
    }

    public function verifikasiLoginSiswa(string $noHpInput, string $passwordInput): Siswa
    {
        $noHp     = $this->normalisasiNoHp($noHpInput);
        $password = trim($passwordInput);

        $siswa = Siswa::with('pendaftaran')
            ->where('no_hp_siswa', $noHp)
            ->first();

        $storedPassword = (string) ($siswa->password ?? '');

        if (!$siswa || $storedPassword === '' || !$this->isHashed($storedPassword) || !Hash::check($password, $storedPassword)) {
            throw ValidationException::withMessages([
                'no_hp_siswa' => 'Nomor telepon atau password yang Anda masukkan salah.',
            ]);
        }

        $statusLower = strtolower(trim((string) ($siswa->status_keaktifan ?? '')));

        if (in_array($statusLower, ['cuti', 'nonaktif', 'tidak aktif'], true)) {
            throw ValidationException::withMessages([
                'no_hp_siswa' => 'Status keaktifan siswa Anda sedang ' . $statusLower . '.',
            ]);
        }

        if (!in_array($statusLower, ['calon siswa', 'aktif'], true)) {
            throw ValidationException::withMessages([
                'no_hp_siswa' => 'Akun siswa belum dapat digunakan untuk login.',
            ]);
        }

        return $siswa;
    }

    public function ambilDaftarRoleStaf(Staf $staf): array
    {
        $staf->loadMissing('roles');

        $userRoles = $staf->roles
            ->pluck('nama_role')
            ->map(fn ($role) => strtolower(trim((string) $role)))
            ->filter()
            ->values()
            ->all();

        if (!empty($staf->spesialisasi)) {
            $userRoles[] = strtolower(trim((string) $staf->spesialisasi));
        }

        return array_values(array_unique($userRoles));
    }

    public function tentukanRouteDashboard(array $userRoles): string
    {
        if ($this->cocokRole($userRoles, ['owner', 'admin'])) {
            return 'owner.dashboard';
        }
        if ($this->cocokRole($userRoles, ['cso', 'cos', 'customer service', 'cs'])) {
            return 'cso.dashboard';
        }
        if ($this->cocokRole($userRoles, ['guru', 'pengajar', 'tentor', 'project', 'drum'])) {
            return 'pengajar.dashboard';
        }

        return 'pengajar.dashboard';
    }

    public function cocokRole(array $userRoles, array $keywords): bool
    {
        foreach ($userRoles as $role) {
            $roleLower = strtolower(trim((string) $role));
            foreach ($keywords as $kw) {
                $kwLower = strtolower(trim($kw));
                if (str_contains($kwLower, ' ') || strlen($kwLower) > 3) {
                    if (str_contains($roleLower, $kwLower)) {
                        return true;
                    }
                } elseif (preg_match('/(?<![a-z])' . preg_quote($kwLower, '/') . '(?![a-z])/', $roleLower) === 1) {
                    // Batas huruf untuk token pendek (cs/cso/cos) agar tidak salah cocok
                    return true;
                }
            }
        }

        return false;
    }

    private function isHashed(string $value): bool
    {
        return str_starts_with($value, '$2y$')
            || str_starts_with($value, '$2a$')
            || str_starts_with($value, '$2b$')
            || str_starts_with($value, '$argon2');
    }

    private function normalisasiNoHp(string $rawNoHp): string
    {
        $noHp = preg_replace('/[^0-9]/', '', $rawNoHp);
        if (str_starts_with($noHp, '62')) {
            return '0' . substr($noHp, 2);
        }

        return $noHp;
    }

    private function buatVariasiTanggalLahir($tanggalLahir): array
    {
        if (empty($tanggalLahir)) {
            return [];
        }

        try {
            $birthDate = Carbon::parse($tanggalLahir);

            return [
                $birthDate->format('Y-m-d'),
                $birthDate->format('Ymd'),
                $birthDate->format('dmY'),
                $birthDate->format('d-m-Y'),
            ];
        } catch (\Throwable) {
            return [];
        }
    }
}