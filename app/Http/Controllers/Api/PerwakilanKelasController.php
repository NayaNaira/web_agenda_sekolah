<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PerwakilanKelasController extends Controller
{
    /**
     * Menampilkan agenda pembelajaran kelas
     * berdasarkan penugasan Perwakilan Kelas.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'id_kelas' => ['nullable', 'integer'],
        ]);

        $tanggal = $validated['tanggal'];

        // Memastikan akun memiliki penugasan pada tanggal tersebut.
        $idKelas = $this->kelasDitugaskan(
            $request->user()->id_pengguna,
            $tanggal,
            $validated['id_kelas'] ?? null
        );

        // Mengubah tanggal menjadi nama hari Indonesia.
        $namaHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $hari = $namaHari[Carbon::parse($tanggal)->dayOfWeekIso];

        // Mengambil jadwal dan agenda pada kelas tersebut.
        $jadwal = DB::table('jadwal_pelajaran as jp')
            ->join('mata_pelajaran as mp', 'mp.id_mapel', '=', 'jp.id_mapel')
            ->join('guru as g', 'g.id_guru', '=', 'jp.id_guru')
            ->leftJoin('agenda as a', function ($join) use ($tanggal) {
                $join->on('a.id_jadwal', '=', 'jp.id_jadwal')
                    ->where('a.tanggal', '=', $tanggal);
            })
            ->where('jp.id_kelas', $idKelas)
            ->where('jp.hari', $hari)
            ->where('jp.status_aktif', true)
            ->whereDate('jp.berlaku_mulai', '<=', $tanggal)
            ->where(function ($query) use ($tanggal) {
                $query->whereNull('jp.berlaku_sampai')
                    ->orWhereDate('jp.berlaku_sampai', '>=', $tanggal);
            })
            ->select([
                'jp.id_jadwal',
                'jp.hari',
                'jp.jam_ke_mulai',
                'jp.jam_ke_selesai',
                'jp.waktu_mulai',
                'jp.waktu_selesai',
                'mp.nama_mapel',
                'g.nama_guru',
                'a.id_agenda',
                'a.materi',
                'a.status as status_agenda',
            ])
            ->orderBy('jp.jam_ke_mulai')
            ->get();

        // Status agenda yang belum memiliki data ditampilkan sebagai Belum Diisi.
        $jadwal->transform(function ($item) {
            $item->status_pengisian = $item->id_agenda
                ? $item->status_agenda
                : 'Belum Diisi';

            return $item;
        });

        $kelas = DB::table('kelas')
            ->where('id_kelas', $idKelas)
            ->first();

        $konfirmasi = DB::table('konfirmasi_agenda')
            ->where('id_kelas', $idKelas)
            ->where('tanggal', $tanggal)
            ->first();

        return response()->json([
            'success' => true,
            'message' => 'Agenda kelas berhasil diambil.',
            'data' => [
                'id_kelas' => $idKelas,
                'nama_kelas' => $kelas->nama_kelas,
                'tanggal' => $tanggal,
                'hari' => $hari,
                'jadwal' => $jadwal,
                'konfirmasi' => $konfirmasi
                    ? [
                        'status' => $konfirmasi->status,
                        'catatan' => $konfirmasi->catatan,
                        'waktu_konfirmasi' => $konfirmasi->waktu_konfirmasi,
                    ]
                    : [
                        'status' => 'Belum Dikonfirmasi',
                        'catatan' => null,
                        'waktu_konfirmasi' => null,
                    ],
            ],
        ]);
    }


    /**
     * Menyimpan konfirmasi agenda harian oleh Perwakilan Kelas.
     */
    public function konfirmasi(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'id_kelas' => ['nullable', 'integer'],
            'status' => ['required', 'in:Dikonfirmasi,Perlu Perbaikan'],
            'catatan' => [
                'nullable',
                'string',
                'max:5000',
                'required_if:status,Perlu Perbaikan',
            ],
        ]);

        $tanggal = $validated['tanggal'];

        // Memastikan kelas memang ditugaskan kepada pengguna.
        $idKelas = $this->kelasDitugaskan(
            $request->user()->id_pengguna,
            $tanggal,
            $validated['id_kelas'] ?? null
        );

        // Mengambil seluruh jadwal aktif kelas pada tanggal tersebut.
        $jadwal = DB::table('jadwal_pelajaran as jp')
            ->leftJoin('agenda as a', function ($join) use ($tanggal) {
                $join->on('a.id_jadwal', '=', 'jp.id_jadwal')
                    ->where('a.tanggal', '=', $tanggal);
            })
            ->where('jp.id_kelas', $idKelas)
            ->where('jp.hari', Carbon::parse($tanggal)->locale('id')->isoFormat('dddd'))
            ->where('jp.status_aktif', true)
            ->whereDate('jp.berlaku_mulai', '<=', $tanggal)
            ->where(function ($query) use ($tanggal) {
                $query->whereNull('jp.berlaku_sampai')
                    ->orWhereDate('jp.berlaku_sampai', '>=', $tanggal);
            })
            ->select([
                'jp.id_jadwal',
                'jp.jam_ke_mulai',
                'jp.jam_ke_selesai',
                'a.id_agenda',
                'a.status as status_agenda',
            ])
            ->get();

        if ($jadwal->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada jadwal pembelajaran untuk kelas ini pada tanggal tersebut.',
            ], 422);
        }

        // Periksa kelengkapan agenda sebelum menerima konfirmasi.
        if ($validated['status'] === 'Dikonfirmasi') {

            $belumLengkap = $jadwal
                ->filter(fn ($item) =>
                    !$item->id_agenda ||
                    $item->status_agenda !== 'Sudah Diisi'
                )
                ->map(fn ($item) => [
                    'id_jadwal' => $item->id_jadwal,
                    'jam_ke_mulai' => $item->jam_ke_mulai,
                    'jam_ke_selesai' => $item->jam_ke_selesai,
                    'status_pengisian' => !$item->id_agenda
                        ? 'Belum Diisi'
                        : $item->status_agenda,
                ])
                ->values();

            if ($belumLengkap->isNotEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Agenda belum lengkap. Periksa kembali seluruh sesi pembelajaran.',
                    'data' => [
                        'jadwal_belum_lengkap' => $belumLengkap,
                    ],
                ], 422);
            }
        }

        // Satu kelas hanya boleh memiliki satu konfirmasi per tanggal.
        $sudahAda = DB::table('konfirmasi_agenda')
            ->where('id_kelas', $idKelas)
            ->where('tanggal', $tanggal)
            ->exists();

        if ($sudahAda) {
            return response()->json([
                'success' => false,
                'message' => 'Kelas ini sudah dikonfirmasi untuk tanggal tersebut.',
            ], 409);
        }

        $waktu = now();

        $idKonfirmasi = DB::table('konfirmasi_agenda')->insertGetId([
            'id_kelas' => $idKelas,
            'tanggal' => $tanggal,
            'id_pengguna' => $request->user()->id_pengguna,
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
            'waktu_konfirmasi' => $waktu,
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Konfirmasi agenda kelas berhasil disimpan.',
            'data' => [
                'id_konfirmasi' => $idKonfirmasi,
                'id_kelas' => $idKelas,
                'tanggal' => $tanggal,
                'status' => $validated['status'],
                'catatan' => $validated['catatan'] ?? null,
                'waktu_konfirmasi' => $waktu->toDateTimeString(),
            ],
        ], 201);
    }


    /**
     * Memastikan pengguna merupakan siswa yang sedang
     * ditugaskan menjadi Perwakilan Kelas.
     */
    private function kelasDitugaskan(
        int $idPengguna,
        string $tanggal,
        ?int $idKelas = null
    ): int {

        $siswa = DB::table('siswa')
            ->where('id_pengguna', $idPengguna)
            ->where('status_aktif', true)
            ->first();

        abort_if(
            !$siswa,
            403,
            'Akun Perwakilan Kelas belum terhubung dengan data siswa.'
        );

        $kelasIds = DB::table('penugasan_perwakilan_kelas')
            ->where('id_siswa', $siswa->id_siswa)
            ->whereDate('berlaku_mulai', '<=', $tanggal)
            ->where(function ($query) use ($tanggal) {
                $query->whereNull('berlaku_sampai')
                    ->orWhereDate('berlaku_sampai', '>=', $tanggal);
            })
            ->when($idKelas !== null, function ($query) use ($idKelas) {
                $query->where('id_kelas', $idKelas);
            })
            ->distinct()
            ->pluck('id_kelas');

        abort_if(
            $kelasIds->isEmpty(),
            403,
            'Kamu tidak memiliki penugasan untuk kelas tersebut pada tanggal ini.'
        );

        abort_if(
            $idKelas === null && $kelasIds->count() > 1,
            422,
            'Akun memiliki beberapa penugasan. Sertakan parameter id_kelas.'
        );

        return (int) $kelasIds->first();
    }
}
