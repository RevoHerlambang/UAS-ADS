<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Model User - representasi akun pengguna sistem.
 * Menggunakan Spatie Permission untuk RBAC.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // =========================================================
    // Relationships
    // =========================================================

    /** Relasi ke profil Dokter */
    public function dokter(): HasOne
    {
        return $this->hasOne(Dokter::class);
    }

    /** Relasi ke profil Perawat */
    public function perawat(): HasOne
    {
        return $this->hasOne(Perawat::class);
    }

    /** Relasi ke profil Pasien (akun pasien) */
    public function pasien(): HasOne
    {
        return $this->hasOne(Pasien::class);
    }

    // =========================================================
    // Accessors
    // =========================================================

    /** URL avatar dengan fallback ke placeholder */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        // Generate initials-based placeholder
        $initials = strtoupper(substr($this->name, 0, 1));
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name)
            . '&color=ffffff&background=0F4C81&size=128&bold=true';
    }

    /** Nama role utama pengguna */
    public function getPrimaryRoleAttribute(): string
    {
        return $this->roles->first()?->name ?? 'Tidak Ada Role';
    }
}
