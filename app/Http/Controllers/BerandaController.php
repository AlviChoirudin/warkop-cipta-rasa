<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Pesanan;
use App\Models\TransaksiStok;

class BerandaController extends Controller
{
    public function __invoke()
    {
        $bahan = Bahan::aktif()->denganStok()->orderBy('nama')->get();
        $perlu = $bahan->filter->perlu_dibeli->sortBy(fn (Bahan $b) => [$b->stok > 0, $b->nama])->values();

        return view('beranda', [
            'perlu' => $perlu,
            'jumlah' => $bahan->countBy(fn (Bahan $b) => $b->status->value),
            'supplier' => $perlu->pluck('id_supplier')->filter()->unique()->count(),
            'pesanan' => Pesanan::berjalan()->with('supplier', 'detail.bahan')->latest('id_pesanan')->get(),
            'transaksi' => TransaksiStok::terbaru()->with('bahan', 'supplier')->limit(5)->get(),
        ]);
    }
}
