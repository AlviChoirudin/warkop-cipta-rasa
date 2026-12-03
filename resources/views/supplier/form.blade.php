<x-panel :judul="$s->exists ? 'Ubah supplier' : 'Tambah supplier'" :kembali="route('supplier.index')">
    <form method="post" action="{{ $s->exists ? route('supplier.update', $s) : route('supplier.store') }}" data-kirim class="space-y-4">
        @csrf @if ($s->exists) @method('put') @endif
        <x-isian nama="nama" label="Nama supplier" :nilai="$s->nama" maxlength="100"/>
        <x-isian nama="no_whatsapp" label="Nomor WhatsApp" :nilai="$s->no_whatsapp" inputmode="tel" bantuan="Boleh diawali 08 atau 62. Pastikan supplier bersedia nomornya dicatat."/>
        <button type="submit" class="tombol tombol-utama w-full">Simpan</button>
    </form>
    @if ($s->exists)<x-hapus :aksi="route('supplier.destroy', $s)" label="Hapus supplier" tanya="Nama, nomor, dan isi pesan ke supplier ini dihapus permanen dan tidak bisa dikembalikan. Pesanan lama tetap ada dengan nama “Supplier dihapus”, dan bahannya menjadi belum ada supplier."/>@endif
</x-panel>
