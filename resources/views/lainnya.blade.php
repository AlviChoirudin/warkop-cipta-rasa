@php
$isi = auth()->user()->pemilik() ? [
    ['pesanan', 'pesanan', 'Pesanan', 'Status pesanan ke supplier'], ['menu.index', 'menu', 'Menu & resep', 'Bahan per porsi'],
    ['supplier.index', 'supplier', 'Supplier', 'Nama dan nomor WhatsApp'], ['riwayat', 'riwayat', 'Riwayat transaksi', 'Semua perubahan stok'],
    ['ekspor', 'ekspor', 'Ekspor data', 'Unduh CSV'], ['akun', 'akun', 'Akun pegawai', 'Buat dan nonaktifkan akun'],
] : [];
@endphp
<x-layout judul="Lainnya" :sub="auth()->user()->nama.' · '.auth()->user()->peran">
    <div class="grid gap-3 sm:grid-cols-2">
        @foreach ($isi as [$rute, $ikon, $label, $ket])
            <a href="{{ route($rute) }}" class="kartu flex items-center gap-4 p-4 hover:bg-susu"><x-ikon :n="$ikon" class="size-6 text-kopi"/><span><b class="block">{{ $label }}</b><span class="text-sm text-redup">{{ $ket }}</span></span></a>
        @endforeach
    </div>
    <form method="post" action="{{ route('keluar') }}" class="mt-5">@csrf<button type="submit" class="tombol tombol-bahaya w-full sm:w-auto"><x-ikon n="keluar"/>Keluar</button></form>
</x-layout>
