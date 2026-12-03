<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Supplier;
use App\Models\TransaksiStok;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Kasus uji TC-01 sampai TC-17 sesuai laporan. */
class KasusUjiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public static function batas(): array
    {
        return [
            'TC-01 stok 0' => ['Es batu', 0, 5, 'habis', true],
            'TC-02 di bawah minimum' => ['Air galon', 1, 2, 'menipis', true],
            'TC-03 tepat minimum' => ['Susu kental manis sachet', 10, 10, 'menipis', true],
            'TC-04 di atas minimum' => ['Gas LPG 3 kg', 2, 1, 'cukup', false],
        ];
    }

    #[DataProvider('batas')]
    public function test_tc01_sampai_tc04_status_dan_daftar_belanja(string $nama, float $stok, float $min, string $status, bool $dibeli): void
    {
        $b = $this->bahan($nama);
        $this->assertEquals([$stok, $min, $status], [$b->stok, $b->stok_minimum, $b->status->value]);
        $halaman = $this->actingAs($this->pemilik())->get('/belanja')->assertOk();
        $dibeli ? $halaman->assertSeeText($nama) : $halaman->assertDontSeeText($nama);
    }

    public static function jumlahSalah(): array
    {
        return ['negatif' => ['-1'], 'kosong' => [''], 'bukan angka' => ['abc'], 'nol' => ['0'], 'tiga desimal' => ['1.2345']];
    }

    #[DataProvider('jumlahSalah')]
    public function test_tc05_jumlah_tidak_sah_ditolak(string $jumlah): void
    {
        $n = TransaksiStok::count();
        foreach (['masuk' => [], 'pakai' => [], 'penyesuaian' => ['arah' => 'tambah', 'alasan' => 'Lainnya']] as $jenis => $lain) {
            $this->actingAs($this->pemilik())->post("/catat/$jenis", ['id_bahan' => $this->bahan('Gula pasir')->id_bahan, 'jumlah' => $jumlah, 'tanggal' => today()->toDateString()] + $lain)->assertSessionHasErrors('jumlah');
        }
        $this->assertSame($n, TransaksiStok::count());
    }

    public function test_tc06_pesan_whatsapp_terbentuk_dan_stok_tetap(): void
    {
        $telur = $this->bahan('Telur ayam');
        $s = $telur->supplier;
        $this->actingAs($this->pemilik())->get(route('belanja.pratinjau', [$s, 'pilih' => [$telur->id_bahan => 1], 'jumlah' => [$telur->id_bahan => '30']]))
            ->assertOk()->assertSee('Telur ayam — 30 butir');

        $teks = "Halo,\nTelur ayam — 30 butir & antar besok?";
        $r = $this->withHeader('X-Panel', '1')->post(route('belanja.simpan', $s), ['jumlah' => [$telur->id_bahan => '30'], 'tanggal_dibutuhkan' => today()->addDay()->toDateString(), 'teks' => $teks])->assertOk();

        $wa = $r->json('wa');
        $this->assertStringStartsWith('https://wa.me/6281200000202?text=', $wa);
        parse_str(parse_url($wa, PHP_URL_QUERY), $isi);
        $this->assertSame($teks, $isi['text']);
        $this->assertStringNotContainsString('+', $wa, 'Spasi harus %20, bukan +');
        $this->assertSame(18.0, $this->bahan('Telur ayam')->stok);
        $this->assertSame('disiapkan', Pesanan::latest('id_pesanan')->first()->status->value);
    }

    public function test_tc07_penerimaan_menambah_stok_dan_menyimpan_tanggal(): void
    {
        $p = $this->pesananGalon();
        $kirim = fn () => $this->actingAs($this->pegawai())->post(route('terima.simpan', $p), ['diterima' => [$p->detail->first()->id_detail => '2'], 'tanggal' => today()->toDateString()]);
        $kirim()->assertSessionHasNoErrors();
        $this->assertSame(3.0, $this->bahan('Air galon')->stok);
        $this->assertSame('diterima', $p->refresh()->status->value);
        $this->assertTrue($p->tanggal_diterima->isToday());

        $kirim()->assertSessionHasErrors('status');
        $this->assertSame(3.0, $this->bahan('Air galon')->stok, 'Klik ganda tidak boleh menambah stok dua kali');
    }

    public function test_tc08_tanpa_login_diarahkan_ke_masuk(): void
    {
        foreach (['/', '/stok', '/catat', '/belanja', '/terima', '/riwayat', '/akun', '/ekspor/stok.csv'] as $url) {
            $this->get($url)->assertRedirect('/masuk');
        }
        $this->get('/masuk')->assertOk();
    }

    public function test_tc09_menu_terjual_mengurangi_bahan_sesuai_resep(): void
    {
        $m = fn ($n) => Menu::firstWhere('nama_menu', $n)->id_menu;
        $this->actingAs($this->pegawai())->post('/catat/menu', ['tanggal' => today()->toDateString(), 'porsi' => [$m('Indomie goreng telur') => '2', $m('Telur ceplok') => '3', $m('Kopi susu') => '0']])->assertSessionHasNoErrors();
        $this->assertSame([32.0, 13.0, 1735.0, 46.0], array_map(fn ($n) => $this->bahan($n)->stok, ['Mie instan goreng', 'Telur ayam', 'Minyak goreng', 'Kopi susu sachet']));
    }

    public function test_tc10_stok_kurang_penjualan_ditolak_seluruhnya(): void
    {
        $n = TransaksiStok::count();
        $kopi = Menu::firstWhere('nama_menu', 'Kopi hitam')->id_menu;
        $kirim = fn ($porsi) => $this->actingAs($this->pegawai())->post('/catat/menu', ['tanggal' => today()->toDateString(), 'porsi' => [$kopi => $porsi]]);
        $kirim('16')->assertSessionHasErrors('porsi');
        $this->assertSame($n, TransaksiStok::count());
        $kirim('15')->assertSessionHasNoErrors();
        $this->assertSame(0.0, $this->bahan('Kopi hitam sachet')->stok);
    }

    public function test_tc11_penyesuaian_wajib_beralasan(): void
    {
        $isi = ['id_bahan' => $this->bahan('Telur ayam')->id_bahan, 'arah' => 'kurang', 'jumlah' => '2', 'tanggal' => today()->toDateString()];
        $this->actingAs($this->pemilik())->post('/catat/penyesuaian', $isi)->assertSessionHasErrors('alasan');
        $this->assertSame(18.0, $this->bahan('Telur ayam')->stok);
        $this->post('/catat/penyesuaian', $isi + ['alasan' => 'Rusak', 'keterangan' => 'pecah'])->assertSessionHasNoErrors();
        $this->assertSame(16.0, $this->bahan('Telur ayam')->stok);
        $this->assertSame('Rusak · pecah', TransaksiStok::latest('id_transaksi')->first()->alasan);
    }

    public function test_tc12_bahan_tidak_terdaftar_ditolak(): void
    {
        $n = TransaksiStok::count();
        $this->bahan('Gas LPG 3 kg')->update(['aktif' => false]);
        foreach ([9999, $this->bahan('Gas LPG 3 kg')->id_bahan] as $id) {
            $this->actingAs($this->pegawai())->post('/catat/masuk', ['id_bahan' => $id, 'jumlah' => '1', 'tanggal' => today()->toDateString()])->assertSessionHasErrors('id_bahan');
        }
        $this->post('/catat/menu', ['tanggal' => today()->toDateString(), 'porsi' => [9999 => '1']])->assertSessionHasErrors('porsi');
        $this->assertSame($n, TransaksiStok::count());
    }

    public function test_tc13_sandi_salah_dan_akun_nonaktif_ditolak(): void
    {
        $this->from('/masuk')->post('/masuk', ['username' => 'pemilik', 'password' => 'salah'])->assertRedirect('/masuk')->assertSessionHasErrors('username');
        $this->pegawai()->update(['aktif' => false]);
        $this->post('/masuk', ['username' => 'pegawai', 'password' => 'pegawai123'])->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->post('/masuk', ['username' => 'pemilik', 'password' => 'warkop123'])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_tc14_pegawai_ditolak_di_halaman_dan_aksi_pemilik(): void
    {
        $this->actingAs($this->pegawai());
        $b = $this->bahan('Telur ayam');
        $p = $this->pesananGalon();
        foreach (['/belanja', '/pesanan', '/riwayat', '/ekspor', '/ekspor/stok.csv', '/akun', '/menu', '/supplier', '/catat/penyesuaian', '/stok/create', "/stok/$b->id_bahan/edit"] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post('/catat/penyesuaian', ['id_bahan' => $b->id_bahan, 'arah' => 'tambah', 'jumlah' => '5', 'alasan' => 'Lainnya', 'tanggal' => today()->toDateString()])->assertForbidden();
        $this->post("/pesanan/$p->id_pesanan/batal")->assertForbidden();
        $this->delete("/stok/$b->id_bahan")->assertForbidden();
        $this->delete('/supplier/'.Supplier::first()->id_supplier)->assertForbidden();
        $this->post('/akun', ['nama' => 'X', 'username' => 'x', 'password' => 'rahasia123'])->assertForbidden();
        $this->assertSame(18.0, $this->bahan('Telur ayam')->stok);
        $this->assertSame('dipesan', $p->refresh()->status->value);
    }

    public function test_tc15_membatalkan_pesanan_tidak_mengubah_stok(): void
    {
        $p = $this->pesananGalon();
        $this->actingAs($this->pemilik())->post("/pesanan/$p->id_pesanan/batal")->assertSessionHasNoErrors();
        $this->assertSame('dibatalkan', $p->refresh()->status->value);
        $this->assertSame(1.0, $this->bahan('Air galon')->stok);
    }

    public function test_tc16_bahan_yang_dipakai_resep_tidak_bisa_dihapus(): void
    {
        $this->actingAs($this->pemilik());
        $telur = $this->bahan('Telur ayam');
        $this->delete("/stok/$telur->id_bahan")->assertSessionHasErrors('hapus');
        $this->assertTrue($telur->refresh()->aktif);

        $es = $this->bahan('Es batu');
        $n = $es->transaksi()->count();
        $this->delete("/stok/$es->id_bahan")->assertSessionHasNoErrors();
        $this->assertFalse($this->bahan('Es batu')->aktif);
        $this->assertSame($n, $es->transaksi()->count());
    }

    public static function dataEkspor(): array
    {
        return array_map(fn ($d) => [$d], ['stok', 'belanja', 'pesanan', 'menu-terjual', 'transaksi']);
    }

    #[DataProvider('dataEkspor')]
    public function test_tc17_ekspor_csv(string $data): void
    {
        $r = $this->actingAs($this->pemilik())->get("/ekspor/$data.csv")->assertOk();
        $this->assertStringContainsString('text/csv', $r->headers->get('content-type'));
        $this->assertStringContainsString('attachment', $r->headers->get('content-disposition'));
        $baris = array_filter(explode("\n", trim($r->streamedContent())));
        $this->assertGreaterThan(1, count($baris));
        $this->assertSame(substr_count($baris[0], ';'), substr_count($baris[1], ';'));
    }
}
