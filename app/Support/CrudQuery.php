<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

/** Query daftar yang sama dengan halaman index (pencarian + urutan). */
class CrudQuery
{
    public static function build(array $cfg, ?string $term = null): Builder
    {
        $query = $cfg['model']::query()->with($cfg['with'] ?? []);

        if (($term = trim((string) $term)) !== '') {
            $query->where(function ($w) use ($cfg, $term) {
                foreach ($cfg['search'] ?? [] as $col) {
                    if (str_contains($col, '.')) {
                        [$rel, $c] = explode('.', $col, 2);
                        $w->orWhereHas($rel, fn ($x) => $x->where($c, 'like', "%{$term}%"));
                    } else {
                        $w->orWhere($col, 'like', "%{$term}%");
                    }
                }
            });
        }

        foreach ($cfg['order'] ?? [] as [$col, $dir]) {
            $query->orderBy($col, $dir);
        }

        return $query;
    }
}
