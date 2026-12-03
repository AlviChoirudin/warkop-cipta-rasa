@props(['judul', 'sub' => null, 'kembali' => null, 'aksi' => null])
@php
$u = auth()->user();
$ada = fn (string ...$pola) => request()->routeIs(...$pola);
// [rute, ikon, label, aktif, angka]
$perlu = \App\Models\Bahan::aktif()->denganStok()->get()->filter->perlu_dibeli->count();
$datang = \App\Models\Pesanan::where('status', 'dipesan')->count();
$nav = [
    ['beranda', 'beranda', 'Beranda', $ada('beranda'), 0],
    ['stok', 'stok', 'Stok', $ada('stok', 'stok.*'), 0],
    ['catat', 'catat', 'Catat', $ada('catat'), 0],
    $u->pemilik() ? ['belanja', 'belanja', 'Belanja', $ada('belanja*'), $perlu] : ['terima', 'terima', 'Terima', $ada('terima*'), $datang],
];
$lain = $u->pemilik() ? [
    ['pesanan', 'pesanan', 'Pesanan', $ada('pesanan*', 'terima*'), $datang],
    ['menu.index', 'menu', 'Menu & resep', $ada('menu.*'), 0],
    ['supplier.index', 'supplier', 'Supplier', $ada('supplier.*'), 0],
    ['riwayat', 'riwayat', 'Riwayat', $ada('riwayat'), 0],
    ['ekspor', 'ekspor', 'Ekspor data', $ada('ekspor'), 0],
    ['akun', 'akun', 'Akun pegawai', $ada('akun*'), 0],
] : [];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#3e2615">
    <title>{{ $judul }} · Warkop Cipta Rasa</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh">
    {{-- Tablet: navigasi ikon. Laptop: sidebar lengkap. --}}
    <aside class="fixed inset-y-0 left-0 z-20 hidden w-24 flex-col overflow-y-auto bg-kopi-tua px-2 py-5 text-krem md:flex lg:w-64 lg:px-4">
        <a href="{{ route('beranda') }}" class="mb-5 flex items-center justify-center gap-3 rounded-xl p-2 lg:justify-start">
            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-kopi-muda"><x-ikon n="menu" class="size-6"/></span>
            <span class="hidden leading-tight lg:block"><b class="block">Warkop Cipta Rasa</b><span class="text-sm text-krem/75">Inventaris bahan</span></span>
        </a>
        <nav class="flex-1 space-y-1" aria-label="Navigasi utama">
            @foreach ([...$nav, ...$lain] as [$rute, $ikon, $label, $aktif, $angka])
                <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                   class="relative flex min-h-11 flex-col items-center gap-1 rounded-xl px-1 py-2 text-center text-xs font-semibold lg:flex-row lg:gap-3 lg:px-3 lg:text-left lg:text-sm {{ $aktif ? 'bg-kopi text-white' : 'text-krem/85 hover:bg-kopi/60' }}">
                    <x-ikon :n="$ikon"/><span class="lg:flex-1">{{ $label }}</span>
                    @if ($angka)<span class="absolute right-2 top-1 rounded-full bg-habis px-1.5 text-xs text-white lg:static">{{ $angka }}</span>@endif
                </a>
            @endforeach
        </nav>
        <form method="post" action="{{ route('keluar') }}" class="mt-4 border-t border-krem/20 pt-4">@csrf
            <button type="submit" class="flex min-h-11 w-full flex-col items-center gap-1 rounded-xl px-1 py-2 text-xs font-semibold text-krem/85 hover:bg-kopi/60 lg:flex-row lg:gap-3 lg:px-3 lg:text-sm"><x-ikon n="keluar"/>Keluar</button>
        </form>
    </aside>

    <div class="md:pl-24 lg:pl-64">
        <p class="bg-kopi px-4 py-1.5 text-center text-xs font-semibold text-krem md:text-right lg:px-8">Masuk sebagai {{ $u->peran }} · {{ $u->nama }}</p>
        <main class="mx-auto max-w-6xl px-4 pb-32 pt-5 md:px-6 md:pb-12 lg:px-8 lg:pt-8">
            <header class="mb-5 flex flex-wrap items-center gap-3">
                @if ($kembali)<a href="{{ $kembali }}" class="-ml-2 grid size-11 place-items-center rounded-xl hover:bg-susu md:hidden" aria-label="Kembali"><x-ikon n="kembali"/></a>@endif
                <div class="min-w-0 flex-1">
                    <h1 class="text-xl font-bold lg:text-2xl">{{ $judul }}</h1>
                    @if ($sub)<p class="text-sm text-redup">{{ $sub }}</p>@endif
                </div>
                {{ $aksi }}
            </header>
            {{ $slot }}
        </main>
    </div>

    {{-- HP: navigasi bawah. --}}
    <nav class="fixed inset-x-0 bottom-0 z-20 grid grid-cols-5 border-t border-garis bg-white pb-[env(safe-area-inset-bottom)] md:hidden" aria-label="Navigasi bawah">
        @foreach ([$nav[0], $nav[1], $nav[2], $nav[3], ['lainnya', 'lainnya', 'Lainnya', $ada('lainnya') || collect($lain)->contains(fn ($l) => $l[3]), 0]] as [$rute, $ikon, $label, $aktif, $angka])
            <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif class="relative flex min-h-16 flex-col items-center justify-center gap-1 text-xs font-semibold {{ $aktif ? 'text-kopi' : 'text-redup' }}">
                @if ($rute === 'catat')
                    <span class="-mt-6 grid size-12 place-items-center rounded-full bg-kopi text-white shadow-lg"><x-ikon n="catat" class="size-6"/></span>
                @else
                    <x-ikon :n="$ikon"/>
                @endif
                {{ $label }}
                @if ($angka)<span class="absolute left-1/2 top-1.5 ml-1.5 rounded-full bg-habis px-1.5 text-xs text-white">{{ $angka }}</span>@endif
            </a>
        @endforeach
    </nav>

    <dialog class="panel" aria-label="Formulir"><div data-isi-panel></div></dialog>
    <div data-toast role="status" hidden class="fixed inset-x-4 bottom-24 z-30 mx-auto max-w-md rounded-xl bg-teks px-4 py-3 text-center text-sm font-medium text-white md:bottom-8">{{ session('toast') ?? ($errors->any() ? $errors->first() : '') }}</div>
</body>
</html>
