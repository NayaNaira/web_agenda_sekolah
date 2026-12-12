<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalPelajaran extends Model
{
    protected $table = 'jadwal_pelajaran';

    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'id_tahun_ajaran',
        'id_kelas',
        'id_mapel',
        'id_guru',
        'hari',
        'jam_ke_mulai',
        'jam_ke_selesai',
        'waktu_mulai',
        'waktu_selesai',
        'berlaku_mulai',
        'berlaku_sampai',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
        'berlaku_mulai' => 'date',
        'berlaku_sampai' => 'date',
    ];

    /**
     * Relasi ke tahun ajaran.
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(
            TahunAjaran::class,
            'id_tahun_ajaran',
            'id_tahun_ajaran'
        );
    }

    /**
     * Relasi ke kelas.
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(
            Kelas::class,
            'id_kelas',
            'id_kelas'
        );
    }

    /**
     * Relasi ke mata pelajaran.
     */
    public function mapel(): BelongsTo
    {
        return $this->belongsTo(
            MataPelajaran::class,
            'id_mapel',
            'id_mapel'
        );
    }

    /**
     * Relasi ke guru pemilik jadwal.
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru',
            'id_guru'
        );
    }

    /**
     * Relasi ke catatan kehadiran guru untuk jadwal ini.
     */
    public function kehadiranGuru(): HasMany
    {
        return $this->hasMany(
            KehadiranGuru::class,
            'id_jadwal',
            'id_jadwal'
        );
    }

    /**
     * Relasi ke agenda pembelajaran.
     */
    public function agenda(): HasMany
    {
        return $this->hasMany(
            Agenda::class,
            'id_jadwal',
            'id_jadwal'
        );
    }
}
