<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function __construct(private PesananService $layanan) {}

    public function index(Request $request)
    {
        $status = StatusPesanan::tryFrom((string) $request->query('status'));

        return view('pesanan.index', [
            'status' => $status?->value ?? '',
            'pesanan' => Pesanan::with('supplier', 'detail.bahan')->when($status, fn ($q) => $q->where('status', $status))->latest('id_pesanan')->paginate(20)->withQueryString(),
        ]);
    }

    public function dipesan(Pesanan $pesanan)
    {
        $this->layanan->tandaiDipesan($pesanan);

        return $this->selesai("Pesanan {$pesanan->kode()} ditandai sudah dipesan.", route('pesanan'));
    }

    public function batal(Pesanan $pesanan)
    {
        $this->layanan->batalkan($pesanan);

        return $this->selesai("Pesanan {$pesanan->kode()} dibatalkan. Stok tidak berubah.", route('pesanan'));
    }

    public function daftarTerima()
    {
        return view('pesanan.terima', ['pesanan' => Pesanan::where('status', StatusPesanan::Dipesan)->with('supplier', 'detail.bahan')->orderBy('tanggal_dibutuhkan')->get()]);
    }

    public function formTerima(Pesanan $pesanan)
    {
        abort_unless($pesanan->status === StatusPesanan::Dipesan, 404);

        return view('pesanan.form-terima', ['p' => $pesanan->load('supplier', 'detail.bahan')]);
    }

    public function terima(Request $request, Pesanan $pesanan)
    {
        $this->rapikanAngka($request, 'diterima');
        $aturan = ['tanggal' => [...self::TANGGAL, 'after_or_equal:'.$pesanan->tanggal_dibuat->toDateString()], 'diterima' => 'required|array'];
        foreach ($pesanan->detail as $d) {
            $aturan['diterima.'.$d->id_detail] = ['required', 'bail', 'numeric', 'decimal:0,2', 'gte:0', 'max:9999999'];
        }
        $data = $request->validate($aturan, ['tanggal.after_or_equal' => 'Tanggal diterima tidak boleh sebelum pesanan dibuat.']);
        $diterima = array_map('floatval', $data['diterima']);
        if (array_sum($diterima) <= 0) {
            throw ValidationException::withMessages(['status' => 'Isi jumlah yang diterima minimal untuk satu bahan.']);
        }
        $this->layanan->terima($pesanan, $diterima, $data['tanggal'], $request->user()->id_pengguna);

        return $this->selesai("Pesanan {$pesanan->kode()} diterima. Stok sudah bertambah.", $request->user()->pemilik() ? route('pesanan') : route('terima'));
    }
}
