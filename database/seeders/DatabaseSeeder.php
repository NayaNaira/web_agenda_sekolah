<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Akun Super Admin, Admin, dan Kepala Sekolah hanya dibuat lewat seeder.
     */
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            AkunSistemSeeder::class,
        ]);
    }
}
