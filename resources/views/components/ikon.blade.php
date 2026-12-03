@props(['n'])
@php
$d = [
    'beranda' => '<path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
    'stok' => '<path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/>',
    'catat' => '<path d="M12 5v14M5 12h14"/>',
    'belanja' => '<circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h10.5l2-8H6"/>',
    'pesanan' => '<path d="M7 3h10l3 3v15H4V3zM8 9h8M8 13h8M8 17h5"/>',
    'terima' => '<path d="M2 6h12v10H2zM14 10h4l4 3v3h-8z"/><circle cx="6.5" cy="18.5" r="2"/><circle cx="17.5" cy="18.5" r="2"/>',
    'menu' => '<path d="M4 8h13v7a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5zM17 9h2a2.5 2.5 0 0 1 0 5h-2M8 2v3M13 2v3"/>',
    'supplier' => '<path d="M3 21V8l9-5 9 5v13M8 21v-8h8v8"/>',
    'riwayat' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5M12 7v5l3.5 2"/>',
    'ekspor' => '<path d="M12 3v12M7 10l5 5 5-5M4 20h16"/>',
    'akun' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
    'lainnya' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    'keluar' => '<path d="M9 21H4V3h5M15 8l4 4-4 4M19 12H9"/>',
    'masuk' => '<path d="M12 3v11M7 9l5 5 5-5M4 20h16"/>',
    'naik' => '<path d="M12 15V4M7 9l5-5 5 5M4 20h16"/>',
    'sesuai' => '<path d="M4 7h9M19 7h1M4 17h1M11 17h9"/><circle cx="16" cy="7" r="2.5"/><circle cx="8" cy="17" r="2.5"/>',
    'tutup' => '<path d="M6 6l12 12M18 6L6 18"/>',
    'kembali' => '<path d="M15 5l-7 7 7 7"/>',
][$n];
@endphp
<svg {{ $attributes->merge(['class' => 'size-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $d !!}</svg>
