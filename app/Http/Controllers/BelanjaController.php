<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Supplier;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class BelanjaController extends Controller
{
    public function __construct(private PesananService $layanan) {}

    /** @return Collection<int, Bahan> */
    public static function daftar(): Collection
    {
        return Bahan::aktif()->denganStok()->with('supplier', 'pesananBerjalan')->orderBy('nama')->get()
            ->filter->perlu_dibeli->sortBy(fn (Bahan $b) => [$b->stok > 0, $b->nama])->values();
    }

    public function index()
    {
        $daftar = self::daftar();

        return view('belanja.index', ['jumlah' => $daftar->count(), 'kelompok' => $daftar->groupBy(fn ($b) => $b->id_supplier ?? 0)->sortKeysDesc()]);
    }

    public function pratinjau(Request $request, Supplier $supplier)
    {
        $pilih = array_map('intval', array_keys((array) $request->query('pilih', [])));
        if (! $pilih) {
            throw ValidationException::withMessages(['pilih' => 'Pilih minimal satu bahan.']);
        }
        $request->merge(['jumlah' => array_intersect_key((array) $request->query('jumlah', []), array_flip($pilih)) + array_fill_keys($pilih, null)]);
        [$jumlah, $bahan] = $this->validasiJumlah($request, $supplier);
        $besok = today()->addDay()->toDateString();

        return view('belanja.pratinjau', [
            's' => $supplier, 'jumlah' => $jumlah, 'bahan' => $bahan, 'besok' => $besok,
            'teks' => $this->layanan->susunTeks($supplier, $bahan, $jumlah, $besok),
        ]);
    }

    public function simpan(Request $request, Supplier $supplier)
    {
        [$jumlah] = $this->validasiJumlah($request, $supplier);
        $data = $request->validate([
            'tanggal_dibutuhkan' => ['required', 'bail', 'date_format:Y-m-d', 'after_or_equal:today'],
            'teks' => 'required|string|max:2000',
        ], ['tanggal_dibutuhkan.after_or_equal' => 'Tanggal dibutuhkan tidak boleh sebelum hari ini.']);
        $teks = str_replace("\r\n", "\n", $data['teks']);
        $p = $this->layanan->simpan($supplier, $jumlah, $data['tanggal_dibutuhkan'], $teks, $request->user()->id_pengguna);

        return $this->selesai("Pesanan {$p->kode()} disiapkan. Setelah pesan terkirim, tandai sudah dipesan.", route('pesanan'))->with('wa', $p->tautanWa());
    }

    /** @return array{0: array<int, float>, 1: Collection<int, Bahan>} */
    private function validasiJumlah(Request $request, Supplier $supplier): array
    {
        $this->rapikanAngka($request, 'jumlah');
        $jumlah = array_map('floatval', $request->validate(['jumlah' => 'required|array|max:100', 'jumlah.*' => self::JUMLAH])['jumlah']);
        $bahan = $supplier->bahan()->aktif()->whereKey(array_keys($jumlah))->orderBy('nama')->get();
        if ($bahan->count() !== count($jumlah)) {
            throw ValidationException::withMessages(['pilih' => 'Ada bahan yang bukan dari supplier ini. Muat ulang halaman.']);
        }

        return [$jumlah, $bahan];
    }
}
