<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Antrea - nomor antrian per poli per hari.
 * Nama tabel: antreans
 */
class Antrea extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'antreans';

    protected $fillable = [
        'pendaftaran_id',
        'poli_id',
        'tanggal',
        'nomor_antrian',
        'kode_antrian',
        'status',
        'dipanggil_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'      => 'date',
            'dipanggil_at' => 'datetime',
            'selesai_at'   => 'datetime',
            'nomor_antrian' => 'integer',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    // =========================================================
    // Scopes
    // =========================================================

    /** Antrian hari ini */
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', today());
    }

    /** Antrian yang sedang menunggu */
    public function scopeMenunggu($query)
    {
        return $query->where('status', 'Menunggu');
    }
}
