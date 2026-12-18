<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatImporEkspor;
use App\Support\CrudAccess;
use App\Support\Panel;
use App\Support\CrudFormatter;
use App\Support\CrudQuery;
use App\Support\ExcelImport;
use App\Support\ImportException;
use App\Support\XlsxFile;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Impor (Excel/CSV) dan ekspor (Excel/CSV/PDF). Hanya untuk peran yang boleh mengubah data
 * resource terkait (lihat CrudAccess::canImport dan CrudAccess::canExport).
 *
 * Impor berjalan dua tahap lewat pop-up: periksa() memvalidasi berkas tanpa menyimpan,
 * lalu import() menyimpan datanya.
 */
class ExcelController extends Controller
{
    protected const MAX_EXPORT = 20000;

    // PDF dirender di memori (HTML -> PDF), jadi batasnya jauh lebih kecil.
    protected const MAX_EXPORT_PDF = 1000;

    // Titik koma agar langsung terbaca rapi di Excel dengan pengaturan regional Indonesia.
    protected const CSV_DELIMITER = ';';

    protected const FORMATS = ['xlsx', 'csv', 'pdf'];
    protected const XLSX = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

    /** @param  'export'|'import'  $kemampuan */
    protected function resolve(string $resource, string $kemampuan = 'export'): array
    {
        $cfg = config("crud.$resource");
        abort_unless($cfg, 404);

        if ($kemampuan === 'import') {
            abort_unless(isset($cfg['import']), 404);
            abort_unless(
                CrudAccess::canImport($cfg, Auth::user()),
                403,
                'Anda tidak memiliki akses impor untuk data ini.'
            );
        } else {
            abort_unless(
                CrudAccess::canExport($cfg, Auth::user()),
                403,
                'Anda tidak memiliki akses ekspor untuk data ini.'
            );
        }

        return $cfg;
    }

    /**
     * Buang keluaran yang sudah terlanjur tertulis (spasi, baris kosong, atau peringatan PHP)
     * sebelum berkas biner dikirim. Satu karakter liar saja sudah merusak berkas .xlsx dan .pdf.
     */
    protected function bersihkanBuffer(): void
    {
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }
    }

    // ---------------------------------------------------------------- EKSPOR
    // GET /admin/{resource}/export?format=xlsx|csv|pdf&q=...  (default: xlsx)
    public function export(Request $request, string $resource)
    {
        $cfg = $this->resolve($resource);
        $format = strtolower((string) $request->query('format', 'xlsx'));
        abort_unless(in_array($format, self::FORMATS, true), 404);

        if ($format === 'pdf' && ! class_exists(Dompdf::class)) {
            return $this->tolak($request, 'Ekspor PDF belum bisa dipakai karena pustaka Dompdf belum terpasang. '
                . 'Jalankan "composer require dompdf/dompdf" di folder proyek, lalu coba lagi.');
        }

        $term = trim((string) $request->query('q'));
        $max = $format === 'pdf' ? self::MAX_EXPORT_PDF : self::MAX_EXPORT;

        $rows = CrudQuery::build($cfg, $term)->limit($max + 1)->get();

        if ($rows->count() > $max) {
            $saran = $format === 'pdf' ? ' atau gunakan Ekspor Excel/CSV' : '';

            return $this->tolak($request, 'Data terlalu banyak untuk satu berkas ' . strtoupper($format)
                . ' (maksimal ' . number_format($max, 0, ',', '.') . ' baris). Persempit dengan kolom pencarian' . $saran . '.');
        }

        $headers = array_column($cfg['columns'], 'label');
        $lines = [];
        foreach ($rows as $row) {
            $line = [];
            foreach ($cfg['columns'] as $col) {
                $line[] = CrudFormatter::plain($row, $col);
            }
            $lines[] = $line;
        }

        $filename = Str::slug($cfg['title']) . '-' . now()->format('Ymd-His') . '.' . $format;
        $ket = $term !== '' ? "Filter pencarian: {$term}" : null;

        try {
            $response = match ($format) {
                'csv' => $this->csvResponse($headers, $lines, $filename),
                'pdf' => $this->pdfResponse($cfg['title'], $headers, $lines, $term, $filename),
                default => $this->xlsxResponse($cfg['title'], $headers, $lines, $filename),
            };
        } catch (\Throwable $e) {
            report($e);
            $this->catat('Ekspor', $cfg['title'], $filename, 0, 'Gagal', 'Berkas gagal dibuat.', $format);

            return $this->tolak($request, 'Berkas ' . strtoupper($format) . ' gagal dibuat. Silakan coba lagi.');
        }

        $this->catat('Ekspor', $cfg['title'], $filename, $rows->count(), 'Berhasil', $ket, $format);
        $this->bersihkanBuffer();

        return $response;
    }

    /** Penolakan ekspor: JSON untuk pop-up (fetch), redirect berpesan untuk akses langsung. */
    protected function tolak(Request $request, string $pesan)
    {
        return $request->expectsJson() ? $this->galat($pesan) : back()->with('error', $pesan);
    }

    protected function xlsxResponse(string $title, array $headers, array $lines, string $filename)
    {
        $tmp = XlsxFile::write([['title' => $title, 'rows' => array_merge([$headers], $lines)]]);

        return response()->download($tmp, $filename, ['Content-Type' => self::XLSX])->deleteFileAfterSend(true);
    }

    protected function csvResponse(array $headers, array $lines, string $filename)
    {
        return response()->streamDownload(function () use ($headers, $lines) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 agar Excel membaca huruf dengan benar.

            fputcsv($out, $headers, self::CSV_DELIMITER, '"', '', "\r\n");
            foreach ($lines as $line) {
                fputcsv($out, array_map([$this, 'csvSafe'], $line), self::CSV_DELIMITER, '"', '', "\r\n");
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Cegah CSV/formula injection: sel teks yang diawali = + - @ dianggap rumus oleh Excel. */
    protected function csvSafe(mixed $value): mixed
    {
        if (is_string($value) && preg_match('/^[=+\-@\t\r]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }

    protected function pdfResponse(string $title, array $headers, array $lines, string $term, string $filename)
    {
        $html = view('admin.crud.pdf', [
            'title' => $title,
            'headers' => $headers,
            'lines' => $lines,
            'term' => $term,
            'user' => Auth::user()?->nama_lengkap,
            'printedAt' => now(),
            'appName' => 'E-Agenda Sekolah',
        ])->render();

        $fontDir = storage_path('fonts');
        File::ensureDirectoryExists($fontDir);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans'); // mendukung karakter Unicode
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('fontDir', $fontDir);
        $options->set('fontCache', $fontDir);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', count($headers) > 5 ? 'landscape' : 'portrait');
        $dompdf->render();

        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('DejaVu Sans');
        $canvas->page_text(
            $canvas->get_width() - 120,
            $canvas->get_height() - 26,
            'Halaman {PAGE_NUM} dari {PAGE_COUNT}',
            $font,
            8,
            [0.45, 0.45, 0.45]
        );

        $pdf = $dompdf->output();

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf;
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    // -------------------------------------------------------------- TEMPLATE
    // GET /admin/{resource}/template?format=xlsx|csv  (default: xlsx)
    public function template(Request $request, string $resource)
    {
        $cfg = $this->resolve($resource, 'import');

        $columns = $cfg['import']['columns'];

        if (strtolower((string) $request->query('format')) === 'csv') {
            return $this->csvResponse(
                array_column($columns, 'header'),
                [],
                'template-' . Str::slug($cfg['title']) . '.csv'
            );
        }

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
            $keyLabels = $cfg['import']['key_label'] ?? collect($cfg['import']['columns'])
                ->whereIn('field', $cfg['import']['key'])->pluck('header')->implode(' + ');
            $guide[] = ['Data lama', '', "Jika {$keyLabels} sudah ada di sistem, datanya DIPERBARUI. Jika belum ada, dibuat baru."];
        } else {
            $guide[] = ['Data lama', '', 'Semua baris dibuat sebagai data baru. Jadwal yang bentrok akan ditolak.'];
        }
        $guide[] = ['Batas', '', 'Maksimal ' . ExcelImport::maxRowsFor($cfg) . ' baris dan 5 MB per berkas.'];

        $tmp = XlsxFile::write([
            ['title' => 'Data', 'rows' => [array_column($columns, 'header')]],
            ['title' => 'Petunjuk', 'rows' => $guide],
        ]);

        $this->bersihkanBuffer();

        return response()
            ->download($tmp, 'template-' . Str::slug($cfg['title']) . '.xlsx', ['Content-Type' => self::XLSX])
            ->deleteFileAfterSend(true);
    }

    // ----------------------------------------------------------------- IMPOR
    // Impor kini berupa pop-up di halaman daftar; alamat lama diarahkan ke sana
    // dan pop-upnya langsung dibuka.
    public function importForm(string $resource)
    {
        $this->resolve($resource, 'import');

        return redirect(Panel::route('crud.index', $resource) . '?impor=1');
    }

    /**
     * Tahap 1-2 pop-up. POST /{resource}/import/periksa
     *  - tahap=hitung   : cek kolom + hitung jumlah baris ("File Excel dipilih")
     *  - tahap=validasi : validasi semua baris tanpa menyimpan ("Validasi file")
     */
    public function periksa(Request $request, string $resource): JsonResponse
    {
        $cfg = $this->resolve($resource, 'import');
        $this->validasiBerkas($request);

        $file = $request->file('berkas');
        $format = strtolower($file->getClientOriginalExtension()) === 'csv' ? 'csv' : 'xlsx';
        $impor = new ExcelImport($cfg);

        @set_time_limit(300);

        try {
            if ($request->input('tahap') === 'hitung') {
                return response()->json([
                    'ok' => true,
                    'total' => $impor->preview($file->getRealPath(), $format),
                    'maks' => ExcelImport::maxRowsFor($cfg),
                ]);
            }

            $res = $impor->run($file->getRealPath(), $format, true);
        } catch (ImportException $e) {
            return $this->galat($e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return $this->galat('Berkas tidak dapat dibaca. Pastikan berformat .xlsx atau .csv dan tidak rusak.');
        }

        return response()->json($this->ringkas($cfg, $res));
    }

    /** Tahap 3 pop-up: simpan data. POST /{resource}/import */
    public function import(Request $request, string $resource)
    {
        $cfg = $this->resolve($resource, 'import');
        $this->validasiBerkas($request);

        $file = $request->file('berkas');
        $nama = $file->getClientOriginalName();
        $format = strtolower($file->getClientOriginalExtension()) === 'csv' ? 'csv' : 'xlsx';

        @set_time_limit(300);

        try {
            $res = (new ExcelImport($cfg))->run($file->getRealPath(), $format);
        } catch (ImportException $e) {
            $this->catat('Impor', $cfg['title'], $nama, 0, 'Gagal', $e->getMessage(), $format);

            return $request->expectsJson()
                ? $this->galat($e->getMessage())
                : back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            $this->catat('Impor', $cfg['title'], $nama, 0, 'Gagal', 'Berkas tidak dapat dibaca.', $format);
            $pesan = 'Berkas tidak dapat dibaca. Pastikan berformat .xlsx atau .csv dan tidak rusak.';

            return $request->expectsJson() ? $this->galat($pesan) : back()->with('error', $pesan);
        }

        $sukses = $res['created'] + $res['updated'];
        $status = $res['failed'] === 0 ? 'Berhasil' : ($sukses === 0 ? 'Gagal' : 'Sebagian');

        $ket = "Baru: {$res['created']}, diperbarui: {$res['updated']}, gagal: {$res['failed']}.";
        if ($res['errors']) {
            $ket .= ' Contoh: baris ' . $res['errors'][0][0] . ' — ' . $res['errors'][0][1];
        }

        $this->catat('Impor', $cfg['title'], $nama, $sukses, $status, Str::limit($ket, 1000, ''), $format);

        if ($request->expectsJson()) {
            return response()->json($this->ringkas($cfg, $res) + ['status' => $status]);
        }

        return redirect(Panel::route('crud.index', $resource))
            ->with($res['failed'] === 0 ? 'success' : 'error', 'Impor ' . Str::lower($cfg['title']) . ' selesai. ' . $ket);
    }

    protected function validasiBerkas(Request $request): void
    {
        $request->validate(
            ['berkas' => ['required', 'file', 'extensions:xlsx,csv', 'mimes:xlsx,csv,txt', 'max:5120']],
            [
                'berkas.required' => 'Pilih berkas Excel atau CSV terlebih dahulu.',
                'berkas.file' => 'Berkas gagal diunggah. Coba pilih ulang berkasnya.',
                'berkas.extensions' => 'Berkas harus berformat .xlsx atau .csv.',
                'berkas.mimes' => 'Isi berkas tidak sesuai dengan format .xlsx atau .csv.',
                'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
            ]
        );
    }

    /** Ringkasan hasil impor/pemeriksaan untuk pop-up. */
    protected function ringkas(array $cfg, array $res): array
    {
        return [
            'ok' => true,
            'total' => $res['total'],
            'baru' => $res['created'],
            'diperbarui' => $res['updated'],
            'valid' => $res['created'] + $res['updated'],
            'gagal' => $res['failed'],
            'kolom_nama' => ExcelImport::labelColumn($cfg)['header'],
            'masalah' => array_map(fn ($e) => [
                'baris' => $e[0],
                'pesan' => $e[1],
                'nama' => $e[2] ?? '',
            ], $res['errors']),
        ];
    }

    protected function galat(string $pesan): JsonResponse
    {
        return response()->json(['ok' => false, 'message' => $pesan], 422);
    }

    protected function catat(string $aksi, string $modul, string $nama, int $jumlah, string $status, ?string $ket, string $format = 'xlsx'): void
    {
        RiwayatImporEkspor::create([
            'id_pengguna' => Auth::id(),
            'jenis_aksi' => $aksi,
            'nama_modul' => $modul,
            'format_berkas' => $format,
            'nama_berkas' => Str::limit($nama, 255, ''),
            'jumlah_data' => $jumlah,
            'status' => $status,
            'keterangan' => $ket,
        ]);
    }
}
