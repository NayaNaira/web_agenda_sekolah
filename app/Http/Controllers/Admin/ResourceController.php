<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Siswa;
use App\Support\CrudAccess;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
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

        if (! request()->routeIs('admin.crud.index')) {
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

        return view('admin.crud.index', [
            'resource' => $resource,
            'cfg' => $this->cfg,
            'rows' => $query->paginate(15)->withQueryString(),
            'term' => $term,
            'canWrite' => CrudAccess::canWrite($this->cfg, Auth::user()),
            'canExport' => (bool) Auth::user()?->isSuperAdmin(),
        ]);
    }

    // ---------------------------------------------------------------- CREATE
    public function create(string $resource)
    {
        $this->boot($resource);

        return $this->formView(new ($this->cfg['model'])());
    }

    public function store(Request $request, string $resource): RedirectResponse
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

        return redirect()->route('admin.crud.index', $resource)
            ->with('success', $this->cfg['title'] . ' berhasil ditambahkan.');
    }

    // ---------------------------------------------------------------- UPDATE
    public function edit(string $resource, int $id)
    {
        $this->boot($resource);
        $model = $this->find($id);

        return $this->formView($model);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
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

        return redirect()->route('admin.crud.index', $resource)
            ->with('success', $this->cfg['title'] . ' berhasil diperbarui.');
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

        return redirect()->route('admin.crud.index', $resource)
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

    protected function formView(Model $model)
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

        return view('admin.crud.form', [
            'resource' => $this->key,
            'cfg' => $this->cfg,
            'model' => $model,
            'options' => $options,
            'values' => $values,
            'hasFile' => count($this->fileFields()) > 0,
        ]);
    }

    protected function options(array $f): array
    {
        $src = $f['options'] ?? [];

        if (isset($src['model'])) {
            $labels = (array) $src['label'];
            $q = $src['model']::query();

            if (! empty($src['restrict_admin']) && ! Auth::user()->isSuperAdmin()) {
                $q->whereNotIn($labels[0], $src['restrict_admin']);
            }

            return $q->orderBy($labels[0])->get()
                ->mapWithKeys(fn ($m) => [
                    $m->getKey() => collect($labels)->map(fn ($c) => $m->{$c})->implode(' - '),
                ])->all();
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
            $model->{$this->cfg['fields'][$name]['relation']}()->sync($ids);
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

    // ------------------------------------------------------------- LAIN-LAIN
    protected function isConstraintError(QueryException $e): bool
    {
        return in_array((string) $e->getCode(), ['23000', '23503'], true);
    }

    protected function queryError(QueryException $e, string $aksi): RedirectResponse
    {
        if ($this->isConstraintError($e)) {
            return back()->withInput()->with('error',
                "Data tidak dapat $aksi: terdapat data kembar atau relasi yang tidak valid.");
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
