<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TiketBantuan extends Model
{
    protected $table = 'tiket_bantuan';

    protected $primaryKey = 'id_tiket';

    protected $fillable = [
        'nomor',
        'tujuan',
        'id_pengguna',
        'nama_pengirim',
        'email_pengirim',
        'masalah',
        'status',
        'email_terkirim',
    ];

    protected $casts = [
        'email_terkirim' => 'boolean',
    ];
}
