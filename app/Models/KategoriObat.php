<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model KategoriObat - klasifikasi jenis obat-obatan.
 */
class KategoriObat extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    // =========================================================
    // Relationships
    // =========================================================

    public function obats(): HasMany
    {
        return $this->hasMany(Obat::class);
    }
}
