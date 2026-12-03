@php
$sumber = [
    'menu' => $menu->mapWithKeys(fn ($m) => [$m->id_menu => $m->resep->map(fn ($r) => [$r->id_bahan, $r->jumlah_per_porsi])]),
    'bahan' => $bahan->mapWithKeys(fn ($b) => [$b->id_bahan => ['nama' => $b->nama, 'satuan' => $b->satuan, 'stok' => $b->stok, 'min' => $b->stok_minimum]]),
];
@endphp
@if ($menu->isEmpty())
    <x-kosong>Belum ada menu. Pemilik perlu menambahkan menu dan resepnya dulu.</x-kosong>
@else
<form method="post" action="{{ route('catat.menu') }}" data-menu-terjual class="grid gap-5 lg:grid-cols-3">
    @csrf
    <script type="application/json" data-sumber>{!! json_encode($sumber, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>
    <div class="lg:col-span-2">
        <div class="mb-4 sm:max-w-56"><x-isian nama="tanggal" label="Tanggal" tipe="date" :nilai="today()->toDateString()" max="{{ today()->toDateString() }}"/></div>
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach ($menu as $m)
                <li data-menu class="kartu flex items-center gap-3 p-4">
                    <span class="min-w-0 flex-1"><b class="block">{{ $m->nama_menu }}</b><span class="text-sm text-redup">{{ $m->teksResep() }}</span></span>
                    <span class="flex shrink-0 items-center">
                        <button type="button" data-ubah="-1" class="grid size-11 place-items-center rounded-l-xl border border-garis bg-white text-lg font-bold hover:bg-susu" aria-label="Kurangi {{ $m->nama_menu }}">−</button>
                        <input name="porsi[{{ $m->id_menu }}]" data-porsi="{{ $m->id_menu }}" value="{{ old('porsi.'.$m->id_menu, 0) }}" inputmode="numeric" class="h-11 w-12 border-y border-garis bg-white text-center font-semibold" aria-label="Porsi {{ $m->nama_menu }}">
                        <button type="button" data-ubah="1" class="grid size-11 place-items-center rounded-r-xl border border-garis bg-white text-lg font-bold hover:bg-susu" aria-label="Tambah {{ $m->nama_menu }}">+</button>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
    <aside class="kartu self-start p-5 lg:sticky lg:top-6">
        <h2 class="font-bold">Bahan yang akan berkurang</h2>
        <p data-belum class="mt-2 text-sm text-redup">Isi porsi yang terjual untuk melihat bahannya.</p>
        <ul data-berkurang class="divide-y divide-garis/60"></ul>
        <p data-peringatan hidden class="l-habis mt-3 rounded-xl p-3 text-sm">Stok tercatat tidak cukup. Jika stok fisiknya ada, catat bahan masuk atau minta pemilik membuat penyesuaian dulu.</p>
        <p class="galat" data-galat="porsi">{{ $errors->first('porsi') ?: $errors->first('porsi.*') }}</p>
        <p data-ringkas class="mt-4 text-sm font-semibold"></p>
        <button type="submit" data-simpan class="tombol tombol-utama mt-2 w-full">Simpan</button>
    </aside>
</form>
@endif
