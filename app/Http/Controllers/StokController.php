<?php

namespace App\Http\Controllers;

use App\Enums\StatusStok;
use App\Models\Bahan;
use App\Models\Supplier;
use App\Models\TransaksiStok;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $urut = [StatusStok::Habis->value => 0, StatusStok::Menipis->value => 1, StatusStok::Cukup->value => 2];
        $bahan = Bahan::aktif()->denganStok()->with('supplier')->get()->sortBy(fn (Bahan $b) => [$urut[$b->status->value], mb_strtolower($b->nama)])->values();

        return view('stok.index', [
            'bahan' => $bahan,
            'jumlah' => $bahan->countBy(fn (Bahan $b) => $b->status->value),
            'status' => StatusStok::tryFrom((string) $request->query('status'))?->value ?? '',
        ]);
    }

    public function show(Bahan $bahan)
    {
        return view('stok.show', [
            'b' => $bahan->load('supplier', 'menu'),
            'transaksi' => $bahan->transaksi()->terbaru()->with('bahan', 'supplier')->limit(6)->get(),
        ]);
    }

    public function create()
    {
        return $this->form(new Bahan);
    }

    public function edit(Bahan $bahan)
    {
        return $this->form($bahan);
    }

    public function store(Request $request)
    {
        $bahan = Bahan::create($this->validasi($request));

        return $this->selesai("Bahan {$bahan->nama} ditambahkan.", route('stok'));
    }

    public function update(Request $request, Bahan $bahan)
    {
        $bahan->update($this->validasi($request, $bahan));

        return $this->selesai("Bahan {$bahan->nama} tersimpan.", route('stok'));
    }

    public function destroy(Bahan $bahan)
    {
        if ($bahan->menu()->exists()) {
            throw ValidationException::withMessages(['hapus' => 'Bahan masih dipakai pada resep: '.$bahan->menu()->pluck('nama_menu')->join(', ').'. Ubah resepnya dulu.']);
        }
        if ($bahan->pesananBerjalan()->exists()) {
            throw ValidationException::withMessages(['hapus' => 'Bahan masih ada di pesanan yang berjalan. Selesaikan atau batalkan pesanannya dulu.']);
        }
        $bahan->update(['aktif' => false]);

        return $this->selesai("Bahan {$bahan->nama} dihapus. Riwayatnya tetap tersimpan.", route('stok'));
    }

    private function form(Bahan $b)
    {
        return view('stok.form', ['b' => $b, 'supplier' => Supplier::aktif()->orderBy('nama')->get()]);
    }

    private function validasi(Request $request, ?Bahan $bahan = null): array
    {
        $this->rapikanAngka($request, 'stok_awal', 'stok_minimum');
        $angka = ['required', 'bail', 'numeric', 'decimal:0,2', 'gte:0', 'max:9999999'];

        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('bahan', 'nama')->ignore($bahan?->id_bahan, 'id_bahan')],
            'satuan' => 'required|string|max:30',
            'stok_minimum' => $angka,
            'id_supplier' => ['nullable', Rule::exists('supplier', 'id_supplier')->where('aktif', true)],
        ] + ($bahan ? [] : ['stok_awal' => $angka]), [
            'nama.unique' => 'Nama bahan sudah dipakai (termasuk bahan yang sudah dihapus).',
        ]);
    }
}
