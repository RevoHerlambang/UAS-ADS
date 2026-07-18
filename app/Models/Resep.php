<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Resep - resep obat yang ditulis dokter.
 */
class Resep extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'no_resep',
        'rekam_medis_id',
        'dokter_id',
        'pasien_id',
        'catatan_resep',
        'status',
        'apoteker_id',
        'diserahkan_at',
    ];

    protected function casts(): array
    {
        return [
            'diserahkan_at' => 'datetime',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class);
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function apoteker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'apoteker_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(ResepDetail::class);
    }
}
