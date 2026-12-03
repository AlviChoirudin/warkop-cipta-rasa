<x-panel :judul="$b->exists ? 'Ubah bahan' : 'Tambah bahan'" :kembali="route('stok')">
    <form method="post" action="{{ $b->exists ? route('stok.update', $b) : route('stok.store') }}" data-kirim class="space-y-4">
        @csrf @if ($b->exists) @method('put') @endif
        <x-isian nama="nama" label="Nama bahan" :nilai="$b->nama" maxlength="100"/>
        <x-isian nama="satuan" label="Satuan pencatatan" :nilai="$b->satuan" maxlength="30" bantuan="Satu satuan per bahan. Semua transaksi dan resep dicatat dalam satuan ini."/>
        @unless ($b->exists)<x-isian nama="stok_awal" label="Stok awal" inputmode="decimal" bantuan="Dari hitung fisik. Diisi satu kali, selanjutnya lewat transaksi."/>@endunless
        <x-isian nama="stok_minimum" label="Stok minimum" :nilai="angka_isian($b->stok_minimum)" inputmode="decimal" bantuan="Bahan masuk daftar belanja jika stok ≤ angka ini."/>
        <x-pilih nama="id_supplier" label="Supplier utama">
            <option value="">Belum ada</option>
            @foreach ($supplier as $s)<option value="{{ $s->id_supplier }}" @selected(old('id_supplier', $b->id_supplier) == $s->id_supplier)>{{ $s->nama }}</option>@endforeach
        </x-pilih>
        <button type="submit" class="tombol tombol-utama w-full">Simpan</button>
    </form>
    @if ($b->exists)<x-hapus :aksi="route('stok.destroy', $b)" label="Hapus bahan" :tanya="$b->nama.' akan hilang dari daftar stok. Riwayat transaksinya tetap tersimpan.'"/>@endif
</x-panel>
