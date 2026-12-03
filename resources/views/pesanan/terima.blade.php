<x-layout judul="Terima Barang" sub="Pesanan yang sedang dikirim supplier">
    <p class="mb-4 text-sm text-redup">Saat barang datang, cek jumlahnya lalu catat yang benar-benar diterima.</p>
    @if ($pesanan->isEmpty())<x-kosong>Tidak ada pesanan yang sedang dikirim.</x-kosong>@endif
    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($pesanan as $p)
            <article class="kartu p-5">
                <h2 class="font-bold">{{ $p->kode() }} · {{ $p->supplier->nama }}</h2><p class="text-sm text-redup">Dibutuhkan {{ tanggal($p->tanggal_dibutuhkan) }}</p>
                <ul class="my-3 list-disc pl-5 text-sm">@foreach ($p->detail as $d)<li>{{ $d->bahan->nama }}: {{ angka($d->jumlah_dipesan) }} {{ $d->bahan->satuan }}</li>@endforeach</ul>
                <a href="{{ route('terima.form', $p) }}" data-panel class="tombol tombol-utama w-full">Terima barang</a>
            </article>
        @endforeach
    </div>
</x-layout>
