<?php

namespace Database\Seeders;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\Pesanan;
use App\Models\Supplier;
use App\Models\TransaksiStok;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Data contoh: riwayat enam hari terakhir. Stok awal dihitung mundur dari stok akhir yang diinginkan. */
class DatabaseSeeder extends Seeder
{
    /** nama => [satuan, minimum, supplier, stok akhir] */
    private const BAHAN = [
        'Kopi hitam sachet' => ['sachet', 20, 0, 15],
        'Kopi susu sachet' => ['sachet', 20, 0, 46],
        'Teh celup' => ['kantong', 15, 0, 0],
        'Gula pasir' => ['gram', 1000, 0, 2400],
        'Susu kental manis sachet' => ['sachet', 10, 0, 10],
        'Mie instan goreng' => ['bungkus', 20, 0, 34],
        'Mie instan kuah' => ['bungkus', 20, 0, 12],
        'Minyak goreng' => ['ml', 1000, 0, 1800],
        'Telur ayam' => ['butir', 30, 1, 18],
        'Air galon' => ['galon', 2, 2, 1],
        'Gas LPG 3 kg' => ['tabung', 1, 2, 2],
        'Es batu' => ['bungkus', 5, 2, 0],
    ];

    /** nama => [porsi dasar per hari, resep] */
    private const MENU = [
        'Kopi hitam' => [14, ['Kopi hitam sachet' => 1, 'Gula pasir' => 10]],
        'Kopi susu' => [10, ['Kopi susu sachet' => 1]],
        'Teh manis' => [8, ['Teh celup' => 1, 'Gula pasir' => 15]],
        'Teh susu' => [4, ['Teh celup' => 1, 'Susu kental manis sachet' => 1]],
        'Susu putih' => [3, ['Susu kental manis sachet' => 1]],
        'Indomie goreng' => [6, ['Mie instan goreng' => 1]],
        'Indomie kuah' => [5, ['Mie instan kuah' => 1]],
        'Indomie goreng telur' => [4, ['Mie instan goreng' => 1, 'Telur ayam' => 1, 'Minyak goreng' => 10]],
        'Indomie kuah telur' => [3, ['Mie instan kuah' => 1, 'Telur ayam' => 1]],
        'Telur ceplok' => [3, ['Telur ayam' => 1, 'Minyak goreng' => 15]],
    ];

    private array $bahan = [];

    private array $menu = [];

    private int $pegawai;

    public function run(): void
    {
        DB::transaction(fn () => $this->isi());
    }

    private function isi(): void
    {
        $pemilik = Pengguna::create(['username' => 'pemilik', 'password_hash' => 'warkop123', 'nama' => 'Pak Asep', 'peran' => 'pemilik'])->id_pengguna;
        $this->pegawai = Pengguna::create(['username' => 'pegawai', 'password_hash' => 'pegawai123', 'nama' => 'Rina', 'peran' => 'pegawai'])->id_pengguna;

        $sup = collect([
            ['Toko Grosir Berkah', '6281200000101'],
            ['Agen Telur Pak Ujang', '6281200000202'],
            ['Depot Air & Gas Sumber Rejeki', '6281200000303'],
        ])->map(fn ($s) => Supplier::create(['nama' => $s[0], 'no_whatsapp' => $s[1]])->id_supplier);

        foreach (self::BAHAN as $nama => [$satuan, $min, $s]) {
            $this->bahan[$nama] = Bahan::create(['nama' => $nama, 'satuan' => $satuan, 'stok_minimum' => $min, 'id_supplier' => $sup[$s]])->id_bahan;
        }
        foreach (self::MENU as $nama => [, $resep]) {
            $m = Menu::create(['nama_menu' => $nama]);
            foreach ($resep as $b => $n) {
                $m->resep()->create(['id_bahan' => $this->bahan[$b], 'jumlah_per_porsi' => $n]);
            }
            $this->menu[$nama] = $m->id_menu;
        }

        $p1 = $this->pesanan($sup[1], -5, -4, 'diterima', -4, 'Telur ayam', 30, 'Agen Telur Pak Ujang', $pemilik);
        $this->pesanan($sup[2], -1, 0, 'dipesan', null, 'Air galon', 3, 'Depot Air & Gas Sumber Rejeki', $pemilik);

        $this->trx(-6, '07:10', 'Mie instan goreng', 'masuk', 40, ['id_supplier' => $sup[0]]);
        $this->trx(-6, '07:10', 'Mie instan kuah', 'masuk', 40, ['id_supplier' => $sup[0]]);
        $this->trx(-6, '16:00', 'Air galon', 'pemakaian', 1);
        $this->trx(-6, '21:30', 'Es batu', 'pemakaian', 4);
        $this->jual(-6, '21:30', 1);
        $this->trx(-5, '08:30', 'Es batu', 'masuk', 10, ['id_supplier' => $sup[2]]);
        $this->trx(-5, '21:40', 'Es batu', 'pemakaian', 3);
        $this->jual(-5, '21:40', 0.8);
        $this->trx(-4, '08:00', 'Telur ayam', 'masuk', 30, ['id_supplier' => $sup[1], 'id_pesanan' => $p1]);
        $this->trx(-4, '15:00', 'Air galon', 'pemakaian', 1);
        $this->trx(-4, '21:15', 'Es batu', 'pemakaian', 4);
        $this->jual(-4, '21:15', 1.1);
        $this->trx(-3, '10:20', 'Telur ayam', 'penyesuaian', -2, ['alasan' => 'Rusak · telur pecah saat diantar', 'id_pengguna' => $pemilik]);
        $this->trx(-3, '12:00', 'Gas LPG 3 kg', 'pemakaian', 1);
        $this->trx(-3, '21:30', 'Es batu', 'pemakaian', 4);
        $this->jual(-3, '21:30', 0.9);
        $this->trx(-2, '15:30', 'Air galon', 'pemakaian', 1);
        $this->trx(-2, '21:20', 'Es batu', 'pemakaian', 5);
        $this->jual(-2, '21:20', 1.2);
        $this->trx(-1, '09:00', 'Gula pasir', 'penyesuaian', -50, ['alasan' => 'Selisih hitung fisik', 'id_pengguna' => $pemilik]);
        $this->trx(-1, '21:35', 'Es batu', 'pemakaian', 4);
        $this->jual(-1, '21:35', 1);

        foreach (self::BAHAN as $nama => [, , , $akhir]) {
            $b = Bahan::denganStok()->find($this->bahan[$nama]);
            $b->update(['stok_awal' => $akhir - $b->stok]);
        }
    }

    private function trx(int $hari, string $jam, string $bahan, string $jenis, float $jumlah, array $lain = []): void
    {
        TransaksiStok::create($lain + [
            'id_bahan' => $this->bahan[$bahan], 'jenis' => $jenis, 'jumlah' => $jumlah, 'tanggal' => today()->addDays($hari),
            'id_pengguna' => $this->pegawai, 'dibuat_pada' => today()->addDays($hari)->setTimeFromTimeString($jam),
        ]);
    }

    private function jual(int $hari, string $jam, float $faktor): void
    {
        $jual = Penjualan::create(['tanggal' => today()->addDays($hari), 'jam' => $jam, 'id_pengguna' => $this->pegawai]);
        $pakai = [];
        foreach (self::MENU as $nama => [$dasar, $resep]) {
            $porsi = max(1, (int) round($dasar * $faktor));
            $jual->detail()->create(['id_menu' => $this->menu[$nama], 'jumlah_porsi' => $porsi]);
            foreach ($resep as $b => $n) {
                $pakai[$b] = ($pakai[$b] ?? 0) + $n * $porsi;
            }
        }
        foreach ($pakai as $b => $n) {
            $this->trx($hari, $jam, $b, 'keluar_menu', $n, ['id_penjualan' => $jual->id_penjualan]);
        }
    }

    private function pesanan(int $sup, int $dibuat, int $butuh, string $status, ?int $terima, string $bahan, float $jumlah, string $namaSup, int $pemilik): int
    {
        $p = Pesanan::create([
            'id_supplier' => $sup, 'tanggal_dibuat' => today()->addDays($dibuat), 'tanggal_dibutuhkan' => today()->addDays($butuh), 'status' => $status,
            'tanggal_diterima' => $terima === null ? null : today()->addDays($terima), 'id_pengguna' => $pemilik,
            'teks_pesan' => "Halo $namaSup,\nsaya dari Warkop Cipta Rasa mau pesan:\n1. $bahan — ".angka($jumlah).' '.self::BAHAN[$bahan][0],
        ]);
        $p->detail()->create(['id_bahan' => $this->bahan[$bahan], 'jumlah_dipesan' => $jumlah]);

        return $p->id_pesanan;
    }
}
