<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KehadiranGuru extends Model
{
    protected $table = 'kehadiran_guru';
    protected $primaryKey = 'id_kehadiran';

    protected $fillable = [
        'id_jadwal',
        'tanggal',
        'id_guru_terjadwal',
        'id_guru_aktual',
        'status',
        'keterangan',
        'dicatat_oleh',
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

    public function guruTerjadwal(): BelongsTo
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru_terjadwal',
            'id_guru'
        );
    }

    public function guruAktual(): BelongsTo
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru_aktual',
            'id_guru'
        );
    }
}
