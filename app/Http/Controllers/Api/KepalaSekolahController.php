<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KepalaSekolahController extends Controller
{
    /**
     * Dashboard ringkasan sekolah.
     */
    public function dashboard(Request $request)
    {
        $filters = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'id_kelas' => ['nullable', 'integer', 'exists:kelas,id_kelas'],
            'id_guru' => ['nullable', 'integer', 'exists:guru,id_guru'],
        ]);

        // Ringkasan agenda.
        $agenda = DB::table('agenda as a')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal');

        $this->filterTanggal($agenda, 'a.tanggal', $filters);

        if (!empty($filters['id_kelas'])) {
            $agenda->where('jp.id_kelas', $filters['id_kelas']);
        }

        if (!empty($filters['id_guru'])) {
            $agenda->where('jp.id_guru', $filters['id_guru']);
        }

        $totalAgenda = (clone $agenda)->count('a.id_agenda');

        $agendaPerStatus = (clone $agenda)
            ->select('a.status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('a.status')
            ->get();

        // Ringkasan kehadiran guru.
        $kehadiran = DB::table('kehadiran_guru as kg')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'kg.id_jadwal');

        $this->filterTanggal($kehadiran, 'kg.tanggal', $filters);

        if (!empty($filters['id_kelas'])) {
            $kehadiran->where('jp.id_kelas', $filters['id_kelas']);
        }

        if (!empty($filters['id_guru'])) {
            $kehadiran->where(function ($query) use ($filters) {
                $query->where('kg.id_guru_terjadwal', $filters['id_guru'])
                    ->orWhere('kg.id_guru_aktual', $filters['id_guru']);
            });
        }

        $kehadiranPerStatus = (clone $kehadiran)
            ->select('kg.status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('kg.status')
            ->get();

        // Ringkasan presensi siswa.
        $presensi = DB::table('presensi_siswa as ps')
            ->join('agenda as a', 'a.id_agenda', '=', 'ps.id_agenda')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal');

        $this->filterTanggal($presensi, 'a.tanggal', $filters);

        if (!empty($filters['id_kelas'])) {
            $presensi->where('jp.id_kelas', $filters['id_kelas']);
        }

        if (!empty($filters['id_guru'])) {
            $presensi->where('jp.id_guru', $filters['id_guru']);
        }

        $presensiPerStatus = (clone $presensi)
            ->select('ps.status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('ps.status')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard Kepala Sekolah berhasil diambil.',
            'data' => [
                'filter' => $filters,
                'jumlah_kelas_aktif' => DB::table('kelas')
                    ->where('status_aktif', true)->count(),
                'jumlah_guru_aktif' => DB::table('guru')
                    ->where('status_aktif', true)->count(),
                'agenda' => [
                    'total' => $totalAgenda,
                    'per_status' => $agendaPerStatus,
                ],
                'kehadiran_guru' => [
                    'per_status' => $kehadiranPerStatus,
                ],
                'presensi_siswa' => [
                    'total' => (clone $presensi)->count('ps.id_presensi'),
                    'per_status' => $presensiPerStatus,
                ],
            ],
        ]);
    }

    /**
     * Rekap agenda pembelajaran.
     */
    public function rekapAgenda(Request $request)
    {
        $filters = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'id_kelas' => ['nullable', 'integer', 'exists:kelas,id_kelas'],
            'id_guru' => ['nullable', 'integer', 'exists:guru,id_guru'],
            'status' => ['nullable', 'in:Sudah Diisi,Perlu Perbaikan'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = DB::table('agenda as a')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal')
            ->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')
            ->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')
            ->join('guru as gt', 'gt.id_guru', '=', 'jp.id_guru')
            ->leftJoin('guru as ga', 'ga.id_guru', '=', 'a.id_guru_pengisi');

        $this->filterTanggal($query, 'a.tanggal', $filters);

        if (!empty($filters['id_kelas'])) {
            $query->where('jp.id_kelas', $filters['id_kelas']);
        }

        if (!empty($filters['id_guru'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('jp.id_guru', $filters['id_guru'])
                    ->orWhere('a.id_guru_pengisi', $filters['id_guru']);
            });
        }

        if (!empty($filters['status'])) {
            $query->where('a.status', $filters['status']);
        }

        $ringkasan = (clone $query)
            ->select('a.status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('a.status')
            ->get();

        $daftar = (clone $query)
            ->select([
                'a.id_agenda',
                'a.tanggal',
                'a.jenis_materi',
                'a.materi',
                'a.status',
                'a.catatan',
                'k.nama_kelas',
                'mp.nama_mapel',
                'jp.hari',
                'jp.jam_ke_mulai',
                'jp.jam_ke_selesai',
                'gt.nama_guru as guru_terjadwal',
                'ga.nama_guru as guru_pengisi',
            ])
            ->orderByDesc('a.tanggal')
            ->orderBy('jp.jam_ke_mulai')
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => 'Rekap agenda berhasil diambil.',
            'data' => [
                'ringkasan' => $ringkasan,
                'daftar_agenda' => $daftar,
            ],
        ]);
    }

    /**
     * Rekap kehadiran dan ketidakhadiran guru.
     */
    public function rekapKehadiranGuru(Request $request)
    {
        $filters = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'id_kelas' => ['nullable', 'integer', 'exists:kelas,id_kelas'],
            'id_guru' => ['nullable', 'integer', 'exists:guru,id_guru'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        // Kehadiran berdasarkan sesi jadwal.
        $query = DB::table('kehadiran_guru as kg')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'kg.id_jadwal')
            ->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')
            ->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')
            ->join('guru as gt', 'gt.id_guru', '=', 'kg.id_guru_terjadwal')
            ->leftJoin('guru as ga', 'ga.id_guru', '=', 'kg.id_guru_aktual');

        $this->filterTanggal($query, 'kg.tanggal', $filters);

        if (!empty($filters['id_kelas'])) {
            $query->where('jp.id_kelas', $filters['id_kelas']);
        }

        if (!empty($filters['id_guru'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('kg.id_guru_terjadwal', $filters['id_guru'])
                    ->orWhere('kg.id_guru_aktual', $filters['id_guru']);
            });
        }

        $ringkasanKehadiran = (clone $query)
            ->select('kg.status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('kg.status')
            ->get();

        $daftarKehadiran = (clone $query)
            ->select([
                'kg.id_kehadiran',
                'kg.tanggal',
                'kg.status',
                'kg.keterangan',
                'kg.waktu_mulai',
                'kg.waktu_selesai',
                'k.nama_kelas',
                'mp.nama_mapel',
                'jp.hari',
                'jp.jam_ke_mulai',
                'jp.jam_ke_selesai',
                'gt.nama_guru as guru_terjadwal',
                'ga.nama_guru as guru_aktual',
            ])
            ->orderByDesc('kg.tanggal')
            ->orderBy('jp.jam_ke_mulai')
            ->paginate($request->integer('per_page', 20));

        // Catatan izin, sakit, dan dinas/tugas berdasarkan rentang tanggal.
        $ketidakhadiran = DB::table('ketidakhadiran_guru as kg')
            ->join('guru as g', 'g.id_guru', '=', 'kg.id_guru');

        if (!empty($filters['dari'])) {
            $ketidakhadiran->whereDate(
                'kg.tanggal_selesai',
                '>=',
                $filters['dari']
            );
        }

        if (!empty($filters['sampai'])) {
            $ketidakhadiran->whereDate(
                'kg.tanggal_mulai',
                '<=',
                $filters['sampai']
            );
        }

        if (!empty($filters['id_guru'])) {
            $ketidakhadiran->where('kg.id_guru', $filters['id_guru']);
        }

        $daftarKetidakhadiran = $ketidakhadiran
            ->select([
                'kg.id_ketidakhadiran',
                'kg.tanggal_mulai',
                'kg.tanggal_selesai',
                'kg.waktu_mulai',
                'kg.waktu_selesai',
                'kg.jenis',
                'kg.keterangan',
                'g.nama_guru',
            ])
            ->orderByDesc('kg.tanggal_mulai')
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => 'Rekap kehadiran guru berhasil diambil.',
            'data' => [
                'ringkasan_kehadiran' => $ringkasanKehadiran,
                'daftar_kehadiran' => $daftarKehadiran,
                'daftar_ketidakhadiran' => $daftarKetidakhadiran,
            ],
        ]);
    }

    /**
     * Rekap presensi siswa berdasarkan kelas dan tanggal.
     */
    public function rekapPresensiSiswa(Request $request)
    {
        $filters = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'id_kelas' => ['nullable', 'integer', 'exists:kelas,id_kelas'],
            'id_guru' => ['nullable', 'integer', 'exists:guru,id_guru'],
            'status' => ['nullable', 'in:Hadir,Sakit,Izin,Alpa'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = DB::table('presensi_siswa as ps')
            ->join('agenda as a', 'a.id_agenda', '=', 'ps.id_agenda')
            ->join('jadwal_pelajaran as jp', 'jp.id_jadwal', '=', 'a.id_jadwal')
            ->join('kelas as k', 'k.id_kelas', '=', 'jp.id_kelas')
            ->join('siswa as s', 's.id_siswa', '=', 'ps.id_siswa')
            ->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')
            ->join('guru as g', 'g.id_guru', '=', 'jp.id_guru');

        $this->filterTanggal($query, 'a.tanggal', $filters);

        if (!empty($filters['id_kelas'])) {
            $query->where('jp.id_kelas', $filters['id_kelas']);
        }

        if (!empty($filters['id_guru'])) {
            $query->where('jp.id_guru', $filters['id_guru']);
        }

        if (!empty($filters['status'])) {
            $query->where('ps.status', $filters['status']);
        }

        $ringkasan = (clone $query)
            ->select('ps.status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('ps.status')
            ->get();

        $daftar = (clone $query)
            ->select([
                'ps.id_presensi',
                'ps.status',
                'ps.keterangan',
                'a.id_agenda',
                'a.tanggal',
                's.nis',
                's.nama_siswa',
                'k.nama_kelas',
                'mp.nama_mapel',
                'g.nama_guru',
            ])
            ->orderByDesc('a.tanggal')
            ->orderBy('s.nama_siswa')
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'success' => true,
            'message' => 'Rekap presensi siswa berhasil diambil.',
            'data' => [
                'ringkasan' => $ringkasan,
                'daftar_presensi' => $daftar,
            ],
        ]);
    }

    /**
     * Menerapkan filter tanggal pada query.
     */
    private function filterTanggal($query, string $kolom, array $filters): void
    {
        if (!empty($filters['dari'])) {
            $query->whereDate($kolom, '>=', $filters['dari']);
        }

        if (!empty($filters['sampai'])) {
            $query->whereDate($kolom, '<=', $filters['sampai']);
        }
    }
}
