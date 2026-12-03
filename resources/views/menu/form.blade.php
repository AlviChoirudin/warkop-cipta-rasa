@php
$baris = old('resep', $m->exists ? $m->resep->map(fn ($r) => ['id_bahan' => $r->id_bahan, 'jumlah' => angka_isian($r->jumlah_per_porsi)])->all() : [['id_bahan' => '', 'jumlah' => '']]);
@endphp
<x-panel :judul="$m->exists ? 'Ubah menu' : 'Tambah menu'" :kembali="route('menu.index')">
    <form method="post" action="{{ $m->exists ? route('menu.update', $m) : route('menu.store') }}" data-kirim class="space-y-4">
        @csrf @if ($m->exists) @method('put') @endif
        <x-isian nama="nama_menu" label="Nama menu" :nilai="$m->nama_menu" maxlength="100"/>
        <fieldset>
            <legend class="mb-1 text-sm font-semibold">Resep untuk 1 porsi</legend>
            <div data-resep class="space-y-3">@foreach ($baris as $n => $r)@include('menu.baris', ['n' => $n, 'r' => $r])@endforeach</div>
            <p class="galat" data-galat="resep">{{ $errors->first('resep') }}</p>
            <button type="button" data-tambah-resep class="tombol mt-3">Tambah bahan resep</button>
        </fieldset>
        <template data-baris-resep>@include('menu.baris', ['n' => '__N__', 'r' => ['id_bahan' => '', 'jumlah' => '']])</template>
        <button type="submit" class="tombol tombol-utama w-full">Simpan</button>
    </form>
    @if ($m->exists)<x-hapus :aksi="route('menu.destroy', $m)" label="Hapus menu" :tanya="$m->nama_menu.' tidak lagi tampil saat mencatat. Riwayat penjualannya tetap tersimpan.'"/>@endif
</x-panel>
