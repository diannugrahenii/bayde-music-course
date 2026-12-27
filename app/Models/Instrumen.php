<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instrumen extends Model
{
    protected $table = 'instrumen';
    protected $primaryKey = 'id_instrumen';

    protected $fillable = [
        'nama_instrumen',
    ];

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_instrumen', 'id_instrumen');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_instrumen', 'id_instrumen');
    }

    public function pendaftaransSatu(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_instrumen_1', 'id_instrumen');
    }

    public function pendaftaransDua(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_instrumen_2', 'id_instrumen');
    }

    public function scopeUrutNama(Builder $query): Builder
    {
        return $query->orderBy('nama_instrumen', 'asc');
    }
}