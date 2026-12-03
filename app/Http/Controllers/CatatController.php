<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Supplier;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CatatController extends Controller
{
    public const ALASAN = ['Rusak', 'Kedaluwarsa', 'Selisih hitung fisik', 'Lainnya'];

    public function __construct(private StokService $stok) {}

    public function index(Request $request, string $tab = 'menu')
    {
        abort_if($tab === 'penyesuaian' && ! $request->user()->pemilik(), 403);
        $bahan = Bahan::aktif()->denganStok()->orderBy('nama')->get();

        return view('catat.index', [
            'tab' => $tab,
            'bahan' => $bahan,
            'pilihan' => (int) $request->query('bahan'),
            'menu' => $tab === 'menu' ? Menu::aktif()->with('resep.bahan')->orderBy('id_menu')->get() : collect(),
            'supplier' => Supplier::aktif()->orderBy('nama')->get(),
        ]);
    }

    public function menu(Request $request)
    {
        $data = $request->validate([
            'tanggal' => self::TANGGAL,
            'porsi' => 'required|array',
            'porsi.*' => 'nullable|integer|min:0|max:999',
        ]);
        $porsi = array_filter(array_map('intval', $data['porsi']));
        if (! $porsi) {
            throw ValidationException::withMessages(['porsi' => 'Isi jumlah porsi minimal satu menu.']);
        }
        $jual = $this->stok->catatMenuTerjual($porsi, $data['tanggal'], $request->user()->id_pengguna);

        return $this->selesai(array_sum($porsi).' porsi tercatat ('.$jual->kode().'). Stok bahan sudah berkurang.', route('catat'));
    }

    public function masuk(Request $request)
    {
        $data = $this->validasi($request, ['id_supplier' => ['nullable', Rule::exists('supplier', 'id_supplier')->where('aktif', true)]]);
        $this->stok->catatMasuk((int) $data['id_bahan'], (float) $data['jumlah'], $data['tanggal'], $request->user()->id_pengguna, $data['id_supplier'] ?? null);

        return $this->selesai('Bahan masuk tercatat.', route('catat', 'masuk'));
    }

    public function pakai(Request $request)
    {
        $data = $this->validasi($request);
        $this->stok->catatPemakaian((int) $data['id_bahan'], (float) $data['jumlah'], $data['tanggal'], $request->user()->id_pengguna);

        return $this->selesai('Pemakaian langsung tercatat.', route('catat', 'pakai'));
    }

    public function penyesuaian(Request $request)
    {
        $data = $this->validasi($request, [
            'arah' => 'required|in:kurang,tambah',
            'alasan' => ['required', Rule::in(self::ALASAN)],
            'keterangan' => 'nullable|string|max:120',
        ]);
        $jumlah = ($data['arah'] === 'kurang' ? -1 : 1) * (float) $data['jumlah'];
        $alasan = collect([$data['alasan'], $data['keterangan'] ?? null])->filter()->join(' · ');
        $this->stok->catatPenyesuaian((int) $data['id_bahan'], $jumlah, $alasan, $data['tanggal'], $request->user()->id_pengguna);

        return $this->selesai('Penyesuaian stok tercatat.', route('catat', 'penyesuaian'));
    }

    private function validasi(Request $request, array $tambahan = []): array
    {
        $this->rapikanAngka($request, 'jumlah');

        return $request->validate([
            'id_bahan' => ['required', Rule::exists('bahan', 'id_bahan')->where('aktif', true)],
            'jumlah' => self::JUMLAH,
            'tanggal' => self::TANGGAL,
        ] + $tambahan);
    }
}
