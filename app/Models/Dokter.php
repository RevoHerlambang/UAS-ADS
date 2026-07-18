<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Dokter - profil dokter yang terhubung ke akun User.
 */
class Dokter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'poli_id',
        'nip',
        'str',
        'spesialisasi',
        'bio',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function jadwalDokters(): HasMany
    {
        return $this->hasMany(JadwalDokter::class);
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function rekamMedis(): HasMany
    {
        return $this->hasMany(RekamMedis::class);
    }

    public function reseps(): HasMany
    {
        return $this->hasMany(Resep::class);
    }

    // =========================================================
    // Accessors
    // =========================================================

    /** Nama lengkap dengan gelar */
    public function getNamaLengkapAttribute(): string
    {
        return 'dr. ' . $this->user->name;
    }
}
