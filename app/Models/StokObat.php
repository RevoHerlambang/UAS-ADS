<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model StokObat - ledger pergerakan stok obat (masuk/keluar/koreksi).
 */
class StokObat extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'obat_id',
        'user_id',
        'jenis',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'referensi',
        'keterangan',
        'tanggal_mutasi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah'         => 'integer',
            'stok_sebelum'   => 'integer',
            'stok_sesudah'   => 'integer',
            'tanggal_mutasi' => 'datetime',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
