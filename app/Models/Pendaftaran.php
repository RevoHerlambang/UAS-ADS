<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Pendaftaran - setiap kunjungan/registrasi pasien ke Puskesmas.
 */
class Pendaftaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'no_pendaftaran',
        'pasien_id',
        'poli_id',
        'dokter_id',
        'petugas_id',
        'tanggal_kunjungan',
        'jenis_kunjungan',
        'jenis_pembayaran',
        'no_bpjs',
        'status',
        'keluhan_utama',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function antrea(): HasOne
    {
        return $this->hasOne(Antrea::class);
    }

    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class);
    }

    public function rekamMedis(): HasOne
    {
        return $this->hasOne(RekamMedis::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

    // =========================================================
    // Scopes
    // =========================================================

    /** Scope: pendaftaran hari ini */
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal_kunjungan', today());
    }

    /** Scope: berdasarkan status */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
