<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    protected function selesai(string $pesan, string $ke): RedirectResponse
    {
        return redirect($ke)->with('toast', $pesan);
    }

    /** Ubah isian angka gaya Indonesia sebelum divalidasi. */
    protected function rapikanAngka(Request $request, string ...$kolom): void
    {
        foreach ($kolom as $k) {
            $isi = $request->input($k);
            $request->merge([$k => is_array($isi) ? array_map(baca_angka(...), $isi) : baca_angka($isi)]);
        }
    }

    /** Aturan jumlah: wajib, angka, lebih dari nol, paling banyak dua desimal. */
    protected const JUMLAH = ['required', 'bail', 'numeric', 'decimal:0,2', 'gt:0', 'max:9999999'];

    protected const TANGGAL = ['required', 'bail', 'date_format:Y-m-d', 'before_or_equal:today'];
}
