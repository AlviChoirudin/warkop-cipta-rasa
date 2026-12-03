<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\DetailPenjualan;
use App\Models\DetailPesanan;
use App\Models\TransaksiStok;
use Illuminate\Http\Request;

class EksporController extends Controller
{
    public const DATA = [
        'stok' => 'Stok terkini', 'belanja' => 'Daftar belanja', 'pesanan' => 'Pesanan', 'menu-terjual' => 'Menu terjual', 'transaksi' => 'Transaksi stok',
    ];

    public function index(Request $request)
    {
        $data = array_key_exists((string) $request->query('data'), self::DATA) ? $request->query('data') : 'stok';
        $baris = $this->baris($data);

        return view('ekspor', ['data' => $data, 'kolom' => array_shift($baris), 'total' => count($baris), 'baris' => array_slice($baris, 0, 8)]);
    }

    public function unduh(string $data)
    {
        abort_unless(array_key_exists($data, self::DATA), 404);
        $baris = $this->baris($data);

        return response()->streamDownload(function () use ($baris) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // supaya Excel membaca UTF-8
            foreach ($baris as $b) {
                fputcsv($f, array_map($this->aman(...), $b), ';', '"', '');
            }
            fclose($f);
        }, $data.'-'.today()->toDateString().'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Teks berawalan = + - @ tidak boleh dijalankan sebagai rumus di Excel. Angka ditulis dengan koma. */
    private function aman(mixed $v): string
    {
        if (is_float($v)) {
            return angka_isian($v);
        }
        $v = (string) $v;

        return preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;
    }

    /** @return list<list<mixed>> baris pertama adalah judul kolom */
    private function baris(string $data): array
    {
        $tgl = fn ($t) => $t?->toDateString() ?? '';

        return match ($data) {
            'stok' => [
                ['nama_bahan', 'satuan', 'stok_terkini', 'stok_minimum', 'status', 'supplier'],
                ...Bahan::aktif()->denganStok()->with('supplier')->orderBy('nama')->get()
                    ->map(fn ($b) => [$b->nama, $b->satuan, $b->stok, $b->stok_minimum, $b->status->label(), $b->supplier?->nama])->all(),
            ],
            'belanja' => [
                ['nama_bahan', 'satuan', 'stok_terkini', 'stok_minimum', 'status', 'alasan', 'supplier', 'pesanan_terbuka'],
                ...BelanjaController::daftar()->map(fn ($b) => [
                    $b->nama, $b->satuan, $b->stok, $b->stok_minimum, $b->status->label(), $b->alasan, $b->supplier?->nama,
                    $b->pesananBerjalan->map(fn ($d) => $d->pesanan->kode().' ('.$d->pesanan->status->label().', '.angka($d->jumlah_dipesan).')')->join(', '),
                ])->all(),
            ],
            'pesanan' => [
                ['kode', 'tanggal_dibuat', 'tanggal_dibutuhkan', 'status', 'tanggal_diterima', 'supplier', 'nama_bahan', 'jumlah_dipesan', 'satuan'],
                ...DetailPesanan::with('pesanan.supplier', 'bahan')->orderBy('id_detail')->get()->map(fn ($d) => [
                    $d->pesanan->kode(), $tgl($d->pesanan->tanggal_dibuat), $tgl($d->pesanan->tanggal_dibutuhkan), $d->pesanan->status->label(),
                    $tgl($d->pesanan->tanggal_diterima), $d->pesanan->supplier->nama, $d->bahan->nama, $d->jumlah_dipesan, $d->bahan->satuan,
                ])->all(),
            ],
            'menu-terjual' => [
                ['kode', 'tanggal', 'jam', 'menu', 'jumlah_porsi', 'dicatat_oleh'],
                ...DetailPenjualan::with('penjualan.pengguna', 'menu')->orderBy('id_detail')->get()->map(fn ($d) => [
                    $d->penjualan->kode(), $tgl($d->penjualan->tanggal), substr($d->penjualan->jam, 0, 5), $d->menu->nama_menu, $d->jumlah_porsi, $d->penjualan->pengguna->nama,
                ])->all(),
            ],
            'transaksi' => [
                ['id', 'tanggal', 'jenis', 'nama_bahan', 'perubahan', 'satuan', 'keterangan', 'dicatat_oleh'],
                ...TransaksiStok::with('bahan', 'supplier', 'pengguna')->orderBy('id_transaksi')->get()->map(fn ($t) => [
                    $t->id_transaksi, $tgl($t->tanggal), $t->jenis->label(), $t->bahan->nama, $t->perubahan(), $t->bahan->satuan, $t->keterangan(), $t->pengguna->nama,
                ])->all(),
            ],
        };
    }
}
