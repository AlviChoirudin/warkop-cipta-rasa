@props(['judul', 'sub' => null, 'kembali'])
{{-- Isi yang sama dipakai sebagai panel (fetch) dan halaman penuh (tanpa JavaScript / tautan langsung). --}}
@if (request()->hasHeader('X-Panel'))
    <div class="mb-5 flex items-start gap-3">
        <div class="min-w-0 flex-1"><h2 class="text-lg font-bold">{{ $judul }}</h2>@if ($sub)<p class="text-sm text-redup">{{ $sub }}</p>@endif</div>
        <button type="button" data-tutup class="-mr-2 -mt-2 grid size-11 place-items-center rounded-full hover:bg-susu" aria-label="Tutup"><x-ikon n="tutup"/></button>
    </div>
    {{ $slot }}
@else
    <x-layout :judul="$judul" :sub="$sub" :kembali="$kembali"><div class="max-w-xl">{{ $slot }}</div></x-layout>
@endif
