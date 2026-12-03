<?php

namespace App\Http\Controllers;

use App\Enums\JenisTransaksi;
use App\Models\TransaksiStok;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    private const JENIS = [
        'masuk' => [JenisTransaksi::Masuk],
        'keluar' => [JenisTransaksi::KeluarMenu, JenisTransaksi::Pemakaian],
        'penyesuaian' => [JenisTransaksi::Penyesuaian],
    ];

    public function __invoke(Request $request)
    {
        $f = $request->validate(['jenis' => 'nullable|in:masuk,keluar,penyesuaian', 'tanggal' => 'nullable|date_format:Y-m-d']);

        return view('riwayat', [
            'jenis' => $f['jenis'] ?? '',
            'tanggal' => $f['tanggal'] ?? '',
            'transaksi' => TransaksiStok::terbaru()->with('bahan', 'supplier', 'pengguna')
                ->when($f['jenis'] ?? null, fn ($q, $j) => $q->whereIn('jenis', self::JENIS[$j]))
                ->when($f['tanggal'] ?? null, fn ($q, $t) => $q->whereDate('tanggal', $t))
                ->paginate(40)->withQueryString(),
        ]);
    }
}
