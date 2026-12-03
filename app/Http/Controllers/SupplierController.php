<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SupplierController extends Controller
{
    public function index()
    {
        return view('supplier.index', ['supplier' => Supplier::aktif()->with(['bahan' => fn ($q) => $q->aktif()->orderBy('nama')])->orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('supplier.form', ['s' => new Supplier]);
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.form', ['s' => $supplier]);
    }

    public function store(Request $request)
    {
        Supplier::create($this->validasi($request));

        return $this->selesai('Supplier ditambahkan.', route('supplier.index'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validasi($request));

        return $this->selesai('Data supplier tersimpan.', route('supplier.index'));
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->punyaPesananBerjalan()) {
            throw ValidationException::withMessages(['hapus' => 'Masih ada pesanan yang berjalan. Selesaikan atau batalkan pesanannya dulu.']);
        }
        $supplier->hapusDataPribadi();

        return $this->selesai('Nama dan nomor supplier dihapus. Riwayat pesanan tetap tersimpan.', route('supplier.index'));
    }

    /** UU PDP: hanya nama dan nomor WhatsApp. */
    private function validasi(Request $request): array
    {
        $request->merge(['no_whatsapp' => Supplier::rapikanNomor($request->input('no_whatsapp'))]);

        return $request->validate(['nama' => 'required|string|max:100', 'no_whatsapp' => ['required', 'regex:/^628\d{7,11}$/']], [
            'no_whatsapp.regex' => 'Nomor WhatsApp diawali 08 atau 62, contoh 081234567890.',
        ]);
    }
}
