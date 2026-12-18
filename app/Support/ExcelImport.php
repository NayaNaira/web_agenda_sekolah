<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

/**
 * Impor data dari Excel (.xlsx) atau CSV berdasarkan blok 'import' di config/crud.php.
 * Tiap baris divalidasi dengan aturan yang sama seperti form; baris yang
 * valid disimpan, baris yang salah dilaporkan beserta nomor barisnya.
 */
class ExcelImport
{
    public const MAX_ROWS = 2000;
    public const MAX_ERRORS_SHOWN = 200;

    protected array $lookupCache = [];

    /** Mode periksa: baris divalidasi dan dicoba disimpan, lalu seluruhnya dibatalkan. */
    protected bool $dryRun = false;

    /** Kunci baris yang sudah muncul di berkas ini (untuk mendeteksi duplikat). */
    protected array $seen = [];

    protected int $currentRow = 0;

    protected ?string $dummyHash = null;

    public function __construct(protected array $cfg)
    {
    }

    public static function isRequired(array $cfg, array $col): bool
    {
        if (array_key_exists('required', $col)) {
            return (bool) $col['required'];
        }

        $rules = $cfg['fields'][$col['field']]['rules'] ?? '';
        $rules = is_array($rules) ? $rules : explode('|', $rules);

        return in_array('required', $rules, true);
    }

    /** Batas jumlah baris per berkas (bisa diubah per resource lewat import.max_rows). */
    public static function maxRowsFor(array $cfg): int
    {
        return (int) ($cfg['import']['max_rows'] ?? self::MAX_ROWS);
    }

    /** Kolom yang dipakai sebagai nama baris pada daftar masalah (mis. "Nama Siswa"). */
    public static function labelColumn(array $cfg): array
    {
        $cols = $cfg['import']['columns'];

        foreach ($cols as $c) {
            if (str_starts_with(Str::lower($c['header']), 'nama')) {
                return $c;
            }
        }

        return $cols[0];
    }

    /**
     * Pemeriksaan cepat berkas: memastikan kolom wajib ada dan menghitung
     * jumlah baris data (tanpa menyimpan apa pun).
     */
    public function preview(string $path, string $format = 'xlsx'): int
    {
        $rows = $this->readRows($path, $format);

        if (! $rows) {
            throw new ImportException('File kosong.');
        }

        $this->mapHeader(array_shift($rows));

        return count(array_filter($rows, fn ($r) => ! $this->isEmptyRow($r)));
    }

    /**
     * @param  bool  $dryRun  true = hanya memeriksa: semua baris diproses lalu dibatalkan.
     * @return array{total:int,created:int,updated:int,failed:int,errors:array}
     */
    public function run(string $path, string $format = 'xlsx', bool $dryRun = false): array
    {
        $rows = $this->readRows($path, $format);

        if (! $rows) {
            throw new ImportException('File kosong.');
        }

        $map = $this->mapHeader(array_shift($rows));

        $this->dryRun = $dryRun;
        $this->seen = [];

        $res = ['total' => 0, 'created' => 0, 'updated' => 0, 'failed' => 0, 'errors' => []];

        if ($dryRun) {
            DB::beginTransaction();
        }

        try {
            foreach ($rows as $n => $raw) {
                if ($this->isEmptyRow($raw)) {
                    continue;
                }

                $excelRow = $n + 2; // baris 1 = header
                $this->currentRow = $excelRow;
                $res['total']++;

                try {
                    $hasil = $this->processRow($raw, $map);
                    $res[$hasil]++;
                } catch (ValidationException $e) {
                    $this->gagal($res, $excelRow, implode(' ', Arr::flatten($e->errors())), $this->rowLabel($raw, $map));
                } catch (QueryException $e) {
                    $this->gagal($res, $excelRow, 'Gagal menyimpan: ada data kembar atau relasi yang tidak valid.', $this->rowLabel($raw, $map));
                }
            }
        } finally {
            if ($dryRun) {
                DB::rollBack();
            }
        }

        return $res;
    }

    /** Petakan nama kolom (huruf kecil) ke indeksnya; lempar ImportException bila kolom wajib hilang. */
    protected function mapHeader(array $header): array
    {
        $map = [];
        foreach ($header as $i => $h) {
            $map[Str::lower(trim((string) $h))] = $i;
        }

        $missing = [];
        foreach ($this->cfg['import']['columns'] as $col) {
            if (! isset($map[Str::lower($col['header'])]) && self::isRequired($this->cfg, $col)) {
                $missing[] = $col['header'];
            }
        }
        if ($missing) {
            throw new ImportException(
                'Kolom wajib tidak ditemukan di baris pertama: ' . implode(', ', $missing)
                . '. Gunakan template yang disediakan.'
            );
        }

        return $map;
    }

    /** @param  array{total:int,created:int,updated:int,failed:int,errors:array}  $res */
    protected function gagal(array &$res, int $row, string $msg, string $label = ''): void
    {
        $res['failed']++;
        if (count($res['errors']) < self::MAX_ERRORS_SHOWN) {
            $res['errors'][] = [$row, $msg, $label];
        }
    }

    protected function rowLabel(array $raw, array $map): string
    {
        $col = self::labelColumn($this->cfg);
        $idx = $map[Str::lower($col['header'])] ?? null;
        $v = $idx === null ? null : ($raw[$idx] ?? null);

        return is_scalar($v) ? trim((string) $v) : '';
    }

    // ------------------------------------------------------------- BACA FILE
    protected function readRows(string $path, string $format = 'xlsx'): array
    {
        return $format === 'csv' ? $this->readCsv($path) : $this->readXlsx($path);
    }

    protected function readXlsx(string $path): array
    {
        $reader = IOFactory::createReader('Xlsx');
        $reader->setReadDataOnly(true);
        $book = $reader->load($path);

        $sheet = $book->getSheetByName('Data') ?? $book->getSheet(0);

        if ($sheet->getHighestDataRow() - 1 > self::maxRowsFor($this->cfg)) {
            $book->disconnectWorksheets();
            throw new ImportException('Maksimal ' . self::maxRowsFor($this->cfg) . ' baris data per berkas. Pecah berkas menjadi beberapa bagian.');
        }

        // Nilai mentah: rumus tidak dihitung dan tidak diformat.
        $rows = $sheet->toArray(null, false, false, false);
        $book->disconnectWorksheets();

        return $rows;
    }

    /**
     * Baca CSV. Pemisah (; , atau tab) dikenali otomatis dari baris pertama,
     * dan encoding UTF-8 / UTF-16 / Windows-1252 (CSV bawaan Excel) ditangani.
     */
    protected function readCsv(string $path): array
    {
        $content = (string) file_get_contents($path);

        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        } elseif (str_starts_with($content, "\xFF\xFE")) {
            $content = mb_convert_encoding(substr($content, 2), 'UTF-8', 'UTF-16LE');
        } elseif (str_starts_with($content, "\xFE\xFF")) {
            $content = mb_convert_encoding(substr($content, 2), 'UTF-8', 'UTF-16BE');
        } elseif (! mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252');
        }

        $firstLine = (string) strtok($content, "\n");
        $counts = [
            ';' => substr_count($firstLine, ';'),
            ',' => substr_count($firstLine, ','),
            "\t" => substr_count($firstLine, "\t"),
        ];
        arsort($counts);
        $delimiter = (string) array_key_first($counts);

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, $content);
        rewind($fh);

        $rows = [];
        while (($r = fgetcsv($fh, null, $delimiter, '"', '')) !== false) {
            // Kembalikan sel yang diberi tanda petik pengaman saat ekspor CSV.
            $rows[] = array_map(
                fn ($v) => is_string($v) && preg_match("/^'[=+\\-@\\t\\r]/", $v) ? substr($v, 1) : $v,
                $r
            );
        }
        fclose($fh);

        while ($rows && $this->isEmptyRow(end($rows))) {
            array_pop($rows);
        }

        if (count($rows) - 1 > self::maxRowsFor($this->cfg)) {
            throw new ImportException('Maksimal ' . self::maxRowsFor($this->cfg) . ' baris data per berkas. Pecah berkas menjadi beberapa bagian.');
        }

        return $rows;
    }

    protected function isEmptyRow(array $row): bool
    {
        foreach ($row as $v) {
            if ($v !== null && trim((string) $v) !== '') {
                return false;
            }
        }

        return true;
    }

    // --------------------------------------------------------------- PER BARIS
    protected function processRow(array $raw, array $map): string
    {
        $import = $this->cfg['import'];
        $fields = $this->cfg['fields'];

        $data = [];
        $virtual = []; // kolom bantu yang tidak disimpan (mis. Kode Kelas untuk mencari jadwal)
        $names = [];
        $roleCol = null;
        $roleValue = null;

        foreach ($import['columns'] as $col) {
            $idx = $map[Str::lower($col['header'])] ?? null;
            if ($idx === null) {
                continue; // kolom opsional yang tidak ada di berkas
            }

            // Kolom peran (relasi banyak-ke-banyak) diproses terpisah dari kolom biasa.
            if (($col['type'] ?? null) === 'roles') {
                $roleCol = $col;
                $roleValue = $this->convert($raw[$idx] ?? null, ['type' => 'text']);
                continue;
            }

            $field = $col['field'];
            $val = $this->convert($raw[$idx] ?? null, $col);

            if (! empty($col['virtual'])) {
                $virtual[$field] = $val;
                continue;
            }

            if (isset($col['lookup']) && $val !== null) {
                $id = $this->lookup($col['lookup'], $val);
                if ($id === null) {
                    throw ValidationException::withMessages([
                        $field => "{$col['header']} '{$val}' tidak ditemukan di data master.",
                    ]);
                }
                $val = $id;
            }

            $data[$field] = $val;
            $names[$field] = $col['header'];
        }

        // Resource tertentu menurunkan kolom kuncinya dari kolom bantu (agenda: id_jadwal).
        if (! empty($import['resolver'])) {
            $data = $import['resolver']::resolve($data, $virtual);
            $names['id_jadwal'] = 'Jadwal';
        }

        // Data lama yang cocok dengan kunci (mis. NIP) akan diperbarui.
        $existing = null;
        $keys = $import['key'] ?? [];
        $keyLengkap = $keys && Arr::has($data, $keys) && collect($keys)->every(fn ($k) => $data[$k] !== null);

        if ($keyLengkap) {
            $q = $this->cfg['model']::query();
            foreach ($keys as $k) {
                $q->where($k, $data[$k]);
            }
            $existing = $q->first();

            // Kunci yang sama dua kali dalam satu berkas = duplikat.
            $nilaiKunci = implode(' ', array_map(fn ($k) => (string) $data[$k], $keys));
            $sig = mb_strtolower($nilaiKunci);
            if (isset($this->seen[$sig])) {
                $label = collect($import['columns'])->whereIn('field', $keys)->pluck('header')->implode(' + ');
                throw ValidationException::withMessages([
                    $keys[0] => "Duplikat di dalam berkas: {$label} '{$nilaiKunci}' sudah muncul di baris {$this->seen[$sig]}.",
                ]);
            }
            $this->seen[$sig] = $this->currentRow;
        }

        // Akun sistem (mis. Super Admin/Admin/Kepala Sekolah) hanya dikelola lewat seeder.
        if ($existing && ! empty($this->cfg['protected_roles']) && method_exists($existing, 'hasRole')
            && $existing->hasRole(...$this->cfg['protected_roles'])) {
            throw ValidationException::withMessages([
                'akun' => 'Akun ini adalah akun sistem (' . implode(', ', $this->cfg['protected_roles'])
                    . ') dan hanya dapat dikelola lewat seeder.',
            ]);
        }

        // Kolom bool yang dikosongkan: pakai default saat baru, biarkan saat ubah.
        foreach ($import['columns'] as $col) {
            if (($col['type'] ?? null) === 'bool' && array_key_exists($col['field'], $data) && $data[$col['field']] === null) {
                if ($existing) {
                    unset($data[$col['field']]);
                } else {
                    $data[$col['field']] = (bool) ($fields[$col['field']]['default'] ?? true);
                }
            }
        }

        // Kolom non-bool yang dikosongkan dan punya nilai bawaan: pakai bawaan saat baru, biarkan saat ubah.
        foreach ($import['columns'] as $col) {
            $f = $col['field'];
            if (! empty($col['virtual']) || in_array($col['type'] ?? 'text', ['bool', 'roles'], true)) {
                continue;
            }
            if (array_key_exists($f, $data) && $data[$f] === null && isset($fields[$f]['default'])) {
                if ($existing) {
                    unset($data[$f]);
                } else {
                    $data[$f] = $fields[$f]['default'];
                }
            }
        }

        // Kolom wajib saat membuat data baru (mis. password): data lama boleh dikosongkan.
        foreach ($import['columns'] as $col) {
            $f = $col['field'];
            if (($col['type'] ?? null) === 'roles' || empty($fields[$f]['required_on_create'])) {
                continue;
            }

            $kosong = ! array_key_exists($f, $data) || $data[$f] === null;
            if ($kosong && $existing) {
                unset($data[$f]);
            } elseif ($kosong) {
                throw ValidationException::withMessages([$f => "{$col['header']} wajib diisi untuk data baru."]);
            }
        }

        $model = new ($this->cfg['model'])();
        $rules = [];
        foreach (array_keys($data) as $f) {
            $r = $fields[$f]['rules'] ?? 'nullable';
            $r = is_array($r) ? $r : explode('|', $r);
            if (! empty($fields[$f]['unique'])) {
                $r[] = Rule::unique($model->getTable(), $f)->ignore($existing?->getKey(), $model->getKeyName());
            }
            $rules[$f] = $r;
        }

        Validator::make($data, $rules, self::messages(), $names)->validate();

        // Peran: wajib untuk akun baru; kosong pada akun lama = tidak diubah.
        $roleIds = $roleCol ? $this->resolveRoles($roleValue, $roleCol, $existing === null) : null;

        // Aturan bisnis lintas-kolom.
        if ($this->cfg['model'] === \App\Models\Agenda::class) {
            $errors = AgendaRules::periksa($data, $existing?->getKey());
            if ($errors) {
                throw ValidationException::withMessages($errors);
            }
        }

        if ($this->cfg['model'] === \App\Models\JadwalPelajaran::class) {
            $errors = JadwalRules::bentrok($data, $existing?->getKey());
            if ($errors) {
                throw ValidationException::withMessages($errors);
            }
        }

        // Mode periksa tidak perlu (dan tidak boleh lambat karena) hashing bcrypt tiap baris.
        if ($this->dryRun && isset($data['password'])) {
            $data['password'] = $this->dummyHash ??= Hash::make('periksa-saja');
        }

        return DB::transaction(function () use ($existing, $data, $roleIds, $roleCol, $fields) {
            if ($existing) {
                $existing->fill($data)->save();
                $simpan = $existing;
                $hasil = 'updated';
            } else {
                $simpan = $this->cfg['model']::create($data);
                $hasil = 'created';
            }

            if ($roleIds !== null && $roleCol) {
                $simpan->{$fields[$roleCol['field']]['relation']}()->sync($roleIds);
            }

            return $hasil;
        });
    }

    /**
     * Ubah nama peran (dipisah koma/titik koma) menjadi id. Peran terlindungi
     * (Super Admin/Admin/Kepala Sekolah) ditolak. Mengembalikan null bila sel
     * kosong pada akun lama (peran dibiarkan).
     *
     * @return array<int, int>|null
     */
    protected function resolveRoles(mixed $value, array $col, bool $isNew): ?array
    {
        $meta = $this->cfg['fields'][$col['field']];
        $labelCol = (array) $meta['options']['label'];

        $nama = array_values(array_filter(array_map(
            fn ($n) => preg_replace('/\s+/', ' ', trim($n)),
            preg_split('/[,;\n]+/', (string) $value) ?: []
        ), fn ($n) => $n !== ''));

        if (! $nama) {
            if ($isNew) {
                throw ValidationException::withMessages([$col['field'] => "{$col['header']} wajib diisi untuk akun baru."]);
            }

            return null;
        }

        $terlindungi = array_map('mb_strtolower', $this->cfg['protected_roles'] ?? []);
        $ids = [];

        foreach ($nama as $n) {
            if (in_array(mb_strtolower($n), $terlindungi, true)) {
                throw ValidationException::withMessages([
                    $col['field'] => "Peran '{$n}' tidak dapat diimpor. Akun Super Admin, Admin, dan Kepala Sekolah dibuat lewat seeder.",
                ]);
            }

            $id = $this->lookup(['model' => $meta['options']['model'], 'by' => $labelCol[0]], $n);
            if ($id === null) {
                throw ValidationException::withMessages([$col['field'] => "{$col['header']} '{$n}' tidak ditemukan."]);
            }

            $ids[] = $id;
        }

        return array_values(array_unique($ids));
    }

    // --------------------------------------------------------------- KONVERSI
    protected function convert(mixed $v, array $col): mixed
    {
        if (is_object($v) && ! $v instanceof \DateTimeInterface) {
            $v = (string) $v;
        }
        if (is_string($v)) {
            $v = trim($v);
            if ($v === '') {
                $v = null;
            }
        }
        if ($v === null) {
            return null;
        }

        return match ($col['type'] ?? 'text') {
            'bool' => $this->toBool($v),
            'date' => $this->toDate($v),
            'time' => $this->toTime($v),
            default => $this->toText($v, $col),
        };
    }

    protected function toText(mixed $v, array $col): string
    {
        if ($v instanceof \DateTimeInterface) {
            $v = $v->format('Y-m-d');
        } elseif (is_bool($v)) {
            $v = $v ? '1' : '0';
        } elseif (is_float($v)) {
            // Angka panjang (mis. NIS) jangan berubah menjadi 1.2E+9.
            $v = floor($v) == $v ? number_format($v, 0, '', '') : (string) $v;
        } else {
            $v = (string) $v;
        }

        if (($col['case'] ?? null) === 'title') {
            $v = mb_convert_case(mb_strtolower($v), MB_CASE_TITLE);
        }

        return $v;
    }

    protected function toBool(mixed $v): mixed
    {
        if (is_bool($v)) {
            return $v;
        }

        $s = Str::lower(trim((string) $v));

        if (in_array($s, ['ya', 'y', 'aktif', '1', 'true', 'benar'], true)) {
            return true;
        }
        if (in_array($s, ['tidak', 't', 'nonaktif', 'non aktif', '0', 'false', 'salah'], true)) {
            return false;
        }

        return $v; // biarkan aturan validasi yang menolak
    }

    protected function toDate(mixed $v): mixed
    {
        if ($v instanceof \DateTimeInterface) {
            return $v->format('Y-m-d');
        }

        // Nomor seri tanggal Excel.
        if (is_int($v) || is_float($v) || (is_string($v) && is_numeric($v))) {
            $n = (float) $v;
            if ($n >= 1 && $n < 100000) {
                return Date::excelToDateTimeObject($n)->format('Y-m-d');
            }
        }

        $s = trim((string) $v);
        foreach (['j/n/Y', 'j-n-Y', 'Y-m-d', 'j.n.Y'] as $f) {
            $d = \DateTime::createFromFormat('!' . $f, $s);
            $err = \DateTime::getLastErrors();
            if ($d && (! $err || ($err['warning_count'] === 0 && $err['error_count'] === 0))) {
                return $d->format('Y-m-d');
            }
        }

        return $v; // biarkan aturan validasi yang menolak
    }

    protected function toTime(mixed $v): mixed
    {
        if ($v instanceof \DateTimeInterface) {
            return $v->format('H:i');
        }

        if (is_int($v) || is_float($v) || (is_string($v) && is_numeric($v))) {
            $n = (float) $v;
            if ($n >= 0 && $n < 1) {
                return gmdate('H:i', (int) round($n * 86400));
            }
        }

        if (preg_match('/^(\d{1,2})[:.](\d{2})(?::\d{2})?$/', trim((string) $v), $m)) {
            return sprintf('%02d:%02d', $m[1], $m[2]);
        }

        return $v;
    }

    protected function lookup(array $lk, mixed $value): ?int
    {
        $by = (array) $lk['by'];
        $value = preg_replace('/\s+/', ' ', trim((string) $value));
        $cache = $lk['model'] . '|' . implode(',', $by) . '|' . mb_strtolower($value);

        if (array_key_exists($cache, $this->lookupCache)) {
            return $this->lookupCache[$cache];
        }

        $q = $lk['model']::query();
        if (count($by) === 1) {
            $q->where($by[0], $value);
        } else {
            $cols = implode(', ', array_map(fn ($c) => '`' . $c . '`', $by));
            $q->whereRaw("CONCAT_WS(' ', {$cols}) = ?", [$value]);
        }

        $id = $q->value((new $lk['model'])->getKeyName());

        return $this->lookupCache[$cache] = $id === null ? null : (int) $id;
    }

    public static function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah dipakai data lain.',
            'max' => ':attribute terlalu panjang atau terlalu besar (maks :max).',
            'min' => ':attribute terlalu kecil atau terlalu pendek (min :min).',
            'integer' => ':attribute harus berupa angka bulat.',
            'string' => ':attribute tidak valid.',
            'date' => ':attribute bukan tanggal yang valid (contoh: 31/12/2026).',
            'date_format' => ':attribute harus berformat jam JJ:MM (contoh: 07:30).',
            'in' => ':attribute tidak valid.',
            'boolean' => ':attribute harus diisi Ya atau Tidak.',
            'email' => ':attribute bukan alamat email yang valid.',
            'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'exists' => ':attribute tidak ditemukan.',
            'after_or_equal' => ':attribute tidak boleh lebih awal dari tanggal awal.',
            'after' => ':attribute harus setelah waktu mulai.',
            'before_or_equal' => ':attribute tidak boleh tanggal yang belum terjadi.',
            'gte' => ':attribute tidak boleh lebih kecil dari kolom awalnya.',
        ];
    }
}
