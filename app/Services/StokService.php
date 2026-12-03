<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Penjualan;
use App\Models\TransaksiStok;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Satu-satunya pintu perubahan stok. Semua dijalankan dalam transaksi basis data. */
class StokService
{
    /** @param array<int, int> $porsi id_menu => jumlah porsi */
    public function catatMenuTerjual(array $porsi, string $tanggal, int $idPengguna): Penjualan
    {
        // Dibaca sebelum transaksi dimulai: pembacaan pertama di dalam transaksi harus penguncian,
        // kalau tidak MySQL memakai potret data lama dan stok bisa minus saat dua orang mencatat bersamaan.
        $menu = Menu::aktif()->with('resep')->whereKey(array_keys($porsi))->get();
        if ($menu->count() !== count($porsi)) {
            throw ValidationException::withMessages(['porsi' => 'Ada menu yang tidak terdaftar atau sudah dihapus.']);
        }
        $butuh = $this->kebutuhan($menu, $porsi);

        return DB::transaction(function () use ($porsi, $butuh, $tanggal, $idPengguna) {
            $bahan = $this->kunci(array_keys($butuh));
            $kurang = $bahan->filter(fn (Bahan $b) => $butuh[$b->id_bahan] > $b->stok);
            if ($kurang->isNotEmpty()) {
                $rinci = $kurang->map(fn (Bahan $b) => $b->nama.' (butuh '.angka($butuh[$b->id_bahan]).', stok '.angka($b->stok).' '.$b->satuan.')')->join('; ');
                throw ValidationException::withMessages(['porsi' => "Stok tercatat tidak cukup: $rinci. Catat bahan masuk atau penyesuaian dulu."]);
            }

            $jual = Penjualan::create(['tanggal' => $tanggal, 'jam' => now()->format('H:i:s'), 'id_pengguna' => $idPengguna]);
            foreach ($porsi as $id => $n) {
                $jual->detail()->create(['id_menu' => $id, 'jumlah_porsi' => $n]);
            }
            foreach ($butuh as $id => $n) {
                $this->simpan($id, JenisTransaksi::KeluarMenu, $n, $tanggal, $idPengguna, ['id_penjualan' => $jual->id_penjualan]);
            }

            return $jual;
        });
    }

    public function catatMasuk(int $idBahan, float $jumlah, string $tanggal, int $idPengguna, ?int $idSupplier = null, ?int $idPesanan = null): TransaksiStok
    {
        return $this->simpan($idBahan, JenisTransaksi::Masuk, $jumlah, $tanggal, $idPengguna, ['id_supplier' => $idSupplier, 'id_pesanan' => $idPesanan]);
    }

    public function catatPemakaian(int $idBahan, float $jumlah, string $tanggal, int $idPengguna): TransaksiStok
    {
        return DB::transaction(function () use ($idBahan, $jumlah, $tanggal, $idPengguna) {
            $this->pastikanCukup($idBahan, $jumlah);

            return $this->simpan($idBahan, JenisTransaksi::Pemakaian, $jumlah, $tanggal, $idPengguna);
        });
    }

    /** @param float $jumlah positif menambah, negatif mengurangi */
    public function catatPenyesuaian(int $idBahan, float $jumlah, string $alasan, string $tanggal, int $idPengguna): TransaksiStok
    {
        return DB::transaction(function () use ($idBahan, $jumlah, $alasan, $tanggal, $idPengguna) {
            if ($jumlah < 0) {
                $this->pastikanCukup($idBahan, -$jumlah);
            }

            return $this->simpan($idBahan, JenisTransaksi::Penyesuaian, $jumlah, $tanggal, $idPengguna, ['alasan' => $alasan]);
        });
    }

    /** @return array<int, float> id_bahan => total kebutuhan (resep × porsi) */
    private function kebutuhan(Collection $menu, array $porsi): array
    {
        $butuh = [];
        foreach ($menu as $m) {
            foreach ($m->resep as $r) {
                $butuh[$r->id_bahan] = round(($butuh[$r->id_bahan] ?? 0) + $r->jumlah_per_porsi * $porsi[$m->id_menu], 2);
            }
        }
        ksort($butuh);

        return $butuh;
    }

    private function pastikanCukup(int $idBahan, float $jumlah): void
    {
        $b = $this->kunci([$idBahan])->first();
        if ($jumlah > $b->stok) {
            throw ValidationException::withMessages(['jumlah' => 'Jumlah melebihi stok tercatat ('.angka($b->stok).' '.$b->satuan.').']);
        }
    }

    /**
     * Kunci baris bahan (urut id agar tidak saling menunggu), lalu hitung stok terbaru.
     *
     * @return Collection<int, Bahan>
     */
    private function kunci(array $id): Collection
    {
        Bahan::whereKey($id)->orderBy('id_bahan')->lockForUpdate()->get();

        return Bahan::denganStok()->whereKey($id)->orderBy('id_bahan')->get();
    }

    private function simpan(int $idBahan, JenisTransaksi $jenis, float $jumlah, string $tanggal, int $idPengguna, array $lain = []): TransaksiStok
    {
        return TransaksiStok::create(['id_bahan' => $idBahan, 'jenis' => $jenis, 'jumlah' => $jumlah, 'tanggal' => $tanggal, 'id_pengguna' => $idPengguna] + $lain);
    }
}
