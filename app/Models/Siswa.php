<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    use Notifiable;

    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_siswa',
        'id_pendaftaran',
        'id_instrumen',
        'nama_lengkap',
        'nama_panggilan',
        'no_hp_siswa',
        'password',
        // 'tgl_lahir',
        'status_keaktifan',
        'sisa_kuota',
        'status_spp',
        'wajib_ganti_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'wajib_ganti_password' => 'boolean',
    ];

    public function instrumen(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class, 'id_instrumen', 'id_instrumen');
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_siswa', 'id_siswa');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_siswa', 'id_siswa');
    }

    public function presensis(): HasMany
    {
        return $this->hasMany(PresensiSiswaJurnal::class, 'id_siswa', 'id_siswa')
            ->orderByDesc('tgl_pertemuan');
    }

    public function presensiTerakhir(): HasOne
    {
        return $this->hasOne(PresensiSiswaJurnal::class, 'id_siswa', 'id_siswa')
            ->latestOfMany('id_presensi_siswa');
    }

    public function pendaftaranCourseBaru(): HasMany
    {
        return $this->hasMany(PendaftaranCourseBaru::class, 'id_siswa', 'id_siswa');
    }

    public function projectVideos(): HasMany
    {
        return $this->hasMany(ProjectVideo::class, 'id_siswa', 'id_siswa');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(TRIM(status_keaktifan)) = ?', ['aktif']);
    }

    /**
     * Format nomor WA (62...). Pastikan relasi `pendaftaran` di-eager load
     * jika ingin memakai fallback nomor pendaftaran tanpa memicu N+1 query.
     */
    public function nomorWhatsapp(): ?string
    {
        $raw = $this->no_hp_siswa
            ?: ($this->relationLoaded('pendaftaran') ? $this->pendaftaran?->no_hp_siswa : null);

        $clean = preg_replace('/[^0-9]/', '', (string) $raw);
        if ($clean === '') {
            return null;
        }

        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }

        if (str_starts_with($clean, '8')) {
            return '62' . $clean;
        }

        return $clean;
    }
}