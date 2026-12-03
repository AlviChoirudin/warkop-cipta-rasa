<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CatatController;
use App\Http\Controllers\EksporController;
use App\Http\Controllers\MasukController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [MasukController::class, 'form'])->name('login');
    Route::post('/masuk', [MasukController::class, 'masuk'])->middleware('throttle:10,1')->name('masuk');
});

Route::middleware(['auth', 'aktif'])->group(function () {
    Route::post('/keluar', [MasukController::class, 'keluar'])->name('keluar');
    Route::get('/', BerandaController::class)->name('beranda');
    Route::view('/lainnya', 'lainnya')->name('lainnya');

    Route::get('/stok', [StokController::class, 'index'])->name('stok');
    Route::get('/stok/{bahan}', [StokController::class, 'show'])->whereNumber('bahan')->name('stok.show');

    Route::get('/catat/{tab?}', [CatatController::class, 'index'])->whereIn('tab', ['menu', 'masuk', 'pakai', 'penyesuaian'])->name('catat');
    Route::post('/catat/menu', [CatatController::class, 'menu'])->name('catat.menu');
    Route::post('/catat/masuk', [CatatController::class, 'masuk'])->name('catat.masuk');
    Route::post('/catat/pakai', [CatatController::class, 'pakai'])->name('catat.pakai');

    Route::get('/terima', [PesananController::class, 'daftarTerima'])->name('terima');
    Route::get('/terima/{pesanan}', [PesananController::class, 'formTerima'])->name('terima.form');
    Route::post('/terima/{pesanan}', [PesananController::class, 'terima'])->name('terima.simpan');

    Route::middleware('pemilik')->group(function () {
        Route::post('/catat/penyesuaian', [CatatController::class, 'penyesuaian'])->name('catat.penyesuaian');

        Route::resource('stok', StokController::class)->parameters(['stok' => 'bahan'])->except(['index', 'show']);
        Route::resource('menu', MenuController::class)->except('show');
        Route::resource('supplier', SupplierController::class)->except('show');

        Route::get('/belanja', [BelanjaController::class, 'index'])->name('belanja');
        Route::get('/belanja/{supplier}/pesan', [BelanjaController::class, 'pratinjau'])->name('belanja.pratinjau');
        Route::post('/belanja/{supplier}/pesan', [BelanjaController::class, 'simpan'])->name('belanja.simpan');

        Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan');
        Route::post('/pesanan/{pesanan}/dipesan', [PesananController::class, 'dipesan'])->name('pesanan.dipesan');
        Route::post('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');

        Route::get('/riwayat', RiwayatController::class)->name('riwayat');
        Route::get('/ekspor', [EksporController::class, 'index'])->name('ekspor');
        Route::get('/ekspor/{data}.csv', [EksporController::class, 'unduh'])->name('ekspor.unduh');

        Route::get('/akun', [AkunController::class, 'index'])->name('akun');
        Route::get('/akun/baru', [AkunController::class, 'create'])->name('akun.create');
        Route::post('/akun', [AkunController::class, 'store'])->name('akun.store');
        Route::get('/akun/{pengguna}/sandi', [AkunController::class, 'sandi'])->name('akun.sandi');
        Route::put('/akun/{pengguna}/sandi', [AkunController::class, 'simpanSandi'])->name('akun.sandi.simpan');
        Route::post('/akun/{pengguna}/status', [AkunController::class, 'status'])->name('akun.status');
    });
});
