@php $pemilik = auth()->user()->pemilik(); @endphp
<x-panel :judul="$b->nama" :kembali="route('stok')">
    <div class="mb-4 flex items-center justify-between gap-3"><p><b class="text-4xl tabular-nums">{{ angka($b->stok) }}</b> <span class="text-redup">{{ $b->satuan }}</span></p><x-status :s="$b->status"/></div>
    <p class="mb-4 rounded-xl p-3 text-sm l-{{ $b->status->value }}">{{ $b->alasan }}.{{ $b->perlu_dibeli ? ' Masuk daftar belanja.' : '' }}</p>
    <dl class="kartu mb-4 divide-y divide-garis/60 text-sm">
        @foreach (['Stok minimum' => angka($b->stok_minimum).' '.$b->satuan, 'Satuan pencatatan' => $b->satuan, 'Supplier utama' => $b->supplier?->nama ?? 'Belum ada', 'Dipakai di menu' => $b->menu->pluck('nama_menu')->join(', ') ?: 'Tidak ada'] as $k => $v)
            <div class="flex justify-between gap-6 px-4 py-3"><dt class="text-redup">{{ $k }}</dt><dd class="text-right font-medium">{{ $v }}</dd></div>
        @endforeach
    </dl>
    <div class="mb-5 grid gap-2 {{ $pemilik ? 'grid-cols-3' : 'grid-cols-2' }}">
        <a href="{{ route('catat', ['tab' => 'masuk', 'bahan' => $b->id_bahan]) }}" class="tombol px-2">Masuk</a>
        <a href="{{ route('catat', ['tab' => 'pakai', 'bahan' => $b->id_bahan]) }}" class="tombol px-2">Pakai langsung</a>
        @if ($pemilik)<a href="{{ route('catat', ['tab' => 'penyesuaian', 'bahan' => $b->id_bahan]) }}" class="tombol px-2">Sesuaikan</a>@endif
    </div>
    <h3 class="judul-bagian">Riwayat terakhir</h3>
    @if ($transaksi->isEmpty())<p class="kartu p-4 text-sm text-redup">Belum ada transaksi.</p>
    @else<ul class="kartu divide-y divide-garis/60">@foreach ($transaksi as $t)<x-transaksi :t="$t"/>@endforeach</ul>@endif
    @if ($pemilik)<a href="{{ route('stok.edit', $b) }}" data-panel class="tombol mt-4 w-full">Ubah data bahan</a>@endif
</x-panel>
