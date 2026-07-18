<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Obat - data master obat-obatan beserta stok.
 */
class Obat extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kategori_obat_id',
        'kode_obat',
        'nama_obat',
        'nama_generik',
        'satuan',
        'bentuk',
        'komposisi',
        'indikasi',
        'kontraindikasi',
        'stok',
        'stok_minimum',
        'harga_satuan',
        'tanggal_kadaluarsa',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stok'               => 'integer',
            'stok_minimum'       => 'integer',
            'harga_satuan'       => 'decimal:2',
            'tanggal_kadaluarsa' => 'date',
            'is_active'          => 'boolean',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function kategoriObat(): BelongsTo
    {
        return $this->belongsTo(KategoriObat::class);
    }

    public function resepDetails(): HasMany
    {
        return $this->hasMany(ResepDetail::class);
    }

    public function stokObats(): HasMany
    {
        return $this->hasMany(StokObat::class);
    }

    // =========================================================
    // Accessors / Scopes
    // =========================================================

    /** True jika stok berada di bawah batas minimum */
    public function getIsStokMinimumAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    /** Scope: obat yang stoknya kritis */
    public function scopeStokKritis($query)
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    /** Scope: obat yang sudah atau hampir kadaluarsa (dalam 30 hari) */
    public function scopeHampirKadaluarsa($query)
    {
        return $query->where('tanggal_kadaluarsa', '<=', now()->addDays(30));
    }
}
