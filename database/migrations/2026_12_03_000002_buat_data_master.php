<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $t) {
            $t->id('id_supplier');
            $t->string('nama', 100);
            $t->string('no_whatsapp', 15)->nullable(); // format 62…; kosong bila data pribadi sudah dihapus
            $t->boolean('aktif')->default(true);
        });

        Schema::create('bahan', function (Blueprint $t) {
            $t->id('id_bahan');
            $t->string('nama', 100)->unique();
            $t->string('satuan', 30);
            $t->decimal('stok_awal', 12, 2)->default(0);
            $t->decimal('stok_minimum', 12, 2)->default(0);
            $t->foreignId('id_supplier')->nullable()->constrained('supplier', 'id_supplier')->nullOnDelete();
            $t->boolean('aktif')->default(true);
        });

        Schema::create('menu', function (Blueprint $t) {
            $t->id('id_menu');
            $t->string('nama_menu', 100)->unique();
            $t->boolean('aktif')->default(true);
        });

        Schema::create('resep', function (Blueprint $t) {
            $t->id('id_resep');
            $t->foreignId('id_menu')->constrained('menu', 'id_menu')->cascadeOnDelete();
            $t->foreignId('id_bahan')->constrained('bahan', 'id_bahan');
            $t->decimal('jumlah_per_porsi', 12, 2);
            $t->unique(['id_menu', 'id_bahan']);
        });
    }

    public function down(): void
    {
        foreach (['resep', 'menu', 'bahan', 'supplier'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
