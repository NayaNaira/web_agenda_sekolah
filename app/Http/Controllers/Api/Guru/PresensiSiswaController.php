<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresensiSiswaController extends Controller
{
    /**
     * Melihat daftar siswa dan status presensinya.
     */
    public function index(Request $request, int $id)
    {
        $agenda = $this->agendaMilikGuru($request, $id);

        $idKelas = $agenda->jadwal->id_kelas;

        $daftarSiswa = DB::table('siswa as s')
            ->leftJoin('presensi_siswa as ps', function ($join) use ($id) {
                $join->on('ps.id_siswa', '=', 's.id_siswa')
                    ->where('ps.id_agenda', '=', $id);
            })
            ->where('s.id_kelas', $idKelas)
            ->where('s.status_aktif', true)
            ->select([
                's.id_siswa',
                's.nis',
                's.nama_siswa',
                'ps.status as status_presensi',
                'ps.keterangan',
            ])
            ->orderBy('s.nama_siswa')
            ->get();

        $daftarSiswa->transform(function ($siswa) {
            $siswa->status_presensi =
                $siswa->status_presensi ?? 'Belum Dicatat';

            return $siswa;
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar presensi siswa berhasil diambil.',
            'data' => [
                'id_agenda' => $agenda->id_agenda,
                'tanggal' => $agenda->tanggal->format('Y-m-d'),
                'id_kelas' => $idKelas,
                'materi' => $agenda->materi,
                'daftar_siswa' => $daftarSiswa,
            ],
        ]);
    }

    /**
     * Menyimpan atau memperbarui presensi beberapa siswa.
     */
    public function store(Request $request, int $id)
    {
        $agenda = $this->agendaMilikGuru($request, $id);

        $validated = $request->validate([
            'presensi' => ['required', 'array', 'min:1'],
            'presensi.*.id_siswa' => [
                'required',
                'integer',
                'distinct',
            ],
            'presensi.*.status' => [
                'required',
                'in:Hadir,Sakit,Izin,Alpa',
            ],
            'presensi.*.keterangan' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $idKelas = $agenda->jadwal->id_kelas;

        $idSiswa = collect($validated['presensi'])
            ->pluck('id_siswa')
            ->unique()
            ->values();

        $jumlahSiswaValid = DB::table('siswa')
            ->where('id_kelas', $idKelas)
            ->where('status_aktif', true)
            ->whereIn('id_siswa', $idSiswa)
            ->count();

        if ($jumlahSiswaValid !== $idSiswa->count()) {
            return response()->json([
                'success' => false,
                'message' => 'Terdapat siswa yang bukan anggota kelas agenda ini atau tidak aktif.',
            ], 422);
        }

        $waktu = now();

        $dataPresensi = collect($validated['presensi'])
            ->map(function ($item) use ($id, $waktu) {
                return [
                    'id_agenda' => $id,
                    'id_siswa' => $item['id_siswa'],
                    'status' => $item['status'],
                    'keterangan' => $item['keterangan'] ?? null,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ];
            })
            ->all();

        DB::table('presensi_siswa')->upsert(
            $dataPresensi,
            ['id_agenda', 'id_siswa'],
            ['status', 'keterangan', 'updated_at']
        );

        return response()->json([
            'success' => true,
            'message' => 'Presensi siswa berhasil disimpan.',
            'data' => [
                'id_agenda' => $id,
                'jumlah_siswa_diproses' => count($dataPresensi),
            ],
        ]);
    }

    /**
     * Memastikan agenda menjadi kewenangan guru yang login.
     */
    private function agendaMilikGuru(Request $request, int $id): Agenda
    {
        $idGuru = $request->user()->guru?->id_guru;

        abort_if(
            !$idGuru,
            403,
            'Akun ini belum terhubung dengan data guru.'
        );

        return Agenda::with('jadwal')
            ->where('id_agenda', $id)
            ->where(function ($query) use ($idGuru) {
                $query->where('id_guru_pengisi', $idGuru)
                    ->orWhereHas('jadwal', function ($jadwal) use ($idGuru) {
                        $jadwal->where('id_guru', $idGuru);
                    });
            })
            ->firstOrFail();
    }
}
