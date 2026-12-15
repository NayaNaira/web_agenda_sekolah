<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Zona waktu aplikasi diubah dari UTC ke Asia/Jakarta (WIB, UTC+7).
 * Baris log lama tersimpan dalam UTC, jadi digeser +7 jam agar tampil benar.
 * Jalankan hanya sekali (migrasi Laravel otomatis hanya berjalan sekali).
 */
return new class extends Migration
{
    private array $tabel = ['login_logs', 'riwayat_impor_ekspor'];

    public function up(): void
    {
        foreach ($this->tabel as $nama) {
            if (! Schema::hasTable($nama)) {
                continue;
            }

            DB::statement("UPDATE `{$nama}` SET created_at = DATE_ADD(created_at, INTERVAL 7 HOUR) WHERE created_at IS NOT NULL");

            if (Schema::hasColumn($nama, 'updated_at')) {
                DB::statement("UPDATE `{$nama}` SET updated_at = DATE_ADD(updated_at, INTERVAL 7 HOUR) WHERE updated_at IS NOT NULL");
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tabel as $nama) {
            if (! Schema::hasTable($nama)) {
                continue;
            }

            DB::statement("UPDATE `{$nama}` SET created_at = DATE_SUB(created_at, INTERVAL 7 HOUR) WHERE created_at IS NOT NULL");

            if (Schema::hasColumn($nama, 'updated_at')) {
                DB::statement("UPDATE `{$nama}` SET updated_at = DATE_SUB(updated_at, INTERVAL 7 HOUR) WHERE updated_at IS NOT NULL");
            }
        }
    }
};
