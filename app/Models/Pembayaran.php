<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Pembayaran - transaksi pembayaran per kunjungan pasien.
 */
class Pembayaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'no_pembayaran',
        'pendaftaran_id',
        'pasien_id',
        'petugas_id',
        'biaya_pendaftaran',
        'biaya_pemeriksaan',
        'biaya_tindakan',
        'biaya_obat',
        'total',
        'diskon',
        'grand_total',
        'bayar',
        'kembali',
        'metode_pembayaran',
        'status',
        'catatan',
        'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'biaya_pendaftaran' => 'decimal:2',
            'biaya_pemeriksaan' => 'decimal:2',
            'biaya_tindakan'    => 'decimal:2',
            'biaya_obat'        => 'decimal:2',
            'total'             => 'decimal:2',
            'diskon'            => 'decimal:2',
            'grand_total'       => 'decimal:2',
            'bayar'             => 'decimal:2',
            'kembali'           => 'decimal:2',
            'tanggal_bayar'     => 'datetime',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
