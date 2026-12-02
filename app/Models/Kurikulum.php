<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kurikulum extends Model
{
    protected $table = 'kurikulum';
    protected $primaryKey = 'id_kurikulum';
    protected $fillable = ['kode_kurikulum', 'nama_kurikulum', 'keterangan', 'status_aktif'];
    protected $casts = ['status_aktif' => 'boolean'];
}
