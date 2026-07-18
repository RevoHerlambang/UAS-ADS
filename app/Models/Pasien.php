<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Pasien - data demografis dan rekam medis pasien.
 */
class Pasien extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'no_rm',
        'user_id',
        'nik',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'rt',
        'rw',
        'kelurahan',
        'kecamatan',
        'kota',
        'kode_pos',
        'telepon',
        'email',
        'golongan_darah',
        'agama',
        'status_perkawinan',
        'pekerjaan',
        'pendidikan',
        'jenis_pasien',
        'no_bpjs',
        'nama_penanggung_jawab',
        'hubungan_penanggung_jawab',
        'telepon_penanggung_jawab',
        'foto',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'is_active'     => 'boolean',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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

    /** Umur pasien berdasarkan tanggal lahir */
    public function getUmurAttribute(): string
    {
        return $this->tanggal_lahir->age . ' tahun';
    }

    /** Jenis kelamin dalam format lengkap */
    public function getJenisKelaminLengkapAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /** Alamat lengkap dalam satu baris */
    public function getAlamatLengkapAttribute(): string
    {
        $parts = array_filter([
            $this->alamat,
            $this->rt ? 'RT ' . $this->rt : null,
            $this->rw ? 'RW ' . $this->rw : null,
            $this->kelurahan,
            $this->kecamatan,
            $this->kota,
        ]);

        return implode(', ', $parts);
    }

    /** URL foto pasien */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama_lengkap)
            . '&color=ffffff&background=0F4C81&size=128&bold=true';
    }
}
