<?php

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KepalaSekolahController extends Controller
{
    public function index() { return view('kepala_sekolah.index', $this->snapshotHariIni()); }
    public function monitoring() { return view('kepala_sekolah.monitoring', $this->monitoringData() + $this->umum()); }
    public function rekapGuru() { return view('kepala_sekolah.rekap_guru', $this->rekapGuruData() + $this->umum()); }
    public function rekapKelas() { return view('kepala_sekolah.rekap_kelas', $this->rekapKelasData() + $this->umum()); }

    public function laporan(Request $r)
    {
        return view('kepala_sekolah.laporan', $this->laporanData() + $this->umum() + [
            'jenis' => $r->query('jenis', 'kelas') === 'guru' ? 'guru' : 'kelas',
            'target' => (string) $r->query('target', ''),
        ]);
    }

    public function unduh(Request $r)
    {
        $d = $this->laporanData();
        $guru = $r->query('jenis') === 'guru';
        $target = (string) $r->query('target', '');
        $rows = collect($guru ? $d['laporanGuru'] : $d['laporanKelas'])
            ->when($target && !str_starts_with($target, 'Seluruh'), fn ($c) => $c->where('target', $target))->values();
        $judul = ($guru ? 'Rekap kehadiran guru ' : 'Rekap kehadiran kelas ') . $this->umum()['labelRentang'];
        $kepala = $guru ? ['Nama Guru', 'Hadir', 'Izin', 'Sakit', 'Dinas/Tugas', 'Tanpa keterangan', 'Persentase'] : ['Kelas', 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Persentase'];
        $keys = $guru ? ['target', 'hadir', 'izin', 'sakit', 'dinas', 'tanpa', 'persentase'] : ['target', 'hadir', 'izin', 'sakit', 'alpa', 'persentase'];

        if ($r->query('format') === 'pdf') {
            $data = ['judul' => $judul, 'kepala' => $kepala, 'rows' => $rows, 'keys' => $keys];
            if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
                return \Barryvdh\DomPDF\Facade\Pdf::loadView('kepala_sekolah.laporan_pdf', $data + ['cetak' => false])
                    ->download(Str::slug($judul) . '.pdf');
            }

            return view('kepala_sekolah.laporan_pdf', $data + ['cetak' => true]); // cetak -> "Simpan sebagai PDF"
        }

        return response()->streamDownload(function () use ($kepala, $rows, $judul, $keys) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [$judul]);
            fputcsv($out, $kepala);
            foreach ($rows as $x) fputcsv($out, array_map(fn ($k) => $x[$k], $keys));
            fclose($out);
        }, Str::slug($judul) . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ---------- helper ----------

    private function persen(int $bagian, int $total): string
    {
        return $total ? preg_replace('/,0$/', '', number_format($bagian / $total * 100, 1, ',', '.')) . '%' : '0%';
    }

    /** Rentang tanggal dari ?dari=&sampai= (default: awal bulan s.d. hari ini, maksimal 366 hari). */
    private function rentang(): array
    {
        $v = validator(request()->query(), ['dari' => 'nullable|date_format:Y-m-d', 'sampai' => 'nullable|date_format:Y-m-d']);
        $q = $v->fails() ? [] : $v->validated();
        $dari = Carbon::parse($q['dari'] ?? now()->startOfMonth())->startOfDay();
        $sampai = Carbon::parse($q['sampai'] ?? today())->startOfDay();
        if ($sampai->lt($dari)) [$dari, $sampai] = [$sampai, $dari];
        if ($dari->diffInDays($sampai) > 366) $dari = $sampai->copy()->subDays(366);

        return [$dari, $sampai];
    }

    private function umum(): array
    {
        [$dari, $sampai] = $this->rentang();
        $kelas = DB::table('kelas')->where('status_aktif', true)->orderBy('nama_kelas')->pluck('nama_kelas');

        return [
            'dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString(),
            'labelRentang' => $dari->copy()->locale('id')->translatedFormat('j M Y') . ' – ' . $sampai->copy()->locale('id')->translatedFormat('j M Y'),
            'daftarKelas' => $kelas->all(),
            'daftarTingkat' => DB::table('kelas')->where('status_aktif', true)->whereNotNull('tingkat')->distinct()->orderBy('tingkat')
                ->pluck('tingkat')->map(fn ($t) => (string) $t)->all(),
            'daftarGuru' => DB::table('guru')->where('status_aktif', true)->orderBy('nama_guru')->pluck('nama_guru')->all(),
            'hariIni' => now()->locale('id')->translatedFormat('l, d F Y'),
        ];
    }

    private function statusKehadiran(?string $s): string
    {
        $s = strtolower((string) $s);

        return match (true) {
            $s === 'hadir' => 'hadir',
            str_contains($s, 'izin') => 'izin',
            str_contains($s, 'sakit') => 'sakit',
            str_contains($s, 'dinas') || str_contains($s, 'tugas') => 'dinas',
            default => 'tanpa', // Tidak Hadir = tanpa keterangan
        };
    }

    // ---------- dashboard (hari ini) ----------

    private function snapshotHariIni(): array
    {
        $t = today()->toDateString();
        $g = ['hadir' => 0, 'izin' => 0, 'belum' => 0];
        foreach (DB::table('kehadiran_guru')->whereDate('tanggal', $t)->selectRaw('status, COUNT(*) as n')->groupBy('status')->get() as $r) {
            $j = $this->statusKehadiran($r->status);
            $g[match ($j) { 'hadir' => 'hadir', 'tanpa' => 'belum', default => 'izin' }] += $r->n;
        }
        $gt = array_sum($g);
        $p = DB::table('presensi_siswa as ps')->join('agenda as a', 'a.id_agenda', '=', 'ps.id_agenda')
            ->whereDate('a.tanggal', $t)->selectRaw('ps.status, COUNT(*) as n')->groupBy('ps.status')->pluck('n', 'status');
        $sh = (int) ($p['Hadir'] ?? 0);
        $st = (int) $p->sum();

        return ['hariIni' => now()->locale('id')->translatedFormat('l, d F Y'), 'snapshots' => [$t => [
            'guruPct' => $this->persen($g['hadir'], $gt), 'guruSub' => "{$g['hadir']} dari {$gt} sesi mengajar hadir",
            'siswaPct' => $this->persen($sh, $st), 'siswaSub' => "{$sh} dari {$st} catatan presensi",
            'agendaCount' => (string) DB::table('agenda')->whereDate('tanggal', $t)->count(),
            'hadir' => $g['hadir'], 'izin' => $g['izin'], 'belum' => $g['belum'],
            'kelas' => DB::table('kelas')->where('status_aktif', true)->count(),
        ]]];
    }

    // ---------- monitoring agenda ----------

    private function monitoringData(): array
    {
        [$dari, $sampai] = $this->rentang();
        $jam = fn ($r) => "{$r->jam_ke_mulai}–{$r->jam_ke_selesai}";
        $baris = [];
        $terisi = [];

        $ada = DB::table('agenda as a')->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal')
            ->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')
            ->join('guru as g', 'g.id_guru', '=', 'jp.id_guru')
            ->whereDate('a.tanggal', '>=', $dari)->whereDate('a.tanggal', '<=', $sampai)
            ->select('a.id_jadwal', 'a.tanggal', 'a.materi', 'a.catatan', 'a.status', 'jp.jam_ke_mulai', 'jp.jam_ke_selesai',
                'k.nama_kelas', 'k.tingkat', 'mp.nama_mapel', 'g.nama_guru')->get();
        foreach ($ada as $r) {
            $t = Carbon::parse($r->tanggal)->locale('id');
            $terisi[$r->id_jadwal . '|' . $t->toDateString()] = true;
            $status = match ($r->status) { 'Sudah Diisi' => 'Tersimpan', 'Perlu Perbaikan' => 'Menunggu', default => 'Belum diisi' };
            $baris[] = ['iso' => $t->toDateString(), 'tanggal' => $t->translatedFormat('d M Y'), 'bulan' => '', 'tingkat' => [(string) $r->tingkat],
                'guru' => $r->nama_guru, 'kelas' => $r->nama_kelas, 'mapel' => $r->nama_mapel, 'jam' => $jam($r),
                'materi' => $r->materi ?: '-', 'status' => $status,
                'catatan' => $r->catatan ?: ($status === 'Menunggu' ? 'Agenda perlu diperbaiki guru.' : ($status === 'Belum diisi' ? 'Agenda masih berupa draf.' : '-'))];
        }

        // jadwal yang sudah lewat tapi belum ada agenda sama sekali
        $jadwal = DB::table('jadwal_pelajaran as jp')->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')
            ->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')->join('guru as g', 'g.id_guru', '=', 'jp.id_guru')
            ->where('jp.status_aktif', true)->select('jp.*', 'k.nama_kelas', 'k.tingkat', 'mp.nama_mapel', 'g.nama_guru')->get();
        $akhir = $sampai->lt(today()) ? $sampai->copy()->addDay() : today();
        for ($d = $dari->copy(); $d->lt($akhir); $d->addDay()) {
            $hari = $d->copy()->locale('id')->dayName;
            foreach ($jadwal->where('hari', $hari) as $r) {
                if (isset($terisi[$r->id_jadwal . '|' . $d->toDateString()])) continue;
                if ($d->lt(Carbon::parse($r->berlaku_mulai)) || ($r->berlaku_sampai && $d->gt(Carbon::parse($r->berlaku_sampai)))) continue;
                $t = $d->copy()->locale('id');
                $baris[] = ['iso' => $t->toDateString(), 'tanggal' => $t->translatedFormat('d M Y'), 'bulan' => '', 'tingkat' => [(string) $r->tingkat],
                    'guru' => $r->nama_guru, 'kelas' => $r->nama_kelas, 'mapel' => $r->nama_mapel, 'jam' => $jam($r),
                    'materi' => '-', 'status' => 'Belum diisi', 'catatan' => 'Belum ada input agenda dari guru.'];
            }
        }

        return ['agendaRows' => collect($baris)->sortByDesc('iso')->values()->map(fn ($b, $i) => ['id' => $i + 1] + $b)->all()];
    }

    // ---------- rekap guru (satu baris per guru untuk rentang terpilih) ----------

    private function rekapGuruData(): array
    {
        [$dari, $sampai] = $this->rentang();
        $label = $this->umum()['labelRentang'];
        $rows = DB::table('kehadiran_guru as kg')->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'kg.id_jadwal')
            ->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')
            ->join('guru as g', 'g.id_guru', '=', 'kg.id_guru_terjadwal')
            ->whereDate('kg.tanggal', '>=', $dari)->whereDate('kg.tanggal', '<=', $sampai)
            ->select('g.nama_guru', 'kg.status', 'kg.keterangan', 'k.nama_kelas', 'k.tingkat', 'mp.nama_mapel')->get();

        $hasil = $rows->groupBy('nama_guru')->map(function ($g, $nama) use ($label) {
            $c = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'dinas' => 0, 'tanpa' => 0];
            foreach ($g as $r) $c[$this->statusKehadiran($r->status)]++;
            $ket = $g->filter(fn ($r) => $this->statusKehadiran($r->status) !== 'hadir' && $r->keterangan)->pluck('keterangan')->unique()->take(2)->implode('; ');
            $total = $g->count();

            return ['nama' => $nama, 'bulan' => $label,
                'tingkat' => $g->pluck('tingkat')->map(fn ($t) => (string) $t)->unique()->values()->all(),
                'kelas' => $g->pluck('nama_kelas')->unique()->sort()->implode(', '), 'mapel' => $g->pluck('nama_mapel')->unique()->implode(', '),
                'hadir' => $c['hadir'], 'izin' => $c['izin'], 'sakit' => $c['sakit'], 'dinas' => $c['dinas'], 'tanpa' => $c['tanpa'],
                'persentase' => $this->persen($c['hadir'], $total),
                'catatan' => $ket ?: ($c['hadir'] === $total ? 'Seluruh sesi mengajar terlaksana.' : 'Ada sesi yang belum tercatat hadir.')];
        })->sortBy('nama')->values()->map(fn ($b, $i) => ['id' => $i + 1] + $b)->all();

        return ['guruRows' => $hasil];
    }

    // ---------- rekap kelas (satu baris per kelas untuk rentang terpilih) ----------

    private function rekapKelasData(): array
    {
        [$dari, $sampai] = $this->rentang();
        $label = $this->umum()['labelRentang'];
        $rows = DB::table('presensi_siswa as ps')->join('agenda as a', 'a.id_agenda', '=', 'ps.id_agenda')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal')->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')
            ->whereDate('a.tanggal', '>=', $dari)->whereDate('a.tanggal', '<=', $sampai)
            ->selectRaw('k.nama_kelas, ps.status, COUNT(*) as n')->groupBy('k.nama_kelas', 'ps.status')->get()->groupBy('nama_kelas');

        $hasil = DB::table('kelas')->where('status_aktif', true)->orderBy('nama_kelas')->get()->map(function ($kls) use ($rows, $label) {
            $nama = $kls->nama_kelas;
            $g = $rows->get($nama, collect());
            $n = fn ($s) => (int) ($g->firstWhere('status', $s)->n ?? 0) + ($s === 'Izin' ? (int) ($g->firstWhere('status', 'Dispen')->n ?? 0) : 0); // Dispen dihitung bersama Izin
            $total = (int) $g->sum('n');

            return ['kelas' => $nama, 'tingkat' => [(string) $kls->tingkat], 'bulan' => $label, 'wali' => '-', 'hadir' => $n('Hadir'), 'izin' => $n('Izin'), 'sakit' => $n('Sakit'),
                'alpa' => $n('Alpa'), 'kehadiran' => $this->persen($n('Hadir'), $total),
                'catatan' => $total ? "{$n('Izin')} izin, {$n('Sakit')} sakit, {$n('Alpa')} alpa dari {$total} catatan presensi." : 'Belum ada presensi pada rentang ini.'];
        })->values()->map(fn ($b, $i) => ['id' => $i + 1] + $b)->all();

        return ['kelasRows' => $hasil];
    }

    // ---------- laporan ----------

    private function laporanData(): array
    {
        [$dari, $sampai] = $this->rentang();
        $kelas = DB::table('presensi_siswa as ps')->join('agenda as a', 'a.id_agenda', '=', 'ps.id_agenda')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal')->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')
            ->whereDate('a.tanggal', '>=', $dari)->whereDate('a.tanggal', '<=', $sampai)
            ->selectRaw('k.nama_kelas as target, ps.status, COUNT(*) as n')->groupBy('target', 'ps.status')->get()->groupBy('target')
            ->map(function ($g, $t) {
                $n = fn ($s) => (int) ($g->firstWhere('status', $s)->n ?? 0) + ($s === 'Izin' ? (int) ($g->firstWhere('status', 'Dispen')->n ?? 0) : 0); // Dispen dihitung bersama Izin

                return ['target' => $t, 'hadir' => $n('Hadir'), 'izin' => $n('Izin'), 'sakit' => $n('Sakit'), 'alpa' => $n('Alpa'),
                    'persentase' => $this->persen($n('Hadir'), $g->sum('n'))];
            })->sortBy('target')->values()->all();
        $guru = DB::table('kehadiran_guru as kg')->join('guru as g', 'g.id_guru', '=', 'kg.id_guru_terjadwal')
            ->whereDate('kg.tanggal', '>=', $dari)->whereDate('kg.tanggal', '<=', $sampai)->select('g.nama_guru', 'kg.status')->get()
            ->groupBy('nama_guru')->map(function ($g, $t) {
                $c = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'dinas' => 0, 'tanpa' => 0];
                foreach ($g as $r) $c[$this->statusKehadiran($r->status)]++;

                return ['target' => $t, 'hadir' => $c['hadir'], 'izin' => $c['izin'], 'sakit' => $c['sakit'], 'dinas' => $c['dinas'], 'tanpa' => $c['tanpa'],
                    'persentase' => $this->persen($c['hadir'], $g->count())];
            })->sortBy('target')->values()->all();

        return ['laporanKelas' => $kelas, 'laporanGuru' => $guru];
    }
}