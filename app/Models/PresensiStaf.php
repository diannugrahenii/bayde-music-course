<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiStaf extends Model
{
    use HasFactory;

    protected $table = 'presensi_staf';
    protected $primaryKey = 'id_presensi_staf';

    protected $fillable = [
        'id_staf',
        'tgl_presensi',
        'waktu_masuk',
        'waktu_keluar',
        'foto_masuk',
        'foto_keluar',
        'lokasi_masuk',
        'lokasi_keluar',
        'status_kehadiran',
    ];

    public function staf()
    {
        return $this->belongsTo(Staf::class, 'id_staf', 'id_staf');
    }
    
}