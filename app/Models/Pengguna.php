<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Pengguna extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama_lengkap',
        'nip',
        'email',
        'password',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'status_aktif' => 'boolean',
        'email_verified_at' => 'datetime',
    ];

    public function peran(): BelongsToMany
    {
        return $this->belongsToMany(
            Peran::class,
            'pengguna_peran',
            'id_pengguna',
            'id_peran'
        );
    }

    public function hasRole(string ...$names): bool
    {
        return $this->peran
            ->pluck('nama_peran')
            ->intersect($names)
            ->isNotEmpty();
    }

    /** Email selalu disimpan huruf kecil agar login tidak peka huruf besar/kecil. */
    public function setEmailAttribute(?string $value): void
    {
        $this->attributes['email'] = $value === null ? null : mb_strtolower(trim($value));
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('Super Admin');
    }

    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class, 'id_pengguna', 'id_pengguna');
    }
}
