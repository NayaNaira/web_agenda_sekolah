<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatImporEkspor;
use App\Support\CrudAccess;
use App\Support\CrudFormatter;
use App\Support\CrudQuery;
use App\Support\ExcelImport;
use App\Support\ImportException;
use App\Support\XlsxFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Impor/ekspor Excel. Hanya Super Admin (dijaga middleware di route
 * dan dicek ulang di sini).
 */
class ExcelController extends Controller
{
    protected const MAX_EXPORT = 20000;
    protected const XLSX = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

    protected function resolve(string $resource): array
    {
        $cfg = config("crud.$resource");
        abort_unless($cfg, 404);
        abort_unless(
            Auth::user()?->isSuperAdmin() && CrudAccess::canView($cfg, Auth::user()),
            403,
            'Impor dan ekspor hanya dapat dilakukan oleh Super Admin.'
        );

        return $cfg;
    }

    // ---------------------------------------------------------------- EKSPOR
    public function export(Request $request, string $resource)
    {
        $cfg = $this->resolve($resource);
        $term = trim((string) $request->query('q'));

        $rows = CrudQuery::build($cfg, $term)->limit(self::MAX_EXPORT + 1)->get();

        if ($rows->count() > self::MAX_EXPORT) {
            return back()->with('error', 'Data terlalu banyak untuk satu berkas (maksimal ' . number_format(self::MAX_EXPORT, 0, ',', '.') . ' baris). Persempit dengan kolom pencarian.');
        }

        $data = [array_column($cfg['columns'], 'label')];
        foreach ($rows as $row) {
            $line = [];
            foreach ($cfg['columns'] as $col) {
                $line[] = CrudFormatter::plain($row, $col);
            }
            $data[] = $line;
        }

        $filename = Str::slug($cfg['title']) . '-' . now()->format('Ymd-His') . '.xlsx';
        $tmp = XlsxFile::write([['title' => $cfg['title'], 'rows' => $data]]);

        $this->catat('Ekspor', $cfg['title'], $filename, $rows->count(), 'Berhasil',
            $term !== '' ? "Filter pencarian: {$term}" : null);

        return response()->download($tmp, $filename, ['Content-Type' => self::XLSX])->deleteFileAfterSend(true);
    }

    // -------------------------------------------------------------- TEMPLATE
    public function template(string $resource)
    {
        $cfg = $this->resolve($resource);
        abort_unless(isset($cfg['import']), 404);

        $columns = $cfg['import']['columns'];

        $guide = [['Kolom', 'Wajib diisi', 'Keterangan']];
        foreach ($columns as $col) {
            $guide[] = [
                $col['header'],
                ExcelImport::isRequired($cfg, $col) ? 'Ya' : 'Tidak',
                $col['hint'] ?? '',
            ];
        }
        $guide[] = ['', '', ''];
        $guide[] = ['Cara pakai', '', 'Isi data mulai baris 2 pada sheet "Data". Jangan ubah nama kolom di baris 1.'];
        $guide[] = ['Tanggal', '', 'Tulis dengan format 31/12/2026 atau 2026-12-31.'];
        $guide[] = ['Kolom Aktif', '', 'Tulis Ya atau Tidak. Dikosongkan berarti Ya (data baru) atau tidak diubah (data lama).'];
        if (! empty($cfg['import']['key'])) {
            $keyLabels = collect($cfg['import']['columns'])
                ->whereIn('field', $cfg['import']['key'])->pluck('header')->implode(' + ');
            $guide[] = ['Data lama', '', "Jika {$keyLabels} sudah ada di sistem, datanya DIPERBARUI. Jika belum ada, dibuat baru."];
        } else {
            $guide[] = ['Data lama', '', 'Semua baris dibuat sebagai data baru. Jadwal yang bentrok akan ditolak.'];
        }
        $guide[] = ['Batas', '', 'Maksimal ' . ExcelImport::MAX_ROWS . ' baris dan 5 MB per berkas.'];

        $tmp = XlsxFile::write([
            ['title' => 'Data', 'rows' => [array_column($columns, 'header')]],
            ['title' => 'Petunjuk', 'rows' => $guide],
        ]);

        return response()
            ->download($tmp, 'template-' . Str::slug($cfg['title']) . '.xlsx', ['Content-Type' => self::XLSX])
            ->deleteFileAfterSend(true);
    }

    // ----------------------------------------------------------------- IMPOR
    public function importForm(string $resource)
    {
        $cfg = $this->resolve($resource);
        abort_unless(isset($cfg['import']), 404);

        return view('admin.crud.import', [
            'resource' => $resource,
            'cfg' => $cfg,
            'result' => session('import_result'),
        ]);
    }

    public function import(Request $request, string $resource): RedirectResponse
    {
        $cfg = $this->resolve($resource);
        abort_unless(isset($cfg['import']), 404);

        $request->validate(
            ['berkas' => ['required', 'file', 'mimes:xlsx', 'max:5120']],
            [
                'berkas.required' => 'Pilih berkas Excel terlebih dahulu.',
                'berkas.mimes' => 'Berkas harus berformat .xlsx.',
                'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
            ]
        );

        $file = $request->file('berkas');
        $nama = $file->getClientOriginalName();

        try {
            $res = (new ExcelImport($cfg))->run($file->getRealPath());
        } catch (ImportException $e) {
            $this->catat('Impor', $cfg['title'], $nama, 0, 'Gagal', $e->getMessage());

            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            $this->catat('Impor', $cfg['title'], $nama, 0, 'Gagal', 'Berkas tidak dapat dibaca.');

            return back()->with('error', 'Berkas tidak dapat dibaca. Pastikan berformat .xlsx dan tidak rusak.');
        }

        $sukses = $res['created'] + $res['updated'];
        $status = $res['failed'] === 0 ? 'Berhasil' : ($sukses === 0 ? 'Gagal' : 'Sebagian');

        $ket = "Baru: {$res['created']}, diperbarui: {$res['updated']}, gagal: {$res['failed']}.";
        if ($res['errors']) {
            $ket .= ' Contoh: baris ' . $res['errors'][0][0] . ' — ' . $res['errors'][0][1];
        }

        $this->catat('Impor', $cfg['title'], $nama, $sukses, $status, Str::limit($ket, 1000, ''));

        return redirect()->route('admin.crud.import', $resource)->with('import_result', $res);
    }

    protected function catat(string $aksi, string $modul, string $nama, int $jumlah, string $status, ?string $ket): void
    {
        RiwayatImporEkspor::create([
            'id_pengguna' => Auth::id(),
            'jenis_aksi' => $aksi,
            'nama_modul' => $modul,
            'format_berkas' => 'xlsx',
            'nama_berkas' => Str::limit($nama, 255, ''),
            'jumlah_data' => $jumlah,
            'status' => $status,
            'keterangan' => $ket,
        ]);
    }
}
