<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    protected $fillable = ['kode_kelas', 'nama_kelas', 'tingkat', 'status_aktif'];
    protected $casts = ['status_aktif' => 'boolean'];
}
