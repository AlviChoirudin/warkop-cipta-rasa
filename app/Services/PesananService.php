<?php

namespace App\Services;

use App\Enums\StatusPesanan;
use App\Models\Bahan;
use App\Models\Pesanan;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananService
{
    public function __construct(private StokService $stok) {}

    /**
     * @param  Collection<int, Bahan>  $bahan
     * @param  array<int, float>  $jumlah  id_bahan => jumlah
     */
    public function susunTeks(Supplier $s, Collection $bahan, array $jumlah, string $dibutuhkan): string
    {
        $daftar = $bahan->values()->map(fn (Bahan $b, $i) => ($i + 1).'. '.$b->nama.' — '.angka($jumlah[$b->id_bahan]).' '.$b->satuan)->join("\n");

        return "Halo {$s->nama},\nsaya dari Warkop Cipta Rasa mau pesan:\n$daftar\n\nDibutuhkan: "
            .tanggal($dibutuhkan, 'l, j F Y').".\nMohon dikabari total harga dan waktu antarnya. Terima kasih.";
    }

    /** Menyimpan pesanan TIDAK mengubah stok. */
    public function simpan(Supplier $s, array $jumlah, string $dibutuhkan, string $teks, int $idPengguna): Pesanan
    {
        return DB::transaction(function () use ($s, $jumlah, $dibutuhkan, $teks, $idPengguna) {
            $p = Pesanan::create([
                'id_supplier' => $s->id_supplier, 'tanggal_dibuat' => today(), 'tanggal_dibutuhkan' => $dibutuhkan,
                'status' => StatusPesanan::Disiapkan, 'teks_pesan' => $teks, 'id_pengguna' => $idPengguna,
            ]);
            foreach ($jumlah as $id => $n) {
                $p->detail()->create(['id_bahan' => $id, 'jumlah_dipesan' => $n]);
            }

            return $p;
        });
    }

    public function tandaiDipesan(Pesanan $p): void
    {
        $this->pindah($p, [StatusPesanan::Disiapkan], ['status' => StatusPesanan::Dipesan]);
    }

    public function batalkan(Pesanan $p): void
    {
        $this->pindah($p, StatusPesanan::berjalan(), ['status' => StatusPesanan::Dibatalkan]);
    }

    /** @param array<int, float> $diterima id_detail => jumlah yang benar-benar diterima */
    public function terima(Pesanan $p, array $diterima, string $tanggal, int $idPengguna): void
    {
        DB::transaction(function () use ($p, $diterima, $tanggal, $idPengguna) {
            $this->pindah($p, [StatusPesanan::Dipesan], ['status' => StatusPesanan::Diterima, 'tanggal_diterima' => $tanggal]);
            foreach ($p->detail()->orderBy('id_bahan')->get() as $d) {
                if (($n = $diterima[$d->id_detail] ?? 0) > 0) {
                    $this->stok->catatMasuk($d->id_bahan, $n, $tanggal, $idPengguna, $p->id_supplier, $p->id_pesanan);
                }
            }
        });
    }

    /** Ubah status hanya bila status di basis data masih sesuai, jadi klik ganda tidak diproses dua kali. */
    private function pindah(Pesanan $p, array $dari, array $isi): void
    {
        if (! Pesanan::whereKey($p->id_pesanan)->whereIn('status', $dari)->update($isi)) {
            throw ValidationException::withMessages(['status' => 'Status pesanan sudah berubah. Muat ulang halaman.']);
        }
        $p->refresh();
    }
}
