<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Pemeriksaan - data triage dan vital sign oleh perawat.
 */
class Pemeriksaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pendaftaran_id',
        'perawat_id',
        'berat_badan',
        'tinggi_badan',
        'suhu_tubuh',
        'tekanan_darah',
        'nadi',
        'pernapasan',
        'saturasi_oksigen',
        'anamnesis',
        'pemeriksaan_fisik',
        'catatan_perawat',
        'waktu_pemeriksaan',
    ];

    protected function casts(): array
    {
        return [
            'berat_badan'       => 'decimal:2',
            'tinggi_badan'      => 'decimal:2',
            'suhu_tubuh'        => 'decimal:1',
            'nadi'              => 'integer',
            'pernapasan'        => 'integer',
            'saturasi_oksigen'  => 'integer',
            'waktu_pemeriksaan' => 'datetime',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function perawat(): BelongsTo
    {
        return $this->belongsTo(Perawat::class);
    }

    // =========================================================
    // Accessors
    // =========================================================

    /** Indeks Massa Tubuh (IMT) */
    public function getImtAttribute(): ?float
    {
        if ($this->berat_badan && $this->tinggi_badan && $this->tinggi_badan > 0) {
            $tinggiMeter = $this->tinggi_badan / 100;
            return round($this->berat_badan / ($tinggiMeter * $tinggiMeter), 2);
        }

        return null;
    }

    /** Kategori IMT */
    public function getKategoriImtAttribute(): ?string
    {
        $imt = $this->imt;
        if ($imt === null) return null;

        return match (true) {
            $imt < 18.5 => 'Kurus',
            $imt < 25.0 => 'Normal',
            $imt < 30.0 => 'Gemuk',
            default     => 'Obesitas',
        };
    }
}
