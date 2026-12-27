<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'jenis_kelas',
        'id_siswa',
        'id_pendaftaran',
        'id_instrumen',
        'id_staf',
        'hari',
        'tgl_trial',
        'id_kelas',
        'jam_mulai',
        'jam_selesai',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function staf(): BelongsTo
    {
        return $this->belongsTo(Staf::class, 'id_staf', 'id_staf');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function instrumen(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class, 'id_instrumen', 'id_instrumen');
    }

    public function presensiJurnals(): HasMany
    {
        return $this->hasMany(PresensiSiswaJurnal::class, 'id_jadwal', 'id_jadwal');
    }

    public function scopeReguler(Builder $query): Builder
    {
        return $query->where('jenis_kelas', 'Reguler');
    }

    public function scopePengganti(Builder $query): Builder
    {
        return $query->where('jenis_kelas', 'Pengganti');
    }

    public function scopeTrial(Builder $query): Builder
    {
        return $query->where('jenis_kelas', 'Trial');
    }

    public function scopeHari(Builder $query, string $hari): Builder
    {
        return $query->where('hari', $hari);
    }
}