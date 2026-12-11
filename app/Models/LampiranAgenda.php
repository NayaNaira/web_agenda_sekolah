<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LampiranAgenda extends Model
{
    protected $table = 'lampiran_agenda';
    protected $primaryKey = 'id_lampiran';

    // Tabel tidak mempunyai kolom updated_at.
    public const UPDATED_AT = null;

    protected $fillable = [
        'id_agenda',
        'nama_berkas',
        'path_berkas',
        'mime_type',
        'ukuran_byte',
    ];

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(
            Agenda::class,
            'id_agenda',
            'id_agenda'
        );
    }
}