<x-layout judul="Pesanan" sub="Stok bertambah setelah barang diterima dan dicatat" :kembali="route('belanja')">
    <x-slot:aksi><a href="{{ route('belanja') }}" class="tombol"><x-ikon n="belanja"/>Daftar belanja</a></x-slot:aksi>
    <nav class="-mx-4 mb-4 flex gap-2 overflow-x-auto px-4 py-1 md:mx-0 md:px-0" aria-label="Saring status">
        <a href="{{ route('pesanan') }}" class="chip {{ $status ? '' : 'chip-aktif' }}">Semua</a>
        @foreach (App\Enums\StatusPesanan::cases() as $s)<a href="{{ route('pesanan', ['status' => $s->value]) }}" class="chip {{ $status === $s->value ? 'chip-aktif' : '' }}">{{ $s->label() }}</a>@endforeach
    </nav>
    @if ($pesanan->isEmpty())<x-kosong>Belum ada pesanan.</x-kosong>@endif
    <div class="grid items-start gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($pesanan as $p)
            <article class="kartu p-5">
                <div class="flex items-start justify-between gap-3"><h2 class="font-bold">{{ $p->kode() }} · {{ $p->supplier->nama }}</h2><x-status :s="$p->status"/></div>
                <p class="mt-1 text-sm text-redup">Dibuat {{ tanggal($p->tanggal_dibuat) }} · dibutuhkan {{ tanggal($p->tanggal_dibutuhkan) }}{{ $p->tanggal_diterima ? ' · diterima '.tanggal($p->tanggal_diterima) : '' }}</p>
                <ul class="my-3 list-disc pl-5 text-sm">@foreach ($p->detail as $d)<li>{{ $d->bahan->nama }}: {{ angka($d->jumlah_dipesan) }} {{ $d->bahan->satuan }}</li>@endforeach</ul>
                @if (in_array($p->status, App\Enums\StatusPesanan::berjalan()))
                    <div class="grid gap-2">
                        @if ($p->status === App\Enums\StatusPesanan::Disiapkan)
                            <a href="{{ $p->tautanWa() }}" target="_blank" rel="noopener" class="tombol tombol-wa">Buka WhatsApp</a>
                            <form method="post" action="{{ route('pesanan.dipesan', $p) }}">@csrf<button type="submit" class="tombol tombol-utama w-full">Tandai sudah dipesan</button></form>
                        @else
                            <a href="{{ route('terima.form', $p) }}" data-panel class="tombol tombol-utama">Terima barang</a>
                        @endif
                        <details class="text-center"><summary class="tombol tombol-bahaya w-full list-none">Batalkan</summary>
                            <form method="post" action="{{ route('pesanan.batal', $p) }}" class="mt-2">@csrf<p class="mb-2 text-sm">Batalkan {{ $p->kode() }}? Stok tidak berubah.</p><button type="submit" class="tombol w-full border-habis bg-habis text-white hover:bg-habis">Ya, batalkan pesanan</button></form>
                        </details>
                    </div>
                @endif
            </article>
        @endforeach
    </div>
    <div class="mt-5">{{ $pesanan->links('halaman') }}</div>
</x-layout>
