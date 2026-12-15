<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\KehadiranGuru;
use App\Models\KetidakhadiranGuru;
use App\Models\MataPelajaran;
use App\Models\RiwayatImporEkspor;
use App\Models\Siswa;
use App\Support\Panel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $pengguna = auth()->user();
        $hari = Carbon::today();

        $data = [
            'pengguna' => $pengguna,
            'peran' => Panel::label(),
            'hariIni' => $hari->locale('id')->translatedFormat('l, d F Y'),
            'jam' => now()->format('H.i'),
        ];

        return view('admin.dashboard', $data + ($pengguna->isSuperAdmin()
            ? $this->dataSuperAdmin($hari)
            : $this->dataAdmin($hari)));
    }

    // ---------------------------------------------------------------- SUPER ADMIN
    protected function dataSuperAdmin(Carbon $hari): array
    {
        $awalMinggu = $hari->copy()->startOfWeek();

        return [
            'mode' => 'super',
            'agendaMinggu' => Agenda::whereDate('tanggal', '>=', $awalMinggu)->whereDate('tanggal', '<=', $hari)->count(),
            'kelasAktif' => Kelas::where('status_aktif', true)->count(),
            'kartu' => [
                ['label' => 'Total guru', 'nilai' => Guru::where('status_aktif', true)->count(), 'sub' => 'Seluruh guru aktif'],
                ['label' => 'Total siswa', 'nilai' => Siswa::where('status_aktif', true)->count(), 'sub' => 'Seluruh siswa aktif'],
                ['label' => 'Total kelas', 'nilai' => Kelas::where('status_aktif', true)->count(), 'sub' => Kelas::where('status_aktif', true)->pluck('tingkat')->unique()->count() . ' tingkat'],
                ['label' => 'Mata pelajaran', 'nilai' => MataPelajaran::where('status_aktif', true)->count(), 'sub' => 'Mata pelajaran aktif'],
            ],
            'tren' => $this->trenKehadiran($hari),
            'aktivitas' => $this->aktivitasTerbaru(),
        ];
    }

    /** Persentase kehadiran guru dan siswa untuk 6 hari terakhir (hanya hari yang punya data). */
    protected function trenKehadiran(Carbon $hari): array
    {
        $dari = $hari->copy()->subDays(5);

        $guru = DB::table('kehadiran_guru')
            ->whereDate('tanggal', '>=', $dari)->whereDate('tanggal', '<=', $hari)
            ->selectRaw("tanggal, COUNT(*) as total, SUM(status = 'Hadir') as hadir")
            ->groupBy('tanggal')->get()->keyBy(fn ($r) => Carbon::parse($r->tanggal)->toDateString());

        $siswa = DB::table('presensi_siswa as ps')
            ->join('agenda as a', 'a.id_agenda', '=', 'ps.id_agenda')
            ->whereDate('a.tanggal', '>=', $dari)->whereDate('a.tanggal', '<=', $hari)
            ->selectRaw("a.tanggal, COUNT(*) as total, SUM(ps.status = 'Hadir') as hadir")
            ->groupBy('a.tanggal')->get()->keyBy(fn ($r) => Carbon::parse($r->tanggal)->toDateString());

        $label = $seriGuru = $seriSiswa = [];
        for ($i = 0; $i < 6; $i++) {
            $t = $dari->copy()->addDays($i);
            $k = $t->toDateString();
            $label[] = $t->locale('id')->translatedFormat('D');
            $seriGuru[] = isset($guru[$k]) && $guru[$k]->total ? round($guru[$k]->hadir / $guru[$k]->total * 100, 1) : null;
            $seriSiswa[] = isset($siswa[$k]) && $siswa[$k]->total ? round($siswa[$k]->hadir / $siswa[$k]->total * 100, 1) : null;
        }

        return [
            'label' => $label,
            'guru' => $seriGuru,
            'siswa' => $seriSiswa,
            'ada' => count(array_filter($seriGuru, fn ($v) => $v !== null)) + count(array_filter($seriSiswa, fn ($v) => $v !== null)) > 0,
        ];
    }

    /** Aktivitas terbaru: agenda yang disimpan guru dan impor data. */
    protected function aktivitasTerbaru(): array
    {
        $item = collect();

        Agenda::with(['jadwal.kelas', 'jadwal.mapel', 'guruPengisi'])->latest('created_at')->limit(4)->get()
            ->each(function ($a) use ($item) {
                $item->push([
                    'waktu' => $a->created_at,
                    'judul' => 'Agenda ' . ($a->jadwal?->mapel?->nama_mapel ?? '') . ' tersimpan',
                    'sub' => collect([$a->guruPengisi?->nama_guru, $a->jadwal?->kelas?->nama_kelas, $a->created_at?->format('H.i')])->filter()->implode(' · '),
                ]);
            });

        RiwayatImporEkspor::with('pengguna')->where('jenis_aksi', 'Impor')->latest('created_at')->limit(2)->get()
            ->each(function ($r) use ($item) {
                $item->push([
                    'waktu' => $r->created_at,
                    'judul' => 'Impor data ' . \Illuminate\Support\Str::lower($r->nama_modul) . ($r->status === 'Berhasil' ? ' selesai' : ' dicoba'),
                    'sub' => collect([$r->pengguna?->nama_lengkap, $r->created_at?->format('H.i')])->filter()->implode(' · '),
                ]);
            });

        return $item->sortByDesc('waktu')->take(4)->values()->all();
    }

    // ---------------------------------------------------------------------- ADMIN
    protected function dataAdmin(Carbon $hari): array
    {
        $namaHari = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'][$hari->dayOfWeekIso] ?? null;

        $jadwal = collect();
        if ($namaHari) {
            $jadwal = JadwalPelajaran::with(['kelas', 'mapel', 'guru'])
                ->where('hari', $namaHari)
                ->where('status_aktif', true)
                ->whereDate('berlaku_mulai', '<=', $hari)
                ->where(fn ($q) => $q->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $hari))
                ->orderBy('waktu_mulai')->orderBy('jam_ke_mulai')
                ->get();
        }

        $kehadiran = KehadiranGuru::whereDate('tanggal', $hari)->get()->keyBy('id_jadwal');
        $berhalangan = KetidakhadiranGuru::whereDate('tanggal_mulai', '<=', $hari)
            ->whereDate('tanggal_selesai', '>=', $hari)->get()->keyBy('id_guru');
        $agendaIsi = Agenda::whereDate('tanggal', $hari)->pluck('id_jadwal')->flip();

        $sekarang = now()->format('H:i:s');
        $baris = $jadwal->map(function ($j) use ($kehadiran, $berhalangan) {
            $kh = $kehadiran->get($j->id_jadwal);
            $bh = $berhalangan->get($j->id_guru);

            if ($kh) {
                $status = $kh->status;
                $butuhPengganti = $kh->status !== 'Hadir' && ! $kh->id_guru_aktual;
            } elseif ($bh) {
                $status = $bh->jenis;
                $butuhPengganti = true;
            } else {
                $status = 'Belum konfirmasi';
                $butuhPengganti = false;
            }

            return [
                'jadwal' => $j,
                'waktu' => ($j->waktu_mulai && $j->waktu_selesai)
                    ? str_replace(':', '.', substr($j->waktu_mulai, 0, 5)) . '–' . str_replace(':', '.', substr($j->waktu_selesai, 0, 5))
                    : 'Jam ke-' . $j->jam_ke_mulai . ($j->jam_ke_selesai != $j->jam_ke_mulai ? '–' . $j->jam_ke_selesai : ''),
                'status' => $status,
                'butuh_pengganti' => $butuhPengganti,
            ];
        });

        // Hitung per guru (guru dengan beberapa jadwal dihitung sekali; status non-hadir didahulukan).
        $perGuru = $baris->groupBy(fn ($b) => $b['jadwal']->id_guru)->map(function ($g) {
            return $g->first(fn ($b) => $b['status'] !== 'Hadir')['status'] ?? 'Hadir';
        });
        $hitung = fn (array $daftar) => $perGuru->filter(fn ($s) => in_array($s, $daftar, true))->count();

        $belumKonfirmasi = $baris->where('status', 'Belum konfirmasi');
        $perluPengganti = $baris->where('butuh_pengganti', true);
        $agendaBelum = $jadwal->filter(fn ($j) => $j->waktu_selesai && $j->waktu_selesai < $sekarang && ! isset($agendaIsi[$j->id_jadwal]))->count();

        $kelasPerhatian = $belumKonfirmasi->merge($perluPengganti)->pluck('jadwal.id_kelas')->unique()->count();

        return [
            'mode' => 'admin',
            'guruAktif' => Guru::where('status_aktif', true)->count(),
            'kartu' => [
                ['label' => 'Guru hadir', 'nilai' => $hitung(['Hadir']), 'sub' => 'Dari ' . Guru::where('status_aktif', true)->count() . ' guru'],
                ['label' => 'Izin tugas', 'nilai' => $hitung(['Izin', 'Dinas/Tugas']), 'sub' => 'Tercatat hari ini'],
                ['label' => 'Sakit tugas', 'nilai' => $hitung(['Sakit']), 'sub' => 'Perlu pengganti'],
                ['label' => 'Belum konfirmasi', 'nilai' => $hitung(['Belum konfirmasi']), 'sub' => 'Tindak lanjuti'],
            ],
            'jadwalHariIni' => $baris,
            'jumlahBelumKonfirmasi' => $belumKonfirmasi->pluck('jadwal.id_guru')->unique()->count(),
            'jumlahPerluPengganti' => $perluPengganti->pluck('jadwal.id_kelas')->unique()->count(),
            'kelasPerhatian' => $kelasPerhatian,
            'pengganti' => $perluPengganti->first(),
            'agendaBelum' => $agendaBelum,
        ];
    }
}
