<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model ResepDetail - item obat dalam satu resep.
 */
class ResepDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'resep_id',
        'obat_id',
        'jumlah',
        'dosis',
        'aturan_pakai',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class);
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class);
    }

    // =========================================================
    // Accessors
    // =========================================================

    /** Total harga item */
    public function getTotalHargaAttribute(): float
    {
        return $this->jumlah * ($this->obat->harga_satuan ?? 0);
    }
}
