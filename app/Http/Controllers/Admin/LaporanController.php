<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Support\XlsxFile;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Laporan & ekspor: rekap kehadiran siswa per kelas atau kehadiran guru,
 * dengan filter kelas/guru dan rentang tanggal.
 */
class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $f = $this->filter($request);
        $hasil = $this->hitung($f);

        return view('admin.laporan', [
            'f' => $f,
            'judul' => $hasil['judul'],
            'headers' => $hasil['headers'],
            'rows' => $hasil['rows'],
            'kelasList' => DB::table('kelas')->where('status_aktif', true)->orderBy('nama_kelas')->pluck('nama_kelas', 'id_kelas'),
            'guruList' => DB::table('guru')->where('status_aktif', true)->orderBy('nama_guru')->pluck('nama_guru', 'id_guru'),
            'periode' => TahunAjaran::where('status_aktif', true)->first(),
            'labelRentang' => $this->labelRentang($f['dari'], $f['sampai']),
        ]);
    }

    public function unduh(Request $request)
    {
        $f = $this->filter($request);
        $format = $request->query('format') === 'pdf' ? 'pdf' : 'xlsx';
        $hasil = $this->hitung($f);

        $nama = Str::slug($hasil['judul']) . '-' . now()->format('Ymd-His') . '.' . $format;
        $headers = $hasil['headers'];
        $lines = array_map('array_values', $hasil['rows']);

        if ($format === 'xlsx') {
            $tmp = XlsxFile::write([['title' => $hasil['judul'], 'rows' => array_merge([$headers], $lines)]]);

            return response()->download($tmp, $nama, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        }

        $html = view('admin.crud.pdf', [
            'title' => $hasil['judul'],
            'headers' => $headers,
            'lines' => $lines,
            'term' => $this->labelRentang($f['dari'], $f['sampai']),
            'user' => Auth::user()?->nama_lengkap,
            'printedAt' => now(),
            'appName' => 'E-Agenda Sekolah',
        ])->render();

        $fontDir = storage_path('fonts');
        File::ensureDirectoryExists($fontDir);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('fontDir', $fontDir);
        $options->set('fontCache', $fontDir);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', count($headers) > 5 ? 'landscape' : 'portrait');
        $dompdf->render();
        $pdf = $dompdf->output();

        return response()->streamDownload(fn () => print($pdf), $nama, ['Content-Type' => 'application/pdf']);
    }

    // ------------------------------------------------------------------ HELPER
    /** @return array{jenis:string,target:string,dari:Carbon,sampai:Carbon} */
    protected function filter(Request $request): array
    {
        $v = validator($request->query(), [
            'jenis' => 'nullable|in:kelas,guru',
            'target' => 'nullable|integer',
            'dari' => 'nullable|date_format:Y-m-d',
            'sampai' => 'nullable|date_format:Y-m-d',
        ]);
        $q = $v->fails() ? [] : $v->validated();

        $dari = Carbon::parse(($q['dari'] ?? null) ?: now()->startOfMonth())->startOfDay();
        $sampai = Carbon::parse(($q['sampai'] ?? null) ?: today())->startOfDay();
        if ($sampai->lt($dari)) {
            [$dari, $sampai] = [$sampai, $dari];
        }
        if ($dari->diffInDays($sampai) > 366) {
            $dari = $sampai->copy()->subDays(366);
        }

        return [
            'jenis' => $q['jenis'] ?? 'kelas',
            'target' => (string) ($q['target'] ?? ''),
            'dari' => $dari,
            'sampai' => $sampai,
        ];
    }

    protected function labelRentang(Carbon $dari, Carbon $sampai): string
    {
        return $dari->locale('id')->translatedFormat('j F Y') . ' – ' . $sampai->locale('id')->translatedFormat('j F Y');
    }

    protected function persen(int $bagian, int $total): string
    {
        return $total ? number_format($bagian / $total * 100, 1, ',', '.') . '%' : '0%';
    }

    protected function hitung(array $f): array
    {
        return $f['jenis'] === 'guru' ? $this->rekapGuru($f) : $this->rekapKelas($f);
    }

    protected function rekapKelas(array $f): array
    {
        $q = DB::table('presensi_siswa as ps')
            ->join('agenda as a', 'a.id_agenda', '=', 'ps.id_agenda')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal')
            ->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')
            ->whereDate('a.tanggal', '>=', $f['dari'])->whereDate('a.tanggal', '<=', $f['sampai']);

        if ($f['target'] !== '') {
            $q->where('k.id_kelas', (int) $f['target']);
        }

        $data = $q->selectRaw('k.nama_kelas, ps.status, COUNT(*) as n')
            ->groupBy('k.nama_kelas', 'ps.status')->get()->groupBy('nama_kelas');

        $rows = [];
        foreach ($data->sortKeys() as $kelas => $g) {
            $n = fn (string $s) => (int) ($g->firstWhere('status', $s)->n ?? 0);
            $izin = $n('Izin') + $n('Dispen'); // Dispen dihitung bersama Izin
            $total = (int) $g->sum('n');

            $rows[] = [
                'kelas' => $kelas, 'hadir' => $n('Hadir'), 'izin' => $izin,
                'sakit' => $n('Sakit'), 'alpa' => $n('Alpa'), 'persen' => $this->persen($n('Hadir'), $total),
            ];
        }

        return [
            'judul' => 'Rekap kehadiran siswa per kelas',
            'headers' => ['Kelas', 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Persentase'],
            'rows' => $rows,
        ];
    }

    protected function rekapGuru(array $f): array
    {
        $q = DB::table('kehadiran_guru as kg')
            ->join('guru as g', 'g.id_guru', '=', 'kg.id_guru_terjadwal')
            ->whereDate('kg.tanggal', '>=', $f['dari'])->whereDate('kg.tanggal', '<=', $f['sampai']);

        if ($f['target'] !== '') {
            $q->where('g.id_guru', (int) $f['target']);
        }

        $rows = [];
        foreach ($q->select('g.nama_guru', 'kg.status')->get()->groupBy('nama_guru')->sortKeys() as $nama => $g) {
            $c = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'dinas' => 0, 'tanpa' => 0];
            foreach ($g as $r) {
                $s = strtolower((string) $r->status);
                $c[match (true) {
                    $s === 'hadir' => 'hadir',
                    str_contains($s, 'izin') => 'izin',
                    str_contains($s, 'sakit') => 'sakit',
                    str_contains($s, 'dinas') || str_contains($s, 'tugas') => 'dinas',
                    default => 'tanpa',
                }]++;
            }

            $rows[] = [
                'guru' => $nama, 'hadir' => $c['hadir'], 'izin' => $c['izin'], 'sakit' => $c['sakit'],
                'dinas' => $c['dinas'], 'tanpa' => $c['tanpa'], 'persen' => $this->persen($c['hadir'], $g->count()),
            ];
        }

        return [
            'judul' => 'Rekap kehadiran guru',
            'headers' => ['Guru', 'Hadir', 'Izin', 'Sakit', 'Dinas/Tugas', 'Tanpa keterangan', 'Persentase'],
            'rows' => $rows,
        ];
    }
}
