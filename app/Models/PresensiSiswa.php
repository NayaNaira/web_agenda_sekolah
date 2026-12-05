<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiSiswa extends Model
{
    protected $table = 'presensi_siswa';
    protected $primaryKey = 'id_presensi';

    protected $fillable = [
        'id_agenda',
        'id_siswa',
        'status',
        'keterangan',
    ];

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(
            Agenda::class,
            'id_agenda',
            'id_agenda'
        );
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa',
            'id_siswa'
        );
    }
}