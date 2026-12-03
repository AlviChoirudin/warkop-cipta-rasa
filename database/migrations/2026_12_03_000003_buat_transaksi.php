<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $t) {
            $t->id('id_penjualan');
            $t->date('tanggal');
            $t->time('jam');
            $t->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
        });

        Schema::create('detail_penjualan', function (Blueprint $t) {
            $t->id('id_detail');
            $t->foreignId('id_penjualan')->constrained('penjualan', 'id_penjualan')->cascadeOnDelete();
            $t->foreignId('id_menu')->constrained('menu', 'id_menu');
            $t->unsignedInteger('jumlah_porsi');
        });

        Schema::create('pesanan', function (Blueprint $t) {
            $t->id('id_pesanan');
            $t->foreignId('id_supplier')->constrained('supplier', 'id_supplier');
            $t->date('tanggal_dibuat');
            $t->date('tanggal_dibutuhkan');
            $t->enum('status', ['disiapkan', 'dipesan', 'diterima', 'dibatalkan']);
            $t->text('teks_pesan')->nullable(); // kosong bila data pribadi supplier sudah dihapus
            $t->date('tanggal_diterima')->nullable();
            $t->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
        });

        Schema::create('detail_pesanan', function (Blueprint $t) {
            $t->id('id_detail');
            $t->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $t->foreignId('id_bahan')->constrained('bahan', 'id_bahan');
            $t->decimal('jumlah_dipesan', 12, 2);
            $t->unique(['id_pesanan', 'id_bahan']);
        });

        Schema::create('transaksi_stok', function (Blueprint $t) {
            $t->id('id_transaksi');
            $t->foreignId('id_bahan')->constrained('bahan', 'id_bahan');
            $t->enum('jenis', ['masuk', 'keluar_menu', 'pemakaian', 'penyesuaian']);
            $t->decimal('jumlah', 12, 2); // positif; penyesuaian bertanda +/−
            $t->date('tanggal')->index();
            $t->string('alasan', 200)->nullable(); // wajib untuk penyesuaian
            $t->foreignId('id_supplier')->nullable()->constrained('supplier', 'id_supplier');
            $t->foreignId('id_pesanan')->nullable()->constrained('pesanan', 'id_pesanan');
            $t->foreignId('id_penjualan')->nullable()->constrained('penjualan', 'id_penjualan');
            $t->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
            $t->dateTime('dibuat_pada');
        });
    }

    public function down(): void
    {
        foreach (['transaksi_stok', 'detail_pesanan', 'pesanan', 'detail_penjualan', 'penjualan'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
