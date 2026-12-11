<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DataUjiSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder ini hanya boleh dijalankan di lingkungan lokal.
        if (!app()->environment('local')) {
            throw new RuntimeException(
                'DataUjiSeeder hanya boleh dijalankan di environment local.'
            );
        }

        DB::transaction(function () {

            $waktu = now();

            /*
            |--------------------------------------------------------------------------
            | 1. Ambil akun Guru Uji yang sudah dibuat sebelumnya
            |--------------------------------------------------------------------------
            */

            $akunGuru = Pengguna::where(
                'username',
                'guru.uji'
            )->firstOrFail();

            $idRoleGuru = DB::table('peran')
                ->where('nama_peran', 'Guru Pengajar')
                ->value('id_peran');

            if (!$idRoleGuru) {
                throw new RuntimeException('Role Guru Pengajar tidak ditemukan.');
            }

            $akunGuru->peran()->syncWithoutDetaching([$idRoleGuru]);

            $guru = Guru::where(
                'id_pengguna',
                $akunGuru->id_pengguna
            )->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | 2. Buat akun Perwakilan Kelas
            |--------------------------------------------------------------------------
            */

            $akunWakil = Pengguna::firstOrCreate(
                ['username' => 'perwakilan.uji'],
                [
                    'nama_lengkap' => 'Perwakilan Uji',
                    'email' => null,
                    'password' => 'WakilUji#2026',
                    'status_aktif' => true,
                ]
            );

            $idRoleWakil = DB::table('peran')
                ->where('nama_peran', 'Perwakilan Kelas')
                ->value('id_peran');

            if (!$idRoleWakil) {
                throw new RuntimeException('Role Perwakilan Kelas tidak ditemukan.');
            }

            $akunWakil->peran()->syncWithoutDetaching([$idRoleWakil]);

            /*
            |--------------------------------------------------------------------------
            | 3. Tahun ajaran
            |--------------------------------------------------------------------------
            */

            $idTahun = $this->simpanData(
                'tahun_ajaran',
                [
                    'nama_tahun_ajaran' => 'UJI-2026/2027',
                    'semester' => 'Ganjil',
                ],
                [
                    'tanggal_mulai' => '2026-07-01',
                    'tanggal_selesai' => '2026-12-31',
                    'status_aktif' => true,
                ],
                'id_tahun_ajaran'
            );

            /*
            |--------------------------------------------------------------------------
            | 4. Kelas
            |--------------------------------------------------------------------------
            */

            $idKelas = $this->simpanData(
                'kelas',
                [
                    'kode_kelas' => 'UJI-X-01',
                ],
                [
                    'nama_kelas' => 'Kelas Uji X',
                    'tingkat' => 'X',
                    'status_aktif' => true,
                ],
                'id_kelas'
            );

            /*
            |--------------------------------------------------------------------------
            | 5. Mata pelajaran
            |--------------------------------------------------------------------------
            */

            $idMapel = $this->simpanData(
                'mata_pelajaran',
                [
                    'kode_mapel' => 'UJI-MAPEL-01',
                ],
                [
                    'id_kurikulum' => null,
                    'nama_mapel' => 'Mata Pelajaran Uji',
                    'status_aktif' => true,
                ],
                'id_mapel'
            );

            /*
            |--------------------------------------------------------------------------
            | 6. Data siswa
            |--------------------------------------------------------------------------
            */

            $daftarSiswa = [
                ['nis' => 'UJI001', 'nama' => 'Siswa Uji 1'],
                ['nis' => 'UJI002', 'nama' => 'Siswa Uji 2'],
                ['nis' => 'UJI003', 'nama' => 'Siswa Uji 3'],
                ['nis' => 'UJI004', 'nama' => 'Siswa Uji 4'],
                ['nis' => 'UJI005', 'nama' => 'Siswa Uji 5'],
            ];

            $idSiswa = [];

            foreach ($daftarSiswa as $index => $siswa) {

                $idPengguna = $index === 0
                    ? $akunWakil->id_pengguna
                    : null;

                $idSiswa[$siswa['nis']] = $this->simpanData(
                    'siswa',
                    ['nis' => $siswa['nis']],
                    [
                        'id_pengguna' => $idPengguna,
                        'id_kelas' => $idKelas,
                        'nama_siswa' => $siswa['nama'],
                        'status_aktif' => true,
                    ],
                    'id_siswa'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 7. Penugasan Perwakilan Kelas
            |--------------------------------------------------------------------------
            */

            $this->simpanData(
                'penugasan_perwakilan_kelas',
                [
                    'id_kelas' => $idKelas,
                    'id_siswa' => $idSiswa['UJI001'],
                    'berlaku_mulai' => '2026-07-01',
                ],
                [
                    'berlaku_sampai' => '2026-12-31',
                ],
                'id_penugasan'
            );

            /*
            |--------------------------------------------------------------------------
            | 8. Jadwal pelajaran
            |--------------------------------------------------------------------------
            */

            $idJadwal = $this->simpanData(
                'jadwal_pelajaran',
                [
                    'id_tahun_ajaran' => $idTahun,
                    'id_kelas' => $idKelas,
                    'id_mapel' => $idMapel,
                    'id_guru' => $guru->id_guru,
                    'hari' => 'Senin',
                    'jam_ke_mulai' => 1,
                    'jam_ke_selesai' => 2,
                ],
                [
                    'waktu_mulai' => '07:00:00',
                    'waktu_selesai' => '08:30:00',
                    'berlaku_mulai' => '2026-07-01',
                    'berlaku_sampai' => '2026-12-31',
                    'status_aktif' => true,
                ],
                'id_jadwal'
            );

            /*
            |--------------------------------------------------------------------------
            | 9. Agenda pembelajaran
            |--------------------------------------------------------------------------
            */

            $idAgenda = $this->simpanData(
                'agenda',
                [
                    'id_jadwal' => $idJadwal,
                    'tanggal' => '2026-12-07',
                ],
                [
                    'id_guru_pengisi' => $guru->id_guru,
                    'jenis_materi' => 'Teori',
                    'materi' => 'Pengenalan Materi Pembelajaran Uji',
                    'catatan' => 'Agenda dummy untuk pengujian API.',
                    'status' => 'Sudah Diisi',
                    'catatan_perbaikan' => null,
                ],
                'id_agenda'
            );

            /*
            |--------------------------------------------------------------------------
            | 10. Presensi siswa
            |--------------------------------------------------------------------------
            */

            $daftarPresensi = [
                ['UJI001', 'Hadir', null],
                ['UJI002', 'Sakit', 'Tidak hadir karena sakit.'],
                ['UJI003', 'Izin', 'Izin keperluan keluarga.'],
                ['UJI004', 'Alpa', 'Tidak ada keterangan.'],
                ['UJI005', 'Hadir', null],
            ];

            foreach ($daftarPresensi as [$nis, $status, $keterangan]) {

                $this->simpanData(
                    'presensi_siswa',
                    [
                        'id_agenda' => $idAgenda,
                        'id_siswa' => $idSiswa[$nis],
                    ],
                    [
                        'status' => $status,
                        'keterangan' => $keterangan,
                    ],
                    'id_presensi'
                );
            }

            $this->command?->info(
                'Data dummy E-Agenda berhasil dibuat atau diperbarui.'
            );
        });
    }

    /**
     * Membuat atau memperbarui data berdasarkan identitasnya.
     * Aman dijalankan ulang tanpa menggandakan data UJI.
     */
    private function simpanData(
        string $tabel,
        array $identitas,
        array $data,
        string $primaryKey
    ): int {

        $query = DB::table($tabel)->where($identitas);

        $data['updated_at'] = now();

        $existing = $query->first();

        if ($existing) {
            $query->update($data);

            return (int) $existing->{$primaryKey};
        }

        return (int) DB::table($tabel)->insertGetId(
            array_merge($identitas, $data, [
                'created_at' => now(),
            ]),
            $primaryKey
        );
    }
}
