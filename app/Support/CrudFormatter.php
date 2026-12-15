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
            'datetime' => $v ? e(Carbon::parse($v)->format('d/m/Y H:i')) : '—',
            default => ($v === null || $v === '') ? '—' : e(Str::limit((string) $v, 80)),
        };
    }

    /** Nilai lengkap (tidak dipotong) untuk halaman detail; HTML yang sudah di-escape. */
    public static function detail($row, array $col): string
    {
        $v = data_get($row, $col['key']);

        return match ($col['type'] ?? 'text') {
            'bool', 'list', 'date', 'datetime' => self::cell($row, $col),
            default => ($v === null || $v === '') ? '—' : nl2br(e((string) $v)),
        };
    }

    /** Nilai polos (tanpa HTML) untuk ekspor Excel. */
    public static function plain($row, array $col): string|int|float
    {
        $v = data_get($row, $col['key']);

        return match ($col['type'] ?? 'text') {
            'bool' => $v ? 'Aktif' : 'Nonaktif',
            'list' => implode(', ', (array) $v),
            'date' => $v ? Carbon::parse($v)->format('d/m/Y') : '',
            'datetime' => $v ? Carbon::parse($v)->format('d/m/Y H:i') : '',
            default => $v === null ? '' : (is_int($v) || is_float($v) ? $v : (string) $v),
        };
    }
}
