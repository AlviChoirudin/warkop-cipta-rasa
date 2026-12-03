<x-layout judul="Menu & Resep" :sub="$menu->count().' menu · bahan per porsi'" :kembali="route('lainnya')">
    <x-slot:aksi><a href="{{ route('menu.create') }}" data-panel class="tombol tombol-utama"><x-ikon n="catat"/>Tambah menu</a></x-slot:aksi>
    @if ($menu->isEmpty())<x-kosong>Belum ada menu.</x-kosong>@endif
    <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($menu as $m)
            @php $sisa = $m->sisaPorsi($bahan); @endphp
            <a href="{{ route('menu.edit', $m) }}" data-panel class="kartu flex items-start gap-3 p-4 hover:bg-susu">
                <span class="min-w-0 flex-1"><b class="block">{{ $m->nama_menu }}</b><span class="text-sm text-redup">{{ $m->teksResep() }}</span></span>
                <span class="text-right"><span class="lencana {{ $sisa['porsi'] ? 'l-cukup' : 'l-habis' }}">{{ $sisa['porsi'] ? 'Bisa '.angka($sisa['porsi']).' porsi' : 'Tidak bisa dibuat' }}</span><span class="mt-1 block text-xs text-redup">dibatasi {{ mb_strtolower($sisa['pembatas'] ?? '-') }}</span></span>
            </a>
        @endforeach
    </div>
</x-layout>
