<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tiket bantuan: "Hubungi admin sekolah" di halaman login (tujuan Admin) dan
 * "Hubungi Super Admin" di panel Admin (tujuan Super Admin).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiket_bantuan', function (Blueprint $table) {
            $table->bigIncrements('id_tiket');
            $table->string('nomor', 30)->nullable()->unique();
            $table->enum('tujuan', ['Admin', 'Super Admin']);
            $table->unsignedBigInteger('id_pengguna')->nullable();
            $table->string('nama_pengirim', 100);
            $table->string('email_pengirim', 150);
            $table->text('masalah');
            $table->enum('status', ['Baru', 'Diproses', 'Selesai'])->default('Baru');
            $table->boolean('email_terkirim')->default(false);
            $table->timestamps();

            $table->index(['tujuan', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiket_bantuan');
    }
};
