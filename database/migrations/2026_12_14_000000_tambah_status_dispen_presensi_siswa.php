<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Menambah nilai "Dispen" ke ENUM presensi_siswa.status tanpa mengubah nilai lain yang sudah ada.
return new class extends Migration {
    public function up(): void
    {
        if (!in_array(DB::getDriverName(), ['mysql', 'mariadb'])) return;
        $kolom = DB::select("SHOW COLUMNS FROM presensi_siswa LIKE 'status'")[0];
        preg_match_all("/'([^']+)'/", $kolom->Type, $m);
        $nilai = $m[1];
        if (!$nilai || in_array('Dispen', $nilai)) return;
        $nilai[] = 'Dispen';
        $daftar = implode(',', array_map(fn ($v) => "'" . str_replace("'", "''", $v) . "'", $nilai));
        $null = $kolom->Null === 'YES' ? 'NULL' : 'NOT NULL';
        $default = $kolom->Default !== null ? "DEFAULT '" . str_replace("'", "''", $kolom->Default) . "'" : '';
        DB::statement("ALTER TABLE presensi_siswa MODIFY status ENUM({$daftar}) {$null} {$default}");
    }

    public function down(): void
    {
        // Dibiarkan: menghapus nilai ENUM bisa merusak data presensi yang sudah memakai "Dispen".
    }
};