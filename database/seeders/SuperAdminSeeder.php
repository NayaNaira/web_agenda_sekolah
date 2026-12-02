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
            ['username' => 'superadmin'],
            [
                'nama_lengkap' => 'Super Admin',
                'password' => 'GantiPasswordIni123!', // di-hash otomatis oleh cast 'hashed'
                'status_aktif' => true,
            ]
        );

        $idPeran = Peran::where('nama_peran', 'Super Admin')->value('id_peran');
        $user->peran()->syncWithoutDetaching([$idPeran]);
    }
}
