<x-layout judul="Supplier" sub="Hanya nama dan nomor WhatsApp yang disimpan" :kembali="route('lainnya')">
    <x-slot:aksi><a href="{{ route('supplier.create') }}" data-panel class="tombol tombol-utama"><x-ikon n="catat"/>Tambah supplier</a></x-slot:aksi>
    @if ($supplier->isEmpty())<x-kosong>Belum ada supplier.</x-kosong>@endif
    <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($supplier as $s)
            <a href="{{ route('supplier.edit', $s) }}" data-panel class="kartu p-5 hover:bg-susu"><b class="block">{{ $s->nama }}</b><span class="block text-sm tabular-nums text-redup">{{ $s->nomorTampil() }}</span><span class="mt-3 block text-sm">{{ $s->bahan->pluck('nama')->join(', ') ?: 'Belum memasok bahan' }}</span></a>
        @endforeach
    </div>
</x-layout>
