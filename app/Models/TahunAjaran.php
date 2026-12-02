<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $primaryKey = 'id_tahun_ajaran';
    protected $fillable = ['nama_tahun_ajaran', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'status_aktif'];
    protected $casts = ['status_aktif' => 'boolean'];
}
