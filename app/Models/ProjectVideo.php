<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectVideo extends Model
{
    use HasFactory;

    protected $table = 'project_video';
    protected $primaryKey = 'id_project';

    protected $fillable = [
        'id_siswa',
        'id_staf',
        'id_instrumen',
        'id_staf_drum',
        'judul_lagu',
        'tgl_pengajuan',
        'status_project',
        'link_video',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function staf(): BelongsTo
    {
        return $this->belongsTo(Staf::class, 'id_staf', 'id_staf');
    }

    public function stafDrum(): BelongsTo
    {
        return $this->belongsTo(Staf::class, 'id_staf_drum', 'id_staf');
    }

    public function instrumen(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class, 'id_instrumen', 'id_instrumen');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(TRIM(status_project)) != ?', ['ditolak siswa']);
    }

    public function scopeDiupload(Builder $query): Builder
    {
        return $query->whereRaw("LOWER(TRIM(status_project)) IN ('diupload', 'di upload')");
    }
}