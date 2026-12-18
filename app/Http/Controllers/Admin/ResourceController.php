<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Pengguna;
use App\Models\Siswa;
use App\Support\AgendaRules;
use App\Support\CrudAccess;
use App\Support\CrudFormatter;
use App\Support\Panel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Controller CRUD generik. Definisi tiap resource ada di config/crud.php.
 * Akses dibatasi middleware EnsureAdminRole (Super Admin & Admin).
 */
class ResourceController extends Controller
{
    protected string $key;
    protected array $cfg;

    protected function boot(string $resource): void
    {
        $cfg = config("crud.$resource");
        abort_unless($cfg, 404);

        // Hak akses: lihat (index) vs ubah (create/store/edit/update/destroy).
        $user = Auth::user();
        abort_unless(CrudAccess::canView($cfg, $user), 403, 'Anda tidak memiliki akses ke data ini.');

        if (! request()->routeIs('*.crud.index', '*.crud.show')) {
            abort_unless(CrudAccess::canWrite($cfg, $user), 403, 'Anda hanya memiliki akses lihat (read-only) untuk data ini.');
        }

        $this->key = $resource;
        $this->cfg = $cfg;
    }

    // ------------------------------------------------------------------ READ
    public function index(Request $request, string $resource)
    {
        $this->boot($resource);

        $query = $this->cfg['model']::query()->with($this->cfg['with'] ?? []);

        if (($term = trim((string) $request->query('q'))) !== '') {
            $query->where(function ($w) use ($term) {
                foreach ($this->cfg['search'] ?? [] as $col) {
                    if (str_contains($col, '.')) {
                        [$rel, $c] = explode('.', $col, 2);
                        $w->orWhereHas($rel, fn ($x) => $x->where($c, 'like', "%{$term}%"));
                    } else {
                        $w->orWhere($col, 'like', "%{$term}%");
                    }
                }
            });
        }

        foreach ($this->cfg['order'] ?? [] as [$col, $dir]) {
            $query->orderBy($col, $dir);
        }

        // Ringkasan jumlah data (aktif/nonaktif) bila resource punya status_aktif.
        $stat = ['total' => $this->cfg['model']::count()];
        if (isset($this->cfg['fields']['status_aktif'])) {
            $stat['aktif'] = $this->cfg['model']::where('status_aktif', true)->count();
            $stat['nonaktif'] = $stat['total'] - $stat['aktif'];
        }

        return view('admin.crud.index', [
            'stat' => $stat,
            'resource' => $resource,
            'cfg' => $this->cfg,
            'rows' => $query->paginate(15)->withQueryString(),
            'term' => $term,
            'canWrite' => CrudAccess::canWrite($this->cfg, Auth::user()),
            'canImport' => CrudAccess::canImport($this->cfg, Auth::user()),
            'canExport' => CrudAccess::canExport($this->cfg, Auth::user()),
        ]);
    }

    // ---------------------------------------------------------------- DETAIL
    public function show(string $resource, int $id)
    {
        $this->boot($resource);
        $model = $this->find($id);
        $model->loadMissing($this->cfg['with'] ?? []);

        $details = $this->detailRows($model);
        $canWrite = CrudAccess::canWrite($this->cfg, Auth::user());
        // Tombol "Ubah data" hanya untuk data yang punya form ubah; riwayat/pemantauan (read-only, tanpa field) tidak.
        $bisaUbah = $canWrite && ! ($this->cfg['readonly'] ?? false) && ! empty($this->cfg['fields']);

        // Pop-up detail memuat data ini lewat fetch.
        if (request()->expectsJson()) {
            return response()->json([
                'judul' => 'Detail ' . $this->labelObjek(),
                'subjudul' => 'Informasi lengkap data ' . \Illuminate\Support\Str::lower($this->cfg['title']) . '.',
                'rows' => $details,
                'ubah' => $bisaUbah ? \App\Support\Panel::route('crud.edit', [$this->key, $model->getKey()]) : null,
                'popup' => (bool) ($this->cfg['form_popup'] ?? true),
            ]);
        }

        return view('admin.crud.show', [
            'resource' => $this->key,
            'cfg' => $this->cfg,
            'model' => $model,
            'details' => $details,
            'canWrite' => $bisaUbah,
        ]);
    }

    /** Sebutan singkat objek untuk judul: "akun", "mapel", "jadwal", atau nama resource. */
    protected function labelObjek(): string
    {
        return ['pengguna' => 'akun', 'mata_pelajaran' => 'mapel', 'jadwal_pelajaran' => 'jadwal'][$this->key]
            ?? \Illuminate\Support\Str::lower($this->cfg['title']);
    }

    // ---------------------------------------------------------------- CREATE
    public function create(string $resource)
    {
        $this->boot($resource);

        return $this->formView(new ($this->cfg['model'])());
    }

    public function store(Request $request, string $resource): RedirectResponse|JsonResponse
    {
        $this->boot($resource);

        [$data, $virtual] = $this->validated($request, null);

        foreach ($this->cfg['auto_create'] ?? [] as $col => $source) {
            if ($source === 'auth') {
                $data[$col] = Auth::id();
            }
        }

        try {
            DB::transaction(function () use ($data, $virtual) {
                $model = new ($this->cfg['model'])();
                $model->fill($data)->save();
                $this->syncVirtual($model, $virtual);
                $this->log('Tambah', $model, null, $model->getAttributes());
            });
        } catch (QueryException $e) {
            return $this->queryError($e, 'disimpan');
        }

        return $this->selesai($resource, $this->cfg['title'] . ' berhasil ditambahkan.');
    }

    // ---------------------------------------------------------------- UPDATE
    public function edit(string $resource, int $id)
    {
        $this->boot($resource);
        $model = $this->find($id);

        return $this->formView($model);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse|JsonResponse
    {
        $this->boot($resource);
        $model = $this->find($id);

        [$data, $virtual] = $this->validated($request, $id);

        // Mencegah pengguna menonaktifkan akunnya sendiri (terkunci dari sistem).
        if ($this->key === 'pengguna' && (int) $model->getKey() === (int) Auth::id()) {
            $data['status_aktif'] = true;
        }

        $oldFiles = [];
        foreach ($this->fileFields() as $name => $f) {
            if (isset($data[$name]) && $model->{$name}) {
                $oldFiles[] = $model->{$name};
            }
        }

        try {
            DB::transaction(function () use ($model, $data, $virtual) {
                $old = $model->getAttributes();
                $model->fill($data)->save();
                $this->syncVirtual($model, $virtual);
                $this->log('Ubah', $model, $old, $model->getAttributes());
            });
        } catch (QueryException $e) {
            return $this->queryError($e, 'diperbarui');
        }

        foreach ($oldFiles as $path) {
            Storage::disk('public')->delete($path);
        }

        return $this->selesai($resource, $this->cfg['title'] . ' berhasil diperbarui.');
    }

    // ---------------------------------------------------------------- DELETE
    public function destroy(string $resource, int $id): RedirectResponse
    {
        $this->boot($resource);
        $model = $this->find($id);

        if ($this->key === 'pengguna' && (int) $model->getKey() === (int) Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }

        try {
            DB::transaction(function () use ($model) {
                $old = $model->getAttributes();
                $model->delete();
                $this->log('Hapus', $model, $old, null);
            });
        } catch (QueryException $e) {
            if ($this->isConstraintError($e)) {
                return back()->with('error',
                    'Data tidak dapat dihapus karena sudah dipakai data lain (riwayat). '
                    . 'Ubah statusnya menjadi nonaktif sebagai gantinya.');
            }
            throw $e;
        }

        foreach ($this->fileFields() as $name => $f) {
            if ($model->{$name}) {
                Storage::disk('public')->delete($model->{$name});
            }
        }

        return redirect(Panel::route('crud.index', $resource))
            ->with('success', $this->cfg['title'] . ' berhasil dihapus.');
    }

    // ================================================================ HELPERS
    protected function find(int $id): Model
    {
        $model = $this->cfg['model']::findOrFail($id);

        // Admin tidak boleh menyentuh akun Super Admin.
        if ($this->key === 'pengguna'
            && ! Auth::user()->isSuperAdmin()
            && $model->hasRole('Super Admin')) {
            abort(403, 'Hanya Super Admin yang dapat mengelola akun Super Admin.');
        }

        return $model;
    }

    protected function formView(Model $model): \Illuminate\Contracts\View\View|JsonResponse
    {
        $options = [];
        $values = [];

        foreach ($this->cfg['fields'] as $name => $f) {
            if (($f['type'] ?? '') === 'select' || ($f['type'] ?? '') === 'checkboxes') {
                $options[$name] = $this->options($f);
            }

            if (! empty($f['virtual'])) {
                // Pakai relasi yang sudah dimuat (collection) agar kolom tidak ambigu
                // saat JOIN dengan tabel pivot.
                $values[$name] = $model->exists
                    ? $model->{$f['relation']}->pluck($f['relation_key'])->all()
                    : [];
            } elseif ($f['type'] === 'time') {
                $values[$name] = $model->{$name} ? substr($model->{$name}, 0, 5) : null;
            } else {
                $values[$name] = $model->exists ? $model->{$name} : ($f['default'] ?? null);
            }
        }

        $data = [
            'resource' => $this->key,
            'cfg' => $this->cfg,
            'model' => $model,
            'options' => $options,
            'values' => $values,
            'hasFile' => count($this->fileFields()) > 0,
        ];

        // Pop-up tambah/ubah memuat isian form lewat fetch (JSON berisi potongan HTML).
        if (request()->expectsJson()) {
            return response()->json([
                'judul' => ($model->exists ? 'Ubah ' : 'Tambah ') . $this->labelObjek(),
                'subjudul' => 'Lengkapi informasi bertanda *',
                'aksi' => $model->exists
                    ? Panel::route('crud.update', [$this->key, $model->getKey()])
                    : Panel::route('crud.store', $this->key),
                'metode' => $model->exists ? 'PUT' : 'POST',
                'html' => view('admin.crud.partials.form-fields', $data)->render(),
            ]);
        }

        return view('admin.crud.form', $data);
    }

    protected function options(array $f): array
    {
        $src = $f['options'] ?? [];

        if (isset($src['model'])) {
            $labels = (array) $src['label'];
            $q = $src['model']::query()->with($src['with'] ?? []);

            if (! empty($src['restrict_admin']) && ! Auth::user()->isSuperAdmin()) {
                $q->whereNotIn($labels[0], $src['restrict_admin']);
            }

            // Opsi yang tidak boleh dipilih lewat form (mis. peran akun seeder).
            if (! empty($src['exclude'])) {
                $q->whereNotIn($labels[0], $src['exclude']);
            }

            // Label boleh memakai relasi (mis. 'kelas.nama_kelas'); urutkan di PHP bila begitu.
            $perluSortPhp = str_contains($labels[0], '.');
            if (! $perluSortPhp) {
                $q->orderBy($labels[0]);
            }

            $items = $q->get()->mapWithKeys(fn ($m) => [
                $m->getKey() => collect($labels)->map(fn ($c) => data_get($m, $c))->implode(' - '),
            ]);

            return ($perluSortPhp ? $items->sortBy(fn ($v) => mb_strtolower($v), SORT_NATURAL) : $items)->all();
        }

        return array_is_list($src) ? array_combine($src, $src) : $src;
    }

    protected function fileFields(): array
    {
        return array_filter($this->cfg['fields'], fn ($f) => ($f['type'] ?? '') === 'file');
    }

    /** @return array{0: array, 1: array} [data kolom, data virtual (relasi)] */
    protected function validated(Request $request, ?int $id): array
    {
        $table = (new ($this->cfg['model'])())->getTable();
        $pk = (new ($this->cfg['model'])())->getKeyName();
        $rules = [];

        foreach ($this->cfg['fields'] as $name => $f) {
            $r = $f['rules'] ?? 'nullable';
            $r = is_array($r) ? $r : explode('|', $r);

            if (! empty($f['required_on_create'])) {
                array_unshift($r, $id ? 'nullable' : 'required');
            }
            if (! empty($f['unique'])) {
                $r[] = Rule::unique($table, $name)->ignore($id, $pk);
            }

            $rules[$name] = $r;

            if (! empty($f['item_rules'])) {
                $rules["$name.*"] = $f['item_rules'];
            }
        }

        $validated = $request->validate($rules);

        // Aturan bisnis tambahan (butuh lebih dari satu field / query).
        $errors = match ($this->key) {
            'jadwal_pelajaran' => $this->checkJadwal($validated, $id),
            'penugasan_perwakilan_kelas' => $this->checkPerwakilan($validated),
            'ketidakhadiran_guru' => $this->checkKetidakhadiran($validated),
            'pengguna' => $this->checkPengguna($validated, $id),
            'agenda' => AgendaRules::periksa($validated, $id),
            default => [],
        };
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $virtual = [];
        foreach ($this->cfg['fields'] as $name => $f) {
            $type = $f['type'] ?? 'text';

            if (! empty($f['virtual'])) {
                $ids = array_map('intval', Arr::pull($validated, $name, []) ?? []);
                // Hanya izinkan opsi yang boleh dilihat/dipilih oleh pengguna ini.
                $virtual[$name] = array_values(array_intersect($ids, array_keys($this->options($f))));
            } elseif ($type === 'password' && blank($validated[$name] ?? null)) {
                unset($validated[$name]);
            } elseif ($type === 'file') {
                if ($request->hasFile($name)) {
                    $validated[$name] = $request->file($name)->store($f['dir'], 'public');
                } else {
                    unset($validated[$name]);
                }
            }
        }

        return [$validated, $virtual];
    }

    protected function syncVirtual(Model $model, array $virtual): void
    {
        foreach ($virtual as $name => $ids) {
            $f = $this->cfg['fields'][$name];

            // Relasi yang opsinya dikecualikan dari form (mis. peran Super Admin/Admin/
            // Kepala Sekolah) tidak boleh terlepas saat akun diubah lewat form.
            $dipertahankan = [];
            if (! empty($f['options']['exclude'])) {
                $kolomLabel = (array) $f['options']['label'];
                $dipertahankan = $model->{$f['relation']}()->get()
                    ->filter(fn ($m) => in_array($m->{$kolomLabel[0]}, $f['options']['exclude'], true))
                    ->pluck($f['relation_key'])
                    ->all();
            }

            $model->{$f['relation']}()->sync(array_values(array_unique(array_merge($ids, $dipertahankan))));
        }
    }

    // ----------------------------------------------------- ATURAN BISNIS
    /** Cegah jadwal aktif yang bentrok untuk kelas yang sama atau guru yang sama. */
    protected function checkJadwal(array $d, ?int $id): array
    {
        if (empty($d['status_aktif'])) {
            return [];
        }

        $errors = [];
        foreach (['id_kelas' => 'Kelas', 'id_guru' => 'Guru'] as $col => $label) {
            $q = JadwalPelajaran::query()
                ->where('status_aktif', true)
                ->where('id_tahun_ajaran', $d['id_tahun_ajaran'])
                ->where($col, $d[$col])
                ->where('hari', $d['hari'])
                ->where('jam_ke_mulai', '<=', $d['jam_ke_selesai'])
                ->where('jam_ke_selesai', '>=', $d['jam_ke_mulai'])
                ->where('berlaku_mulai', '<=', $d['berlaku_sampai'] ?? '9999-12-31')
                ->where(fn ($w) => $w->whereNull('berlaku_sampai')
                    ->orWhere('berlaku_sampai', '>=', $d['berlaku_mulai']));

            if ($id) {
                $q->where('id_jadwal', '!=', $id);
            }
            if ($q->exists()) {
                $errors[$col] = "$label sudah memiliki jadwal aktif yang bentrok pada hari, jam pelajaran, dan periode tersebut.";
            }
        }

        return $errors;
    }

    protected function checkPerwakilan(array $d): array
    {
        $cocok = Siswa::where('id_siswa', $d['id_siswa'])->where('id_kelas', $d['id_kelas'])->exists();

        return $cocok ? [] : ['id_siswa' => 'Siswa yang dipilih tidak terdaftar pada kelas tersebut.'];
    }

    /**
     * Akun harus punya minimal satu peran. Akun sistem (Super Admin/Admin/Kepala Sekolah)
     * dibuat lewat seeder dan tetap memegang perannya walau form tidak mencentang apa pun.
     */
    protected function checkPengguna(array $d, ?int $id): array
    {
        // Hanya peran yang boleh dipilih lewat form yang dihitung.
        $boleh = array_keys($this->options($this->cfg['fields']['peran']));
        if (array_intersect(array_map('intval', (array) ($d['peran'] ?? [])), $boleh)) {
            return [];
        }

        if ($id) {
            $akun = Pengguna::with('peran')->find($id);
            if ($akun && $akun->hasRole(...($this->cfg['protected_roles'] ?? []))) {
                return [];
            }
        }

        return ['peran' => 'Pilih minimal satu peran untuk akun ini.'];
    }

    protected function checkKetidakhadiran(array $d): array
    {
        $mulai = $d['waktu_mulai'] ?? null;
        $selesai = $d['waktu_selesai'] ?? null;

        if (($mulai xor $selesai)) {
            return ['waktu_selesai' => 'Waktu mulai dan waktu selesai harus diisi berpasangan.'];
        }
        if ($mulai && $selesai && $d['tanggal_mulai'] === $d['tanggal_selesai'] && $selesai <= $mulai) {
            return ['waktu_selesai' => 'Waktu selesai harus setelah waktu mulai.'];
        }

        return [];
    }

    // ---------------------------------------------------------------- DETAIL
    /** @return array<int, array{label: string, html: string, wide?: bool}> */
    protected function detailRows(Model $model): array
    {
        $rows = [];

        // Resource pemantauan (read-only) tidak punya form: tampilkan kolom daftarnya.
        if (empty($this->cfg['fields'])) {
            foreach ($this->cfg['columns'] as $col) {
                $rows[] = ['label' => $col['label'], 'html' => CrudFormatter::detail($model, $col)];
            }

            return $rows;
        }

        foreach ($this->cfg['fields'] as $name => $f) {
            $type = $f['type'] ?? 'text';
            if ($type === 'password') {
                continue; // kata sandi tidak pernah ditampilkan
            }

            $rows[] = [
                'label' => $f['label'],
                'html' => $this->detailValue($model, $name, $f),
                'wide' => in_array($type, ['textarea', 'checkboxes', 'file'], true),
            ];
        }

        return $rows;
    }

    /** Nilai satu field untuk halaman detail (HTML yang sudah di-escape). */
    protected function detailValue(Model $model, string $name, array $f): string
    {
        $type = $f['type'] ?? 'text';
        $kosong = '<span class="text-slate-400">—</span>';

        if (! empty($f['virtual'])) {
            $label = (array) ($f['options']['label'] ?? []);
            $items = $model->{$f['relation']}
                ->map(fn ($m) => collect($label)->map(fn ($c) => $m->{$c})->implode(' - '))
                ->filter()->all();

            return $items ? e(implode(', ', $items)) : $kosong;
        }

        $v = $model->{$name};
        if ($v === null || $v === '') {
            return $kosong;
        }

        return match ($type) {
            'checkbox' => $v
                ? '<span class="badge ok">Aktif</span>'
                : '<span class="badge off">Nonaktif</span>',
            'select' => e($this->selectLabel($f, $v)),
            'date' => e(Carbon::parse($v)->format('d/m/Y')),
            'time' => e(substr((string) $v, 0, 5)),
            'textarea' => nl2br(e((string) $v)),
            'file' => '<a href="' . e(Storage::disk('public')->url($v))
                . '" target="_blank" class="font-semibold text-[#0066FF] hover:underline">Lihat berkas</a>',
            default => e((string) $v),
        };
    }

    protected function selectLabel(array $f, mixed $value): string
    {
        $src = $f['options'] ?? [];

        if (isset($src['model'])) {
            $m = $src['model']::find($value);

            return $m
                ? collect((array) $src['label'])->map(fn ($c) => data_get($m, $c))->implode(' - ')
                : (string) $value;
        }

        $opsi = array_is_list($src) ? array_combine($src, $src) : $src;

        return (string) ($opsi[$value] ?? $value);
    }

    // ------------------------------------------------------------- LAIN-LAIN
    protected function isConstraintError(QueryException $e): bool
    {
        return in_array((string) $e->getCode(), ['23000', '23503'], true);
    }

    /** Akhir simpan: JSON untuk pop-up (flash dibawa ke halaman daftar), redirect untuk form biasa. */
    protected function selesai(string $resource, string $pesan): RedirectResponse|JsonResponse
    {
        if (request()->expectsJson()) {
            session()->flash('success', $pesan);

            return response()->json(['ok' => true, 'redirect' => Panel::route('crud.index', $resource)]);
        }

        return redirect(Panel::route('crud.index', $resource))->with('success', $pesan);
    }

    protected function queryError(QueryException $e, string $aksi): RedirectResponse|JsonResponse
    {
        if ($this->isConstraintError($e)) {
            $pesan = "Data tidak dapat $aksi: terdapat data kembar atau relasi yang tidak valid.";

            return request()->expectsJson()
                ? response()->json(['message' => $pesan], 422)
                : back()->withInput()->with('error', $pesan);
        }
        throw $e;
    }

    protected function log(string $aksi, Model $model, ?array $old, ?array $new): void
    {
        $hide = ['password', 'remember_token'];

        DB::table('log_aktivitas')->insert([
            'id_pengguna' => Auth::id(),
            'modul' => $this->cfg['title'],
            'aksi' => $aksi,
            'tabel_terkait' => $model->getTable(),
            'id_data_terkait' => $model->getKey(),
            'data_lama' => $old ? json_encode(Arr::except($old, $hide)) : null,
            'data_baru' => $new ? json_encode(Arr::except($new, $hide)) : null,
            'alamat_ip' => request()->ip(),
            'user_agent' => Str::limit((string) request()->userAgent(), 500, ''),
            'created_at' => now(),
        ]);
    }
}
