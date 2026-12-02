<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KetidakhadiranGuru extends Model
{
    protected $table = 'ketidakhadiran_guru';
    protected $primaryKey = 'id_ketidakhadiran';
    protected $fillable = ['id_guru', 'tanggal_mulai', 'tanggal_selesai', 'waktu_mulai', 'waktu_selesai', 'jenis', 'keterangan', 'bukti_berkas', 'dicatat_oleh'];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'dicatat_oleh', 'id_pengguna');
    }
}
