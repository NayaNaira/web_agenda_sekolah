<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agenda extends Model
{
    protected $table = 'agenda';

    protected $primaryKey = 'id_agenda';

    protected $fillable = [
        'id_jadwal',
        'tanggal',
        'id_guru_pengisi',
        'jenis_materi',
        'materi',
        'catatan',
        'status',
        'catatan_perbaikan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(
            JadwalPelajaran::class,
            'id_jadwal',
            'id_jadwal'
        );
    }

    public function guruPengisi(): BelongsTo
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru_pengisi',
            'id_guru'
        );
    }

    public function presensiSiswa(): HasMany
    {
        return $this->hasMany(
            PresensiSiswa::class,
            'id_agenda',
            'id_agenda'
        );
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(
            LampiranAgenda::class,
            'id_agenda',
            'id_agenda'
        );
    }
}