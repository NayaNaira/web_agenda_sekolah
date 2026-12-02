<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenugasanPerwakilanKelas extends Model
{
    protected $table = 'penugasan_perwakilan_kelas';
    protected $primaryKey = 'id_penugasan';
    protected $fillable = ['id_kelas', 'id_siswa', 'berlaku_mulai', 'berlaku_sampai'];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}
