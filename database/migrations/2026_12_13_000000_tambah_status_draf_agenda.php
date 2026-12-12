<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Menambah nilai "Draf" ke kolom agenda.status. Sesuaikan kalau kolommu bukan ENUM MySQL.
return new class extends Migration {
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE agenda MODIFY status ENUM('Draf','Sudah Diisi','Perlu Perbaikan') NOT NULL DEFAULT 'Sudah Diisi'");
        }
    }

    public function down(): void
    {
        DB::table('agenda')->where('status', 'Draf')->update(['status' => 'Perlu Perbaikan']);
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE agenda MODIFY status ENUM('Sudah Diisi','Perlu Perbaikan') NOT NULL DEFAULT 'Sudah Diisi'");
        }
    }
};
