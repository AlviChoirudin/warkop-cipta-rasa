@php
$tabs = ['menu' => 'Menu terjual', 'masuk' => 'Masuk', 'pakai' => 'Pakai langsung'] + (auth()->user()->pemilik() ? ['penyesuaian' => 'Penyesuaian'] : []);
@endphp
<x-layout judul="Catat Transaksi" sub="Stok berubah setelah transaksi disimpan">
    <nav class="-mx-4 mb-5 flex gap-2 overflow-x-auto px-4 py-1 md:mx-0 md:px-0" aria-label="Jenis transaksi">
        @foreach ($tabs as $k => $label)<a href="{{ route('catat', $k) }}" class="chip {{ $tab === $k ? 'chip-aktif' : '' }}" @if ($tab === $k) aria-current="page" @endif>{{ $label }}</a>@endforeach
    </nav>
    @include($tab === 'menu' ? 'catat.menu' : 'catat.bahan')
</x-layout>
