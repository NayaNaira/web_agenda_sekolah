<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreAgendaRequest;
use App\Http\Requests\Guru\UpdateAgendaRequest;
use App\Models\KehadiranGuru;
use App\Models\LampiranAgenda;
use App\Models\Siswa;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class GuruPengajarController extends Controller
{
    private const STATUS_PRESENSI = ['Hadir', 'Izin', 'Sakit', 'Alpa', 'Dispen'];

    public function index() { return view('guru_pengajar.index', $this->data()); }
    public function jadwal() { return view('guru_pengajar.jadwal', $this->data()); }
    public function riwayat() { return view('guru_pengajar.riwayat', $this->data()); }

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
                    . $p->get('Sakit', 0) . ' sakit, ' . $p->get('Alpa', 0) . ' alpa, ' . $p->get('Dispen', 0) . ' dispen',
            ];
        })->values();

        $rosters = $jadwal->mapWithKeys(function ($j) use ($hariItu) {
            $pres = $hariItu->get($j->id_jadwal)?->presensiSiswa->keyBy('id_siswa') ?? collect();

            return [$j->kelas->nama_kelas => $j->kelas->siswa->map(fn ($s) => [
                'id' => $s->id_siswa,
                'nama' => $s->nama_siswa,
                'nisn' => (string) $s->nis,
                // kosong = belum diisi perwakilan kelas
                'status' => $pres->has($s->id_siswa) ? substr($pres->get($s->id_siswa)->status, 0, 1) : '',
                'ket' => $pres->get($s->id_siswa)?->keterangan ?? '',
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

    // ---------- Presensi siswa ----------

    public function presensi(Request $request)
    {
        $filter = $request->validate([
            'kelas' => ['nullable', 'integer'],
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d'],
            'edit' => ['nullable', 'integer'],
        ]);

        $sesi = $this->agendaGuru($request)
            ->with(['jadwal.kelas', 'jadwal.mapel', 'presensiSiswa'])
            ->when($filter['kelas'] ?? null, fn ($q, $v) => $q->whereHas('jadwal', fn ($j) => $j->where('id_kelas', $v)))
            ->when($filter['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($filter['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->orderByDesc('tanggal')->orderByDesc('id_agenda')
            ->paginate(10)->withQueryString();

        $daftarKelas = $this->agendaGuru($request)->with('jadwal.kelas')->get()
            ->pluck('jadwal.kelas')->filter()->unique('id_kelas')->sortBy('nama_kelas');

        $dipilih = null;
        $siswa = collect();
        $presensi = collect();
        if (! empty($filter['edit'])) {
            $dipilih = $this->agendaGuru($request)->with(['jadwal.kelas', 'jadwal.mapel', 'presensiSiswa'])
                ->findOrFail($filter['edit']);
            $siswa = $this->anggota($dipilih);
            $presensi = $dipilih->presensiSiswa->keyBy('id_siswa');
        }

        return view('guru_pengajar.presensi', [
            'sesi' => $sesi, 'daftarKelas' => $daftarKelas, 'filter' => $filter,
            'dipilih' => $dipilih, 'siswa' => $siswa, 'presensi' => $presensi,
            'opsiStatus' => self::STATUS_PRESENSI,
        ]);
    }

    public function simpanPresensi(Request $request, int $id)
    {
        $data = $request->validate([
            'presensi' => ['required', 'array'],
            'presensi.*.status' => ['nullable', Rule::in(self::STATUS_PRESENSI)],
            'presensi.*.keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $agenda = $this->agendaGuru($request)->with(['jadwal', 'presensiSiswa'])->findOrFail($id);
        $boleh = $this->anggota($agenda)->pluck('id_siswa')->flip();

        $waktu = now();
        $baris = [];
        foreach ($data['presensi'] as $idSiswa => $isi) {
            $status = $isi['status'] ?? null;
            if (! $status) {
                continue; // belum dipilih, jangan disimpan
            }
            abort_unless($boleh->has($idSiswa), 422, 'Ada siswa yang bukan anggota kelas ini.');
            $baris[] = [
                'id_agenda' => $agenda->id_agenda,
                'id_siswa' => (int) $idSiswa,
                'status' => $status,
                'keterangan' => $status === 'Hadir' ? null : ($isi['keterangan'] ?? null),
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ];
        }

        if (! $baris) {
            return back()->withErrors(['presensi' => 'Pilih status minimal satu siswa.'])->withInput();
        }

        $lama = $agenda->presensiSiswa->pluck('status', 'id_siswa')->all();

        DB::transaction(function () use ($baris, $agenda, $request, $lama, $waktu) {
            DB::table('presensi_siswa')->upsert($baris, ['id_agenda', 'id_siswa'], ['status', 'keterangan', 'updated_at']);
            DB::table('log_aktivitas')->insert([
                'id_pengguna' => $request->user()->id_pengguna, 'modul' => 'Presensi', 'aksi' => 'Ubah',
                'tabel_terkait' => 'presensi_siswa', 'id_data_terkait' => $agenda->id_agenda,
                'data_lama' => json_encode($lama), 'data_baru' => json_encode(array_column($baris, 'status', 'id_siswa')),
                'alamat_ip' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 500),
                'created_at' => $waktu,
            ]);
        });

        return redirect()->route('guru.presensi', $request->query() + ['edit' => $id])
            ->with('sukses', 'Presensi ' . count($baris) . ' siswa berhasil disimpan.');
    }

    /** Agenda (bukan draf) milik guru yang login, baik sebagai pengisi maupun pemilik jadwal. */
    private function agendaGuru(Request $request)
    {
        $idGuru = $request->user()->guru?->id_guru;
        abort_if(! $idGuru, 403, 'Akun ini belum terhubung dengan data guru.');

        return Agenda::where('status', '!=', 'Draf')
            ->where(fn ($q) => $q->where('id_guru_pengisi', $idGuru)
                ->orWhereHas('jadwal', fn ($j) => $j->where('id_guru', $idGuru)));
    }

    /** Siswa aktif di kelas itu, ditambah siswa yang sudah punya catatan presensi pada sesi ini. */
    private function anggota(Agenda $agenda)
    {
        return Siswa::where(fn ($q) => $q->where('id_kelas', $agenda->jadwal->id_kelas)->where('status_aktif', true))
            ->orWhereIn('id_siswa', $agenda->presensiSiswa->pluck('id_siswa'))
            ->orderBy('nama_siswa')->get();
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
        if ($agenda->status !== 'Draf') $this->catatHadir($request, $agenda);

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
        if ($agenda->status !== 'Draf') $this->catatHadir($request, $agenda);
        $this->log($request, 'Ubah', $id, $lama, $agenda->only(['jenis_materi', 'materi', 'catatan', 'status']));

        return response()->json(['success' => true]);
    }

    public function hapusAgenda(Request $request, int $id)
    {
        $agenda = $this->milik($request, $id);
        $hadirOtomatis = KehadiranGuru::where('id_jadwal', $agenda->id_jadwal)->whereDate('tanggal', $agenda->tanggal)
            ->where('status', 'Hadir')->where('dicatat_oleh', $request->user()->id_pengguna);
        $berkas = LampiranAgenda::where('id_agenda', $id)->pluck('path_berkas');
        try {
            DB::transaction(function () use ($agenda, $request, $id, $hadirOtomatis) {
                LampiranAgenda::where('id_agenda', $id)->delete();
                DB::table('presensi_siswa')->where('id_agenda', $id)->delete();
                $this->log($request, 'Hapus', $id, $agenda->toArray(), null);
                $hadirOtomatis->delete();
                $agenda->delete();
            });
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Agenda tidak bisa dihapus karena masih dipakai data lain.'], 422);
        }

        Storage::disk('local')->delete($berkas->all());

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

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download($l->path_berkas, $l->nama_berkas);
    }

    /** Guru yang mengisi agenda otomatis tercatat hadir (tidak menimpa status yang sudah dicatat orang lain). */
    private function catatHadir(Request $request, Agenda $agenda): void
    {
        $idGuru = DB::table('jadwal_pelajaran')->where('id_jadwal', $agenda->id_jadwal)->value('id_guru');
        KehadiranGuru::firstOrCreate(
            ['id_jadwal' => $agenda->id_jadwal, 'tanggal' => $agenda->tanggal],
            ['id_guru_terjadwal' => $idGuru, 'id_guru_aktual' => $request->user()->guru->id_guru,
             'status' => 'Hadir', 'dicatat_oleh' => $request->user()->id_pengguna]
        );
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