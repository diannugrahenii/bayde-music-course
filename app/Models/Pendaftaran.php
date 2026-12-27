<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pendaftaran',
        'id_instrumen_1',
        'id_instrumen_2',
        'nama_lengkap',
        'nama_panggilan',
        'alamat',
        'no_hp_siswa',
        'password',
        'tempat_lahir',
        'tgl_lahir',
        'nama_sekolah',
        'umur',
        'nama_orang_tua',
        'pekerjaan_orang_tua',
        'status_pendaftaran',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * @deprecated Gunakan instrumen1() atau instrumen2().
     */
    public function instrumen(): BelongsTo
    {
        return $this->instrumen1();
    }

    public function instrumen1(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class, 'id_instrumen_1', 'id_instrumen');
    }

    public function instrumen2(): BelongsTo
    {
        return $this->belongsTo(Instrumen::class, 'id_instrumen_2', 'id_instrumen');
    }

    /** Alias kompatibilitas dengan view lama */
    public function instrumenSatu(): BelongsTo
    {
        return $this->instrumen1();
    }

    /** Alias kompatibilitas dengan view lama */
    public function instrumenDua(): BelongsTo
    {
        return $this->instrumen2();
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_siswa', 'id_pendaftaran');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status_pendaftaran', 'Pending');
    }

    public function scopeMenungguDiproses(Builder $query): Builder
    {
        return $query->whereIn('status_pendaftaran', ['Pending', 'Menunggu Jadwal', 'Trial', 'Terjadwal Trial']);
    }

    public function scopeDiterima(Builder $query): Builder
    {
        return $query->whereIn('status_pendaftaran', ['Diterima', 'Dikonfirmasi']);
    }

    public function nomorWhatsapp(): ?string
    {
        $clean = preg_replace('/[^0-9]/', '', (string) $this->no_hp_siswa);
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