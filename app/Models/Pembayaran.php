<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pembayaran',
        'id_siswa',
        'tgl_bayar',
        'jenis_pembayaran',
        'nominal_awal',
        'nominal_diskon',
        'keterangan_diskon',
        'nominal',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status_verifikasi',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    // Fallback jika id_siswa mengacu ke id_pendaftaran (misal pembayaran registrasi)
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_siswa', 'id_pendaftaran');
    }

    public function scopeLunas(Builder $query): Builder
    {
        return $query->whereRaw('LOWER(TRIM(status_verifikasi)) = ?', ['lunas']);
    }

    public function scopeJenisProject(Builder $query): Builder
    {
        return $query->where('jenis_pembayaran', 'LIKE', '%Project%');
    }

    public function scopePeriode(Builder $query, int $tahun, ?int $bulan = null): Builder
    {
        $query->whereYear('tgl_bayar', $tahun);

        if ($bulan !== null) {
            $query->whereMonth('tgl_bayar', $bulan);
        }

        return $query;
    }

    public static function evaluasiSiswa($siswa, $semuaPembayaran, array $jenisWajib = ['Pendaftaran', 'SPP']): array
    {
        $idsCocok = collect([
            $siswa->id_siswa ?? null,
            $siswa->id_pendaftaran ?? null,
        ])->filter()->unique()->values();

        $bayar = collect($semuaPembayaran)->filter(
            fn ($b) => $idsCocok->contains($b->id_siswa ?? null)
        );

        $isBarisLunas = fn ($b) => strtolower(trim((string) ($b->status_verifikasi ?? ''))) === 'lunas';

        $barisLunas = $bayar->filter($isBarisLunas);
        $barisBelumLunas = $bayar->reject($isBarisLunas);

        $jenisSudahLunas = $barisLunas
            ->map(fn ($b) => strtolower(trim((string) ($b->jenis_pembayaran ?? ''))))
            ->filter()
            ->unique();

        $jenisBelumLunas = collect($jenisWajib)
            ->reject(function ($wajib) use ($jenisSudahLunas) {
                $needle = strtolower(trim($wajib));

                return $jenisSudahLunas->contains(fn ($sudah) => str_contains($sudah, $needle));
            })
            ->values();

        $sppBelumLunas = !$jenisSudahLunas->contains(fn ($sudah) => str_contains($sudah, 'spp'));
        $isLunas = $jenisBelumLunas->isEmpty() && $barisBelumLunas->isEmpty();

        return [
            'is_lunas'          => $isLunas,
            'status_label'      => $isLunas ? 'Lunas' : 'Belum Lunas',
            'spp_belum_lunas'   => $sppBelumLunas,
            'jenis_belum_lunas' => $jenisBelumLunas->all(),
            'total_sudah_bayar' => $barisLunas->sum('nominal'),
            'total_belum_lunas' => $barisBelumLunas->sum('nominal'),
        ];
    }
}