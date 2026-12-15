<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Database\Seeder;

/**
 * Akun sistem: Admin dan Kepala Sekolah.
 *
 * Akun berperan Super Admin, Admin, dan Kepala Sekolah tidak dibuat lewat
 * form maupun impor di panel; semuanya lewat seeder (Super Admin ada di
 * SuperAdminSeeder). Aman dijalankan berulang kali: akun yang sudah ada
 * tidak diubah, hanya perannya dipastikan terpasang.
 *
 * Jalankan:  php artisan db:seed --class=AkunSistemSeeder
 * Ganti username/password di bawah sebelum dipakai di server sungguhan.
 */
class AkunSistemSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            [
                'username' => 'admin',
                'nama_lengkap' => 'Admin Sekolah',
                'peran' => 'Admin',
            ],
            [
                'username' => 'kepala.sekolah',
                'nama_lengkap' => 'Kepala Sekolah',
                'peran' => 'Kepala Sekolah',
            ],
        ];

        foreach ($akun as $a) {
            $idPeran = Peran::where('nama_peran', $a['peran'])->value('id_peran');

            if (! $idPeran) {
                $this->command?->warn("Peran '{$a['peran']}' tidak ditemukan; akun {$a['username']} dilewati.");

                continue;
            }

            $user = Pengguna::firstOrCreate(
                ['username' => $a['username']],
                [
                    'nama_lengkap' => $a['nama_lengkap'],
                    'password' => 'GantiPasswordIni123!', // di-hash otomatis oleh cast 'hashed'
                    'status_aktif' => true,
                ]
            );

            $user->peran()->syncWithoutDetaching([$idPeran]);
        }
    }
}
