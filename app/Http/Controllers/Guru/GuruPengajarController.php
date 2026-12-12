<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreAgendaRequest;
use App\Http\Requests\Guru\UpdateAgendaRequest;
use App\Models\LampiranAgenda;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class GuruPengajarController extends Controller
{
    public function index() { return view('guru_pengajar.index', $this->data()); }
    public function jadwal() { return view('guru_pengajar.jadwal', $this->data()); }
    public function riwayat() { return view('guru_pengajar.riwayat', $this->data()); }
    public function presensi() { return view('guru_pengajar.presensi', $this->data()); }

    public function agenda(Request $request)
    {
        $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']]);

        return view('guru_pengajar.agenda', $this->data($request->query('tanggal')));
    }

    private function data(?string $tanggal = null): array
    {
        $guru = Auth::user()->guru;
        abort_if(!$guru, 403, 'Akun ini belum terhubung dengan data guru.');

        $tgl = Carbon::parse($tanggal ?? today())->locale('id');
        $tanggal = $tgl->toDateString();
        $jamKe = fn ($j) => "{$j->jam_ke_mulai}–{$j->jam_ke_selesai}";

        $jadwal = $guru->jadwalPelajaran()
            ->with(['mapel', 'kelas.siswa' => fn ($q) => $q->where('status_aktif', true)->orderBy('nama_siswa')])
            ->where('status_aktif', true)
            ->where('hari', $tgl->dayName)
            ->whereDate('berlaku_mulai', '<=', $tanggal)
            ->where(fn ($q) => $q->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $tanggal))
            ->orderBy('jam_ke_mulai')
            ->get();

        $agenda = Agenda::with(['jadwal.kelas', 'jadwal.mapel', 'guruPengisi', 'presensiSiswa'])
            ->with('lampiran')->withCount('lampiran')
            ->where(fn ($q) => $q->where('id_guru_pengisi', $guru->id_guru)
                ->orWhereHas('jadwal', fn ($j) => $j->where('id_guru', $guru->id_guru)))
            ->orderByDesc('tanggal')->orderByDesc('id_agenda')
            ->get();

        $hariItu = $agenda->filter(fn ($a) => $a->tanggal->toDateString() === $tanggal)->keyBy('id_jadwal');

        $daftar = $jadwal->map(function ($j) use ($hariItu, $jamKe, $tgl) {
            $a = $hariItu->get($j->id_jadwal);

            return [
                'id' => $j->id_jadwal,
                'agendaId' => $a?->id_agenda,
                'draf' => $a?->status === 'Draf',
                'waktu' => 'Jam ke-' . $jamKe($j),
                'jam' => 'Jam ke-' . $jamKe($j),
                'judul' => "{$j->mapel?->nama_mapel} - {$j->kelas?->nama_kelas}",
                'sub' => $j->kelas?->siswa->count() . ' siswa',
                'kelas' => $j->kelas?->nama_kelas,
                'ruang' => '-', // ganti kalau tabelmu punya kolom ruang
                'materi' => $a->materi ?? '',
                'catatan' => $a->catatan ?? '',
                'status' => $a && $a->status !== 'Draf' ? 'Selesai' : 'Belum diisi',
                'bulan' => $tgl->translatedFormat('F Y'),
            ];
        })->values();

        $riwayat = $agenda->map(function ($a) use ($jamKe) {
            $t = $a->tanggal->copy()->locale('id');
            $p = $a->presensiSiswa->countBy('status');

            return [
                'id' => $a->id_agenda,
                'isoDate' => $t->toDateString(),
                'tanggal' => $t->translatedFormat('d M Y'),
                'bulan' => $t->translatedFormat('F Y'),
                'kelas' => $a->jadwal?->kelas?->nama_kelas,
                'jam' => $a->jadwal ? $jamKe($a->jadwal) : '-',
                'mapel' => $a->jadwal?->mapel?->nama_mapel,
                'guru' => $a->guruPengisi?->nama_guru,
                'materi' => $a->materi,
                'status' => $a->status === 'Draf' ? 'Draf' : 'Tersimpan',
                'hadirJadwal' => true,
                'durasiJam' => $a->jadwal ? $a->jadwal->jam_ke_selesai - $a->jadwal->jam_ke_mulai + 1 : 0,
                'lampiran' => $a->lampiran->first()?->nama_berkas ?? '-',
                'presensi' => $p->get('Hadir', 0) . ' hadir, ' . $p->get('Izin', 0) . ' izin, '
                    . $p->get('Sakit', 0) . ' sakit, ' . $p->get('Alpa', 0) . ' alpa',
            ];
        })->values();

        $rosters = $jadwal->mapWithKeys(function ($j) use ($hariItu) {
            $status = $hariItu->get($j->id_jadwal)?->presensiSiswa->pluck('status', 'id_siswa') ?? collect();

            return [$j->kelas->nama_kelas => $j->kelas->siswa->map(fn ($s) => [
                'id' => $s->id_siswa,
                'nama' => $s->nama_siswa,
                'nisn' => (string) $s->nis,
                // default "H" kalau belum dicatat
                'status' => substr($status->get($s->id_siswa, 'Hadir'), 0, 1),
            ])->values()];
        });

        $opsiJadwal = $guru->jadwalPelajaran()->with(['kelas', 'mapel'])->where('status_aktif', true)
            ->orderBy('jam_ke_mulai')->get()
            ->sortBy(fn ($j) => array_search($j->hari, ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']))
            ->values()->map(fn ($j) => [
                'id' => $j->id_jadwal, 'hari' => $j->hari, 'kelas' => $j->kelas?->nama_kelas,
                'mapel' => $j->mapel?->nama_mapel, 'jam' => $jamKe($j),
            ]);
        $hariTanggal = $tgl->dayName;
        $jadwalDipilih = (int) request('jadwal');
        $agendaByKelas = $daftar->pluck('agendaId', 'kelas');
        $slots = $daftar->mapWithKeys(fn ($d) => [$d['id'] => [
            'agendaId' => $d['agendaId'], 'kelas' => 'Kelas ' . $d['kelas'], 'meta' => $d['sub'], 'waktu' => $d['jam'],
        ]]);

        $jumlahKelas = $guru->jadwalPelajaran()->where('status_aktif', true)->distinct()->count('id_kelas');
        $belum = $daftar->where('status', 'Belum diisi')->count();
        $totalJam = $jadwal->sum(fn ($j) => $j->jam_ke_selesai - $j->jam_ke_mulai + 1);
        $perbaikan = $agenda->where('status', 'Perlu Perbaikan')->count();
        $agendaBulanIni = $agenda->filter(fn ($a) => $a->tanggal->isSameMonth($tgl))->count();
        $hariIni = $tgl->translatedFormat('l, d F Y');
        $tglPendek = $tgl->translatedFormat('d F Y');
        $bulanIni = $tgl->translatedFormat('F Y');

        return compact('hariTanggal', 'jadwalDipilih', 'opsiJadwal', 'agendaByKelas', 'guru', 'tanggal', 'jadwal', 'daftar', 'riwayat', 'rosters', 'slots',
            'jumlahKelas', 'belum', 'totalJam', 'perbaikan', 'agendaBulanIni', 'hariIni', 'tglPendek', 'bulanIni');
    }

    // ---------- Simpan data (JSON, dipanggil dari fetch di blade) ----------

    public function simpanAgenda(StoreAgendaRequest $request)
    {
        $agenda = Agenda::create([
            'id_jadwal' => $request->id_jadwal,
            'tanggal' => $request->tanggal,
            'id_guru_pengisi' => $request->user()->guru->id_guru,
            'jenis_materi' => $request->jenis_materi ?? 'Teori',
            'materi' => $request->materi ?? '',
            'catatan' => $request->catatan,
            'status' => $request->boolean('draf') ? 'Draf' : 'Sudah Diisi',
        ]);
        $this->log($request, 'Buat', $agenda->id_agenda, null, $agenda->toArray());

        return response()->json(['success' => true, 'id' => $agenda->id_agenda], 201);
    }

    public function ubahAgenda(UpdateAgendaRequest $request, int $id)
    {
        $agenda = $this->milik($request, $id);
        $lama = $agenda->only(['jenis_materi', 'materi', 'catatan', 'status']);
        $agenda->fill($request->safe()->except('draf'));
        $agenda->materi ??= '';
        $agenda->status = $request->boolean('draf') ? 'Draf' : 'Sudah Diisi';
        $agenda->save();
        $this->log($request, 'Ubah', $id, $lama, $agenda->only(['jenis_materi', 'materi', 'catatan', 'status']));

        return response()->json(['success' => true]);
    }

    public function hapusAgenda(Request $request, int $id)
    {
        $agenda = $this->milik($request, $id);
        $berkas = LampiranAgenda::where('id_agenda', $id)->pluck('path_berkas');
        try {
            DB::transaction(function () use ($agenda, $request, $id) {
                LampiranAgenda::where('id_agenda', $id)->delete();
                DB::table('presensi_siswa')->where('id_agenda', $id)->delete();
                $this->log($request, 'Hapus', $id, $agenda->toArray(), null);
                $agenda->delete();
            });
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Agenda tidak bisa dihapus karena masih dipakai data lain.'], 422);
        }

        Storage::disk('local')->delete($berkas->all());

        return response()->json(['success' => true]);
    }

    public function simpanPresensi(Request $request, int $id)
    {
        $agenda = $this->milik($request, $id)->load('jadwal');
        $data = $request->validate([
            'presensi' => ['required', 'array', 'min:1'],
            'presensi.*.id_siswa' => ['required', 'integer', 'distinct'],
            'presensi.*.status' => ['required', 'in:Hadir,Sakit,Izin,Alpa'],
            'presensi.*.keterangan' => ['nullable', 'string', 'max:500'],
        ]);
        $ids = collect($data['presensi'])->pluck('id_siswa');
        $valid = DB::table('siswa')->where('id_kelas', $agenda->jadwal->id_kelas)
            ->where('status_aktif', true)->whereIn('id_siswa', $ids)->count();
        if ($valid !== $ids->count()) {
            return response()->json(['message' => 'Ada siswa yang bukan anggota kelas ini.'], 422);
        }
        $now = now();
        DB::table('presensi_siswa')->upsert(
            collect($data['presensi'])->map(fn ($i) => [
                'id_agenda' => $id, 'id_siswa' => $i['id_siswa'], 'status' => $i['status'],
                'keterangan' => $i['keterangan'] ?? null, 'created_at' => $now, 'updated_at' => $now,
            ])->all(),
            ['id_agenda', 'id_siswa'], ['status', 'keterangan', 'updated_at']
        );

        return response()->json(['success' => true]);
    }

    public function unggahLampiran(Request $request, int $id)
    {
        $agenda = $this->milik($request, $id);
        $file = $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png', 'max:10240'],
        ])['file'];
        $path = $file->store("agenda/{$agenda->id_agenda}", 'local');
        try {
            LampiranAgenda::create([
                'id_agenda' => $agenda->id_agenda,
                'nama_berkas' => mb_substr(basename(str_replace('\\', '/', $file->getClientOriginalName())), 0, 255),
                'path_berkas' => $path, 'mime_type' => $file->getMimeType(), 'ukuran_byte' => $file->getSize(),
            ]);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return response()->json(['success' => true], 201);
    }

    public function unduhLampiran(Request $request, int $id, int $idLampiran)
    {
        $l = LampiranAgenda::where('id_agenda', $this->milik($request, $id)->id_agenda)->findOrFail($idLampiran);
        abort_unless(Storage::disk('local')->exists($l->path_berkas), 404, 'File tidak ditemukan.');

        return Storage::disk('local')->download($l->path_berkas, $l->nama_berkas);
    }

    private function milik(Request $request, int $id): Agenda
    {
        $idGuru = $request->user()->guru?->id_guru;
        abort_if(!$idGuru, 403, 'Akun ini belum terhubung dengan data guru.');

        return Agenda::where('id_agenda', $id)->where(fn ($q) => $q->where('id_guru_pengisi', $idGuru)
            ->orWhereHas('jadwal', fn ($j) => $j->where('id_guru', $idGuru)))->firstOrFail();
    }

    private function log(Request $request, string $aksi, int $id, ?array $lama, ?array $baru): void
    {
        DB::table('log_aktivitas')->insert([
            'id_pengguna' => $request->user()->id_pengguna, 'modul' => 'Agenda', 'aksi' => $aksi,
            'tabel_terkait' => 'agenda', 'id_data_terkait' => $id,
            'data_lama' => $lama ? json_encode($lama) : null, 'data_baru' => $baru ? json_encode($baru) : null,
            'alamat_ip' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'created_at' => now(),
        ]);
    }
}
