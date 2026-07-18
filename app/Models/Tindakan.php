<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Tindakan - tindakan medis yang dilakukan selama kunjungan.
 */
class Tindakan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'rekam_medis_id',
        'nama_tindakan',
        'deskripsi',
        'biaya',
    ];

    protected function casts(): array
    {
        return [
            'biaya' => 'decimal:2',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class);
    }
}
