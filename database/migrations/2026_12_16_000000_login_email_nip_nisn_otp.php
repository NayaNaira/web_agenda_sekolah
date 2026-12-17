<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - Login memakai email (bukan username); kolom `pengguna.username` menjadi `pengguna.nip`.
 * - Siswa mendapat kolom NISN.
 * - Log login mencatat email.
 * - Tabel OTP untuk lupa password (kode dikirim ke email Super Admin).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- pengguna: email wajib & unik, username -> nip ----
        foreach (DB::table('pengguna')->where(fn ($q) => $q->whereNull('email')->orWhere('email', ''))->get() as $u) {
            // Placeholder agar kolom bisa NOT NULL. WAJIB diganti dengan email asli lewat panel.
            DB::table('pengguna')->where('id_pengguna', $u->id_pengguna)->update([
                'email' => strtolower(preg_replace('/[^A-Za-z0-9._-]/', '', $u->username)) . '@belum-diisi.local',
            ]);
        }

        Schema::table('pengguna', function (Blueprint $table) {
            $table->renameColumn('username', 'nip');
        });

        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('nip', 40)->nullable()->change();
            $table->string('email', 150)->nullable(false)->change();
        });

        // NIP diambil dari data guru yang terhubung; akun lain dikosongkan.
        DB::statement('UPDATE pengguna p LEFT JOIN guru g ON g.id_pengguna = p.id_pengguna SET p.nip = g.nip');

        // ---- siswa: tambah NISN ----
        Schema::table('siswa', function (Blueprint $table) {
            $table->string('nisn', 20)->nullable()->unique()->after('nis');
        });

        // ---- login_logs: username -> email ----
        Schema::table('login_logs', function (Blueprint $table) {
            $table->renameColumn('username', 'email');
        });
        Schema::table('login_logs', function (Blueprint $table) {
            $table->string('email', 150)->nullable()->change();
        });
        DB::statement('UPDATE login_logs l JOIN pengguna p ON p.id_pengguna = l.id_pengguna SET l.email = p.email');

        // ---- OTP lupa password ----
        Schema::create('otp_reset_password', function (Blueprint $table) {
            $table->bigIncrements('id_otp');
            $table->string('email', 150)->index();
            $table->string('kode_hash', 64);
            $table->unsignedTinyInteger('percobaan')->default(0);
            $table->timestamp('kedaluwarsa_pada');
            $table->timestamp('digunakan_pada')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_reset_password');

        Schema::table('login_logs', function (Blueprint $table) {
            $table->renameColumn('email', 'username');
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropUnique(['nisn']);
            $table->dropColumn('nisn');
        });

        Schema::table('pengguna', function (Blueprint $table) {
            $table->renameColumn('nip', 'username');
        });
        DB::statement("UPDATE pengguna SET username = SUBSTRING_INDEX(email, '@', 1) WHERE username IS NULL OR username = ''");
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('username', 50)->nullable(false)->change();
        });
    }
};
