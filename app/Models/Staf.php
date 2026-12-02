<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Staf extends Model
{
    protected $table = 'staf';
    protected $primaryKey = 'id_staf';
    protected $fillable = ['id_pengguna', 'nomor_identitas', 'nama_staf', 'jabatan', 'status_aktif'];
    protected $casts = ['status_aktif' => 'boolean'];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
