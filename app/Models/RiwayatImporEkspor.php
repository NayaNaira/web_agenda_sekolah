<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatImporEkspor extends Model
{
    protected $table = 'riwayat_impor_ekspor';
    protected $primaryKey = 'id_riwayat';

    // created_at diisi default DB (CURRENT_TIMESTAMP).
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna', 'jenis_aksi', 'nama_modul', 'format_berkas',
        'nama_berkas', 'jumlah_data', 'status', 'keterangan',
    ];

    protected $casts = ['created_at' => 'datetime'];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
