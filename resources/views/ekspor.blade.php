<x-layout judul="Ekspor Data" sub="Unduh CSV untuk Excel atau Google Sheets" :kembali="route('lainnya')">
    <nav class="-mx-4 mb-4 flex gap-2 overflow-x-auto px-4 py-1 md:mx-0 md:px-0" aria-label="Jenis data">@foreach (App\Http\Controllers\EksporController::DATA as $k => $l)<a href="{{ route('ekspor', ['data' => $k]) }}" class="chip {{ $data === $k ? 'chip-aktif' : '' }}">{{ $l }}</a>@endforeach</nav>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><p class="text-sm text-redup">{{ angka($total) }} baris. Pratinjau {{ count($baris) }} baris pertama.</p><a href="{{ route('ekspor.unduh', $data) }}" class="tombol tombol-utama"><x-ikon n="ekspor"/>Unduh CSV</a></div>
    <div class="kartu overflow-x-auto"><table class="tabel">
        <thead><tr>@foreach ($kolom as $k)<th class="whitespace-nowrap">{{ $k }}</th>@endforeach</tr></thead>
        <tbody>@foreach ($baris as $b)<tr>@foreach ($b as $v)<td class="whitespace-nowrap">{{ is_float($v) ? angka($v) : $v }}</td>@endforeach</tr>@endforeach</tbody>
    </table></div>
</x-layout>
