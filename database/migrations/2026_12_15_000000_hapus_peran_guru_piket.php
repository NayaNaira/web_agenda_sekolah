<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Peran "Guru Piket" digabung ke "Admin".
 *
 * Semua akun yang sebelumnya Guru Piket otomatis mendapat peran Admin,
 * lalu peran Guru Piket dihapus dari tabel peran.
 */
return new class extends Migration
{
    public function up(): void
    {
        $idPiket = DB::table('peran')->where('nama_peran', 'Guru Piket')->value('id_peran');

        if (! $idPiket) {
            return;
        }

        $idAdmin = DB::table('peran')->where('nama_peran', 'Admin')->value('id_peran');

        DB::transaction(function () use ($idPiket, $idAdmin) {
            if ($idAdmin) {
                $sudahAdmin = DB::table('pengguna_peran')
                    ->where('id_peran', $idAdmin)
                    ->pluck('id_pengguna');

                $akunPiket = DB::table('pengguna_peran')
                    ->where('id_peran', $idPiket)
                    ->whereNotIn('id_pengguna', $sudahAdmin)
                    ->pluck('id_pengguna');

                foreach ($akunPiket as $idPengguna) {
                    DB::table('pengguna_peran')->insert([
                        'id_pengguna' => $idPengguna,
                        'id_peran' => $idAdmin,
                    ]);
                }
            }

            DB::table('pengguna_peran')->where('id_peran', $idPiket)->delete();
            DB::table('peran')->where('id_peran', $idPiket)->delete();
        });
    }

    public function down(): void
    {
        // Penggabungan peran tidak dapat dikembalikan otomatis.
    }
};
