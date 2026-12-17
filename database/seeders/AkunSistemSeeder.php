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
 * Login memakai email. Atur SEED_ADMIN_EMAIL / SEED_KEPSEK_EMAIL di .env. Password bawaan: test1234;
 * ganti sebelum dipakai di server sungguhan.
 */
class AkunSistemSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            [
                'email' => env('SEED_ADMIN_EMAIL', 'admin@sekolah.local'),
                'nama_lengkap' => 'Admin Sekolah',
                'peran' => 'Admin',
            ],
            [
                'email' => env('SEED_KEPSEK_EMAIL', 'kepsek@sekolah.local'),
                'nama_lengkap' => 'Kepala Sekolah',
                'peran' => 'Kepala Sekolah',
            ],
        ];

        foreach ($akun as $a) {
            $idPeran = Peran::where('nama_peran', $a['peran'])->value('id_peran');

            if (! $idPeran) {
                $this->command?->warn("Peran '{$a['peran']}' tidak ditemukan; akun {$a['email']} dilewati.");

                continue;
            }

            $user = Pengguna::firstOrCreate(
                ['email' => $a['email']],
                [
                    'nama_lengkap' => $a['nama_lengkap'],
                    'password' => 'test1234', // di-hash otomatis oleh cast 'hashed'
                    'status_aktif' => true,
                ]
            );

            $user->peran()->syncWithoutDetaching([$idPeran]);
        }
    }
}
