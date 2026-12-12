<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    protected $table = 'guru';

    protected $primaryKey = 'id_guru';

    protected $fillable = [
        'id_pengguna',
        'nip',
        'nama_guru',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    /**
     * Relasi ke akun pengguna.
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    /**
     * Relasi ke jadwal pelajaran milik guru.
     */
    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(
            JadwalPelajaran::class,
            'id_guru',
            'id_guru'
        );
    }
}
