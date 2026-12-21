<?php

namespace App\Http\Controllers\PerwakilanKelas;

use App\Http\Controllers\Controller;
use App\Models\KehadiranGuru;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Agenda;
use Illuminate\Support\Facades\Storage;

class PerwakilanKelasController extends Controller
{
    public function index(Request $r)
    {
        $c = $this->konteks($r->query('tanggal'));
        $sesi = $this->sesi($c['kelas']->id_kelas, $c['tgl']);
        $jadwalHariIni = $sesi->map(fn ($s) => [
            'waktu' => $s['waktu'], 'judul' => "{$s['mapel']} · {$c['kelas']->nama_kelas}", 'sub' => "Jam ke-{$s['jam']} · {$s['guru']}",
            'status' => $s['status'] ?? 'Belum diisi',
        ])->values();
        $perlu = $sesi->first(fn ($s) => !$s['status']);

        return view('ketua_kelas.index', $c + [
            'jadwalHariIni' => $jadwalHariIni, 'jumlah' => $sesi->count(), 'totalJam' => $sesi->sum('durasi'),
            'terkonfirmasi' => $sesi->filter(fn ($s) => $s['status'])->count(), 'perluKonfirmasi' => $sesi->filter(fn ($s) => !$s['status'])->count(),
            'agendaBelum' => $sesi->filter(fn ($s) => !$s['punyaAgenda'])->count(),
            'banner' => $perlu ? "{$perlu['mapel']} · {$perlu['guru']} · {$c['kelas']->nama_kelas} · Jam ke-{$perlu['jam']}" : 'Semua pelajaran hari ini sudah dikonfirmasi.',
        ]);
    }

    public function konfirmasi(Request $r)
    {
        $c = $this->konteks(today()->toDateString());

        return view('ketua_kelas.konfirmasi', $c + ['sesi' => $this->sesi($c['kelas']->id_kelas, $c['tgl'])->values()]);
    }

    public function simpanKonfirmasi(Request $r)
    {
        $d = $r->validate([
            'id_jadwal' => ['required', 'integer'],
            'status' => ['required', 'in:Hadir,Izin,Sakit,Dinas/Tugas,Tidak Hadir'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        $c = $this->konteks(today()->toDateString());
        $s = $this->sesi($c['kelas']->id_kelas, $c['tgl'])->firstWhere('idJadwal', (int) $d['id_jadwal']);
        if (!$s) return response()->json(['message' => 'Jadwal tersebut bukan jadwal kelasmu hari ini.'], 422);

        KehadiranGuru::updateOrCreate(
            ['id_jadwal' => $s['idJadwal'], 'tanggal' => $c['tanggal']],
            ['id_guru_terjadwal' => $s['idGuru'], 'id_guru_aktual' => $d['status'] === 'Hadir' ? $s['idGuru'] : null,
             'status' => $d['status'], 'keterangan' => $d['catatan'] ?? null, 'dicatat_oleh' => $r->user()->id_pengguna]
        );

        return response()->json(['success' => true], 201);
    }

    
public function jadwal(Request $r)
{
    $c = $this->konteks(today()->toDateString());
    $mulai = now()->startOfMonth()->subMonths(2);

    $agendaRows = DB::table('agenda as a')
        ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal')
        ->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')
        ->join('guru as g', 'g.id_guru', '=', 'jp.id_guru')
        ->where('jp.id_kelas', $c['kelas']->id_kelas)
        ->whereDate('a.tanggal', '>=', $mulai)
        ->where('a.status', '!=', 'Draf')
        ->orderByDesc('a.tanggal')
        ->orderBy('jp.jam_ke_mulai')
        ->select(
            'a.id_agenda',
            'a.tanggal',
            'a.materi',
            'a.status',
            'jp.jam_ke_mulai',
            'jp.jam_ke_selesai',
            'mp.nama_mapel',
            'g.nama_guru'
        )
        ->get();

    $lampiranByAgenda = DB::table('lampiran_agenda')
        ->whereIn('id_agenda', $agendaRows->pluck('id_agenda'))
        ->get(['id_lampiran', 'id_agenda', 'nama_berkas'])
        ->groupBy('id_agenda');

    $rows = $agendaRows->map(function ($x) use ($lampiranByAgenda) {
        $t = Carbon::parse($x->tanggal)->locale('id');

        $lampiran = ($lampiranByAgenda->get($x->id_agenda) ?? collect())
            ->map(fn ($file) => [
                'nama' => $file->nama_berkas,
                'url' => route('kelas.lampiran.download', [
                    'id' => $x->id_agenda,
                    'idLampiran' => $file->id_lampiran,
                ]),
            ])
            ->values();

        return [
            'id' => $x->id_agenda,
            'hariJam' => $t->translatedFormat('l, d M') . " · {$x->jam_ke_mulai}–{$x->jam_ke_selesai}",
            'mapel' => $x->nama_mapel,
            'guru' => $x->nama_guru,
            'materi' => $x->materi ?: '-',
            'status' => $x->status === 'Sudah Diisi' ? 'Tersimpan' : '',
            'bulan' => $t->translatedFormat('F Y'),
            'lampiran' => $lampiran,
        ];
    })->values();

    return view('ketua_kelas.jadwal', $c + [
        'rows' => $rows,
        'daftarBulan' => $this->bulan(),
    ]);
}


    public function presensi()
    {
        $c = $this->konteks(today()->toDateString());
        $siswa = DB::table('siswa')->where('id_kelas', $c['kelas']->id_kelas)->where('status_aktif', true)->orderBy('nama_siswa')->get()
            ->map(fn ($s) => ['id' => $s->id_siswa, 'nama' => $s->nama_siswa, 'nisn' => (string) $s->nis, 'absent' => false])->values();

        $sesi = $this->sesi($c['kelas']->id_kelas, $c['tgl'])->values();
        $agenda = DB::table('agenda')->whereDate('tanggal', $c['tanggal'])->whereIn('id_jadwal', $sesi->pluck('idJadwal'))->pluck('id_agenda', 'id_jadwal');
        $tersimpan = [];
        foreach (DB::table('presensi_siswa')->whereIn('id_agenda', $agenda->values())->get() as $p) {
            $tersimpan[$agenda->search($p->id_agenda)][$p->id_siswa] = ['status' => $p->status, 'ket' => $p->keterangan];
        }

        return view('ketua_kelas.presensi', $c + [
            'daftarSiswa' => $siswa, 'opsiStatus' => $this->opsiStatusPresensi(), 'tersimpan' => $tersimpan,
            'sesiList' => $sesi->map(fn ($s) => ['idJadwal' => $s['idJadwal'], 'label' => "Jam ke-{$s['jam']} · {$s['mapel']}", 'punyaAgenda' => $agenda->has($s['idJadwal'])])->values(),
        ]);
    }

    public function simpanPresensi(Request $r)
    {
        $d = $r->validate([
            'id_jadwal' => ['required', 'integer'],
            'presensi' => ['required', 'array', 'min:1'],
            'presensi.*.id_siswa' => ['required', 'integer', 'distinct'],
            'presensi.*.status' => ['required', Rule::in($this->opsiStatusPresensi())],
            'presensi.*.keterangan' => ['nullable', 'string', 'max:500'],
        ]);
        $c = $this->konteks(today()->toDateString());
        if (!$this->sesi($c['kelas']->id_kelas, $c['tgl'])->firstWhere('idJadwal', (int) $d['id_jadwal'])) {
            return response()->json(['message' => 'Jadwal tersebut bukan jadwal kelasmu hari ini.'], 422);
        }
        $idAgenda = DB::table('agenda')->where('id_jadwal', $d['id_jadwal'])->whereDate('tanggal', $c['tanggal'])->value('id_agenda');
        if (!$idAgenda) return response()->json(['message' => 'Agenda pelajaran ini belum diisi guru, presensi belum bisa disimpan.'], 422);

        $ids = collect($d['presensi'])->pluck('id_siswa');
        $valid = DB::table('siswa')->where('id_kelas', $c['kelas']->id_kelas)->where('status_aktif', true)->whereIn('id_siswa', $ids)->count();
        if ($valid !== $ids->count()) return response()->json(['message' => 'Ada siswa yang bukan anggota kelasmu.'], 422);

        $now = now();
        DB::table('presensi_siswa')->upsert(
            collect($d['presensi'])->map(fn ($i) => ['id_agenda' => $idAgenda, 'id_siswa' => $i['id_siswa'], 'status' => $i['status'],
                'keterangan' => $i['status'] === 'Hadir' ? null : ($i['keterangan'] ?? null), 'created_at' => $now, 'updated_at' => $now])->all(),
            ['id_agenda', 'id_siswa'], ['status', 'keterangan', 'updated_at']
        );

        return response()->json(['success' => true]);
    }

    /** Pilihan status diambil dari definisi ENUM di database (Hadir, Izin, Sakit, Alpa, Dispen, ...). */
    private function opsiStatusPresensi(): array
    {
        $tipe = DB::select("SHOW COLUMNS FROM presensi_siswa LIKE 'status'")[0]->Type ?? '';
        preg_match_all("/'([^']+)'/", $tipe, $m);

        return $m[1] ?: ['Hadir', 'Izin', 'Sakit', 'Alpa'];
    }

    public function riwayat()
    {
        $c = $this->konteks(today()->toDateString());
        $rows = DB::table('kehadiran_guru as kg')->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'kg.id_jadwal')
            ->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')->join('guru as g', 'g.id_guru', '=', 'kg.id_guru_terjadwal')
            ->where('jp.id_kelas', $c['kelas']->id_kelas)->where('kg.dicatat_oleh', auth()->id())
            ->orderByDesc('kg.tanggal')->orderByDesc('kg.created_at')
            ->select('kg.id_kehadiran', 'kg.tanggal', 'kg.status', 'kg.keterangan', 'kg.created_at', 'jp.jam_ke_mulai', 'jp.jam_ke_selesai', 'mp.nama_mapel', 'g.nama_guru')->get()
            ->map(function ($x) use ($c) {
                $t = Carbon::parse($x->tanggal)->locale('id');
                $hadir = $x->status === 'Hadir';

                return ['id' => $x->id_kehadiran, 'tanggal' => $t->translatedFormat('d M Y'), 'bulan' => $t->translatedFormat('F Y'),
                    'kelas' => $c['kelas']->nama_kelas, 'guru' => $x->nama_guru, 'mapel' => $x->nama_mapel,
                    'jam' => "{$x->jam_ke_mulai}–{$x->jam_ke_selesai}", 'status' => $hadir ? 'Dikonfirmasi' : 'Tidak hadir',
                    'kehadiran' => $hadir ? 'Hadir di kelas' : ($x->status === 'Tidak Hadir' ? 'Tidak hadir' : $x->status), 'waktu' => Carbon::parse($x->created_at)->format('H:i') . ' WIB',
                    'catatan' => $x->keterangan ?: '-'];
            })->values();

        return view('ketua_kelas.riwayat', $c + ['rows' => $rows, 'daftarBulan' => $this->bulan()]);
    }

    // ---------- helper ----------

    public function unduhLampiran(int $id, int $idLampiran)
{
    // Cari agenda beserta jadwal dan kelasnya.
    $agenda = Agenda::with('jadwal')
        ->where('id_agenda', $id)
        ->firstOrFail();

    // Pastikan akun ini memang perwakilan kelas pada tanggal agenda.
    $c = $this->konteks($agenda->tanggal->toDateString());

    abort_unless(
        $agenda->jadwal &&
        $agenda->jadwal->id_kelas == $c['kelas']->id_kelas,
        403,
        'Kamu tidak memiliki akses ke materi kelas ini.'
    );

    // Agenda draf tidak boleh diakses.
    abort_if($agenda->status === 'Draf', 404);

    // Lampiran harus benar-benar milik agenda tersebut.
    $lampiran = $agenda->lampiran()
        ->where('id_lampiran', $idLampiran)
        ->firstOrFail();

    $disk = Storage::disk('local');

    abort_unless(
        $disk->exists($lampiran->path_berkas),
        404,
        'File materi tidak ditemukan.'
    );

    return $disk->download(
        $lampiran->path_berkas,
        $lampiran->nama_berkas
    );
}

    private function bulan(): array
    {
        return collect(range(0, 2))->map(fn ($i) => now()->startOfMonth()->subMonths($i)->locale('id')->translatedFormat('F Y'))->all();
    }

    /** Siswa + kelas yang ditugaskan pada tanggal tsb (sama seperti aturan API perwakilan kelas). */
    private function konteks(?string $tanggal): array
    {
        $tgl = Carbon::parse(validator(['t' => $tanggal], ['t' => 'nullable|date_format:Y-m-d'])->fails() ? today() : ($tanggal ?: today()))->startOfDay();
        $siswa = DB::table('siswa')->where('id_pengguna', auth()->id())->where('status_aktif', true)->first();
        abort_if(!$siswa, 403, 'Akun Perwakilan Kelas belum terhubung dengan data siswa.');
        $idKelas = DB::table('penugasan_perwakilan_kelas')->where('id_siswa', $siswa->id_siswa)
            ->whereDate('berlaku_mulai', '<=', $tgl)->where(fn ($q) => $q->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $tgl))
            ->orderByDesc('berlaku_mulai')->value('id_kelas');
        abort_if(!$idKelas, 403, 'Kamu tidak memiliki penugasan perwakilan kelas pada tanggal ini.');

        return ['siswa' => $siswa, 'kelas' => DB::table('kelas')->where('id_kelas', $idKelas)->first(), 'tgl' => $tgl, 'tanggal' => $tgl->toDateString(),
            'hariLabel' => $tgl->copy()->locale('id')->translatedFormat('l, d F Y')];
    }

    private function sesi(int $idKelas, Carbon $tgl)
    {
        $t = $tgl->toDateString();
        $hari = $tgl->copy()->locale('id')->dayName;
        $kh = DB::table('kehadiran_guru')->whereDate('tanggal', $t)->pluck('status', 'id_jadwal');
        $ag = DB::table('agenda')->whereDate('tanggal', $t)->where('status', '!=', 'Draf')->pluck('id_agenda', 'id_jadwal');
        $f = fn ($w) => $w ? Carbon::parse($w)->format('H.i') : null;

        return DB::table('jadwal_pelajaran as jp')->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')
            ->join('guru as g', 'g.id_guru', '=', 'jp.id_guru')
            ->where('jp.id_kelas', $idKelas)->where('jp.hari', $hari)->where('jp.status_aktif', true)
            ->whereDate('jp.berlaku_mulai', '<=', $t)->where(fn ($q) => $q->whereNull('jp.berlaku_sampai')->orWhereDate('jp.berlaku_sampai', '>=', $t))
            ->orderBy('jp.jam_ke_mulai')->select('jp.*', 'mp.nama_mapel', 'g.nama_guru')->get()
            ->map(fn ($j) => [
                'idJadwal' => $j->id_jadwal, 'idGuru' => $j->id_guru, 'mapel' => $j->nama_mapel, 'guru' => $j->nama_guru,
                'jam' => "{$j->jam_ke_mulai}–{$j->jam_ke_selesai}", 'durasi' => $j->jam_ke_selesai - $j->jam_ke_mulai + 1,
                'waktu' => $f($j->waktu_mulai) && $f($j->waktu_selesai) ? $f($j->waktu_mulai) . '–' . $f($j->waktu_selesai) : "Jam {$j->jam_ke_mulai}–{$j->jam_ke_selesai}",
                'status' => $kh->get($j->id_jadwal), 'punyaAgenda' => $ag->has($j->id_jadwal),
            ]);
    }
}