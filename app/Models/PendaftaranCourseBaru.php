<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranCourseBaru extends Model
{
    protected $table = 'pendaftaran_course_baru';
    protected $primaryKey = 'id_pendaftaran_course';

    protected $fillable = [
        'id_siswa',
        'id_instrumen_lama',
        'id_instrumen_baru',
        'catatan',
        'tanggal_daftar',
        'status_cso',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function instrumenLama(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class, 'id_instrumen_lama', 'id_instrumen');
    }

    public function instrumenBaru(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class, 'id_instrumen_baru', 'id_instrumen');
    }

    public function scopeMenungguCso(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('status_cso', 'Menunggu')
              ->orWhereNull('status_cso');
        });
    }

    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(TRIM(status_cso)) = ?', ['disetujui']);
    }
}