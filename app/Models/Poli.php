<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Poli - unit layanan / klinik di Puskesmas.
 */
class Poli extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_poli',
        'nama_poli',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function dokters(): HasMany
    {
        return $this->hasMany(Dokter::class);
    }

    public function perawats(): HasMany
    {
        return $this->hasMany(Perawat::class);
    }

    public function jadwalDokters(): HasMany
    {
        return $this->hasMany(JadwalDokter::class);
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function antreans(): HasMany
    {
        return $this->hasMany(Antrea::class);
    }
}
