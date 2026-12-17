<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = Pengguna::firstOrCreate(
            // Login memakai email. Isi SEED_SUPERADMIN_EMAIL di .env dengan email asli:
            // kode OTP lupa password dikirim ke email Super Admin.
            ['email' => env('SEED_SUPERADMIN_EMAIL', 'superadmin@sekolah.local')],
            [
                'nama_lengkap' => 'Super Admin',
                'password' => 'test1234', // di-hash otomatis oleh cast 'hashed'
                'status_aktif' => true,
            ]
        );

        $idPeran = Peran::where('nama_peran', 'Super Admin')->value('id_peran');
        $user->peran()->syncWithoutDetaching([$idPeran]);
    }
}
