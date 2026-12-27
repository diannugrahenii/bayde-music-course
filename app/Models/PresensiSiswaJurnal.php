<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiSiswaJurnal extends Model
{
    use HasFactory;

    protected $table = 'presensi_siswa_jurnal';
    protected $primaryKey = 'id_presensi_siswa';

    protected $fillable = [
        'id_jadwal',
        'id_siswa',
        'id_instrumen',
        'id_staf',
        'tgl_pertemuan',
        'waktu_input',
        'status_kehadiran_siswa',
        'materi_lagu',
        'catatan_progres_belajar',
        'pertemuan_ke',
        'foto_presensi',
    ];

    public function staf(): BelongsTo
    {
        return $this->belongsTo(Staf::class, 'id_staf', 'id_staf');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    public function instrumen(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class, 'id_instrumen', 'id_instrumen');
    }

    public function scopeIzin(Builder $query): Builder
    {
        return $query->where('status_kehadiran_siswa', 'Izin');
    }

    public function scopeBulanTahun(Builder $query, int $bulan, int $tahun): Builder
    {
        return $query->whereMonth('tgl_pertemuan', $bulan)
            ->whereYear('tgl_pertemuan', $tahun);
    }
}