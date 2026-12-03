<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $t) {
            $t->id('id_pengguna');
            $t->string('username', 50)->unique();
            $t->string('password_hash');
            $t->string('nama', 100);
            $t->enum('peran', ['pemilik', 'pegawai']);
            $t->boolean('aktif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
