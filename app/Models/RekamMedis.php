<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model RekamMedis - catatan medis dokter menggunakan format SOAP.
 */
class RekamMedis extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'rekam_medis';

    protected $fillable = [
        'pendaftaran_id',
        'pasien_id',
        'dokter_id',
        'subjektif',
        'objektif',
        'asesmen',
        'perencanaan',
        'catatan_dokter',
        'status',
        'waktu_konsultasi',
    ];

    protected function casts(): array
    {
        return [
            'waktu_konsultasi' => 'datetime',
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

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    public function diagnosas(): BelongsToMany
    {
        return $this->belongsToMany(Diagnosa::class, 'rekam_medis_diagnosas')
            ->withPivot(['tipe', 'keterangan'])
            ->withTimestamps();
    }

    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class);
    }

    public function tindakans(): HasMany
    {
        return $this->hasMany(Tindakan::class);
    }
}
