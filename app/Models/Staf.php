<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Staf extends Authenticatable
{
    use HasFactory;

    protected $table = 'staf';
    protected $primaryKey = 'id_staf';

    protected $fillable = [
        'nama_lengkap',
        'tanggal_lahir',
        'no_hp_staf',
        'alamat',
        'spesialisasi',
        'foto',
        'status',
        'email',
        'password',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'must_change_password' => 'boolean',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'staf_role', 'id_staf', 'id_role');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_staf', 'id_staf');
    }

    public function presensiJurnals(): HasMany
    {
        return $this->hasMany(PresensiSiswaJurnal::class, 'id_staf', 'id_staf');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(ProjectVideo::class, 'id_staf', 'id_staf');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(TRIM(status)) = ?', ['aktif']);
    }

    public function scopePengajar(Builder $query): Builder
    {
        // Dikelompokkan dalam closure agar OR tidak bocor saat dirangkai dengan ->aktif()
        return $query->where(function (Builder $q) {
            $q->where('spesialisasi', 'LIKE', '%Pengajar%')
              ->orWhere('spesialisasi', 'LIKE', '%Guru%');
        });
    }

    public function scopeCso(Builder $query): Builder
    {
        return $query->where('spesialisasi', 'LIKE', '%Customer Service%');
    }

    public function hasRole(string $roleName): bool
    {
        $target = strtolower(trim($roleName));

        return $this->roles->contains(
            fn (Role $role) => strtolower(trim((string) $role->nama_role)) === $target
        );
    }

    public function hasAnyRole(array $roleNames): bool
    {
        foreach ($roleNames as $roleName) {
            if ($this->hasRole($roleName)) {
                return true;
            }
        }

        return false;
    }

    public static function formatPasswordDefault(Carbon|string $tanggalLahir): string
    {
        return ($tanggalLahir instanceof Carbon ? $tanggalLahir : Carbon::parse($tanggalLahir))
            ->format('dmY');
    }
}