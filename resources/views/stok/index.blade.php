@php $pemilik = auth()->user()->pemilik(); $tampil = $status ? $bahan->filter(fn ($b) => $b->status->value === $status) : $bahan; @endphp
<x-layout judul="Stok Bahan" :sub="$bahan->count().' bahan terdaftar'">
    <x-slot:aksi>@if ($pemilik) <a href="{{ route('stok.create') }}" data-panel class="tombol tombol-utama"><x-ikon n="catat"/>Tambah bahan</a> @endif</x-slot:aksi>
    <div class="mb-4 gap-3 lg:flex lg:items-center">
        <input type="search" data-cari class="isian lg:max-w-xs" placeholder="Cari bahan..." aria-label="Cari bahan">
        <nav class="-mx-4 mt-3 flex gap-2 overflow-x-auto px-4 py-1 lg:mx-0 lg:mt-0 lg:px-0" aria-label="Saring status">
            <a href="{{ route('stok') }}" class="chip {{ $status ? '' : 'chip-aktif' }}">Semua ({{ $bahan->count() }})</a>
            @foreach (App\Enums\StatusStok::cases() as $s)
                <a href="{{ route('stok', ['status' => $s->value]) }}" class="chip {{ $status === $s->value ? 'chip-aktif' : '' }}">{{ $s->label() }} ({{ $jumlah[$s->value] ?? 0 }})</a>
            @endforeach
        </nav>
    </div>
    {{-- HP & tablet kecil: daftar. Laptop: tabel. --}}
    <ul class="kartu divide-y divide-garis/60 lg:hidden">
        @foreach ($tampil as $b)
            <li data-nama="{{ mb_strtolower($b->nama) }}"><a href="{{ route('stok.show', $b) }}" data-panel class="flex items-center gap-3 px-4 py-3 hover:bg-susu">
                <span class="min-w-0 flex-1"><b class="block text-sm">{{ $b->nama }}</b><span class="text-sm text-redup">Stok {{ angka($b->stok) }} {{ $b->satuan }} · min {{ angka($b->stok_minimum) }}</span></span><x-status :s="$b->status"/>
            </a></li>
        @endforeach
    </ul>
    <div class="kartu hidden overflow-hidden lg:block">
        <table class="tabel">
            <thead><tr><th>Bahan</th><th class="text-right!">Stok</th><th class="text-right!">Minimum</th><th>Satuan</th><th>Supplier utama</th><th>Status</th><th><span class="sr-only">Aksi</span></th></tr></thead>
            <tbody>
                @foreach ($tampil as $b)
                    <tr data-nama="{{ mb_strtolower($b->nama) }}" class="hover:bg-krem">
                        <td class="font-semibold">{{ $b->nama }}</td><td class="text-right tabular-nums font-semibold">{{ angka($b->stok) }}</td><td class="text-right tabular-nums">{{ angka($b->stok_minimum) }}</td>
                        <td>{{ $b->satuan }}</td><td class="text-redup">{{ $b->supplier?->nama ?? 'Belum ada' }}</td><td><x-status :s="$b->status"/></td>
                        <td class="text-right"><a href="{{ route('stok.show', $b) }}" data-panel class="tombol" aria-label="Detail {{ $b->nama }}">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p data-kosong @if ($tampil->isNotEmpty()) hidden @endif class="py-10 text-center text-redup">Tidak ada bahan yang cocok.</p>
</x-layout>
