<?php

namespace Tests\Feature;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_semua_halaman_pemilik_terbuka_penuh_dan_sebagai_panel(): void
    {
        $this->actingAs($this->pemilik());
        foreach (['/', '/lainnya', '/stok', '/stok?status=habis', '/catat', '/catat/masuk', '/catat/pakai', '/catat/penyesuaian', '/terima', '/belanja', '/pesanan', '/menu', '/supplier', '/riwayat', '/riwayat?jenis=masuk', '/ekspor', '/ekspor?data=transaksi', '/akun'] as $url) {
            $this->get($url)->assertOk()->assertDontSeeText('Masuk sebagai');
        }
        $b = Bahan::first()->id_bahan;
        foreach (['/stok/create', "/stok/$b", "/stok/$b/edit", '/menu/create', '/menu/'.Menu::first()->id_menu.'/edit', '/supplier/create', '/supplier/'.Supplier::first()->id_supplier.'/edit', '/akun/baru', '/akun/'.$this->pegawai()->id_pengguna.'/sandi', '/terima/'.$this->pesananGalon()->id_pesanan] as $url) {
            $this->get($url)->assertOk()->assertSee('<html', false);
            $this->get($url, ['X-Panel' => '1'])->assertOk()->assertDontSee('<html', false);
        }
    }

    public function test_halaman_pegawai(): void
    {
        $this->actingAs($this->pegawai());
        foreach (['/', '/lainnya', '/stok', '/stok/'.Bahan::first()->id_bahan, '/catat', '/catat/masuk', '/catat/pakai', '/terima', '/terima/'.$this->pesananGalon()->id_pesanan] as $url) {
            $this->get($url)->assertOk()->assertDontSeeText('Masuk sebagai');
        }
        $this->get('/')->assertDontSee(route('belanja'))->assertDontSee(route('riwayat'));
    }

    public function test_hapus_supplier_menghapus_data_pribadi_tetapi_riwayat_pesanan_tetap(): void
    {
        $this->actingAs($this->pemilik());
        $depot = $this->bahan('Air galon')->supplier;
        $this->delete("/supplier/$depot->id_supplier")->assertSessionHasErrors('hapus');
        $this->assertSame('6281200000303', $depot->refresh()->no_whatsapp);

        $telur = $this->bahan('Telur ayam')->supplier;
        $jumlahPesanan = $telur->pesanan()->count();
        $this->delete("/supplier/$telur->id_supplier")->assertSessionHasNoErrors();
        $telur->refresh();
        $this->assertSame(['Supplier dihapus', null, false], [$telur->nama, $telur->no_whatsapp, $telur->aktif]);
        $this->assertSame($jumlahPesanan, $telur->pesanan()->count());
        $this->assertNull($telur->pesanan()->first()->teks_pesan);
        $this->assertNull($this->bahan('Telur ayam')->id_supplier);
        $this->get('/pesanan')->assertSee('Supplier dihapus')->assertDontSee('Agen Telur');
        $this->get('/belanja')->assertSee('Belum ada supplier');
        $this->get('/riwayat')->assertOk()->assertDontSee('Agen Telur');
        $this->get("/supplier/$telur->id_supplier/edit")->assertNotFound();
        foreach (['pesanan', 'transaksi', 'stok'] as $d) {
            $this->assertStringNotContainsString('Agen Telur', $this->get("/ekspor/$d.csv")->streamedContent());
        }
    }

    public function test_galat_panel_berbentuk_json_dan_sukses_mengembalikan_tujuan(): void
    {
        $panel = ['X-Panel' => '1', 'Accept' => 'application/json'];
        $this->actingAs($this->pemilik());
        $this->post('/supplier', ['nama' => '', 'no_whatsapp' => '123'], $panel)->assertStatus(422)->assertJsonValidationErrors(['nama', 'no_whatsapp']);
        $this->post('/supplier', ['nama' => 'Pasar', 'no_whatsapp' => '0812-3456-7890'], $panel)->assertOk()->assertJson(['ke' => route('supplier.index')]);
        $this->assertSame('6281234567890', Supplier::firstWhere('nama', 'Pasar')->no_whatsapp);
        $this->get(route('belanja.pratinjau', Supplier::first()), $panel)->assertStatus(422)->assertJsonValidationErrors('pilih');
    }

    public function test_menu_resep_dan_bahan_bisa_dikelola(): void
    {
        $this->actingAs($this->pemilik());
        $this->post('/stok', ['nama' => 'Roti', 'satuan' => 'lembar', 'stok_awal' => '1.500', 'stok_minimum' => '2,5', 'id_supplier' => ''])->assertSessionHasNoErrors();
        $this->assertSame([1500.0, 2.5], [$this->bahan('Roti')->stok, $this->bahan('Roti')->stok_minimum]);
        $this->post('/menu', ['nama_menu' => 'Roti bakar', 'resep' => [['id_bahan' => $this->bahan('Roti')->id_bahan, 'jumlah' => '2']]])->assertSessionHasNoErrors();
        $this->post('/menu', ['nama_menu' => 'Tanpa resep', 'resep' => [['id_bahan' => '', 'jumlah' => '']]])->assertSessionHasErrors('resep');
        $this->assertSame(1, Menu::firstWhere('nama_menu', 'Roti bakar')->resep()->count());
    }

    public function test_akun_pegawai_dinonaktifkan_langsung_keluar(): void
    {
        $pegawai = $this->pegawai();
        $this->actingAs($this->pemilik())->post("/akun/$pegawai->id_pengguna/status")->assertSessionHasNoErrors();
        $this->actingAs(Pengguna::find($pegawai->id_pengguna))->get('/stok')->assertRedirect('/masuk');
        $pemilik = $this->pemilik();
        $this->actingAs($pemilik)->post("/akun/$pemilik->id_pengguna/status")->assertForbidden();
    }

    public function test_pemakaian_dan_tanggal_dibatasi(): void
    {
        $galon = $this->bahan('Air galon')->id_bahan;
        $kirim = fn ($n, $tgl) => $this->actingAs($this->pegawai())->post('/catat/pakai', ['id_bahan' => $galon, 'jumlah' => $n, 'tanggal' => $tgl->toDateString()]);
        $kirim('2', today())->assertSessionHasErrors('jumlah');
        $kirim('1', today()->addDay())->assertSessionHasErrors('tanggal');
        $kirim('1', today())->assertSessionHasNoErrors();
        $this->assertSame('habis', $this->bahan('Air galon')->status->value);
    }

    public function test_pesanan_tidak_bisa_diterima_sebelum_ditandai_dipesan(): void
    {
        $p = $this->pesananGalon();
        Pesanan::whereKey($p->id_pesanan)->update(['status' => 'disiapkan']);
        $this->actingAs($this->pegawai())->get("/terima/$p->id_pesanan")->assertNotFound();
        $this->post("/terima/$p->id_pesanan", ['diterima' => [$p->detail->first()->id_detail => '3'], 'tanggal' => today()->toDateString()])->assertSessionHasErrors('status');
        $this->assertSame(1.0, $this->bahan('Air galon')->stok);
    }
}
