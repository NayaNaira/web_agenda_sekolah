<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('login_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pengguna')->nullable();
            $table->foreign('id_pengguna')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete();
            $table->string('username')->nullable();
            $table->string('event');              // login, failed, logout
            $table->string('guard')->nullable();  // web / sanctum
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['id_pengguna', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_logs');
    }
};
