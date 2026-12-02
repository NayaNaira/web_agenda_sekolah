<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Str;

class CrudFormatter
{
    /** Mengembalikan HTML yang sudah di-escape untuk satu sel tabel. */
    public static function cell($row, array $col): string
    {
        $v = data_get($row, $col['key']);

        return match ($col['type'] ?? 'text') {
            'bool' => $v
                ? '<span class="badge ok">Aktif</span>'
                : '<span class="badge off">Nonaktif</span>',
            'list' => e(implode(', ', (array) $v)) ?: '—',
            'date' => $v ? e(Carbon::parse($v)->format('d/m/Y')) : '—',
            default => ($v === null || $v === '') ? '—' : e(Str::limit((string) $v, 80)),
        };
    }
}
