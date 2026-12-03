<x-layout judul="Riwayat Transaksi" :sub="angka($transaksi->total()).' transaksi'" :kembali="route('lainnya')">
    <div class="mb-4 gap-3 lg:flex lg:items-center lg:justify-between">
        <nav class="-mx-4 flex gap-2 overflow-x-auto px-4 py-1 md:mx-0 md:px-0" aria-label="Saring jenis">
            @foreach (['' => 'Semua', 'masuk' => 'Masuk', 'keluar' => 'Keluar', 'penyesuaian' => 'Penyesuaian'] as $k => $l)<a href="{{ route('riwayat', array_filter(['jenis' => $k, 'tanggal' => $tanggal])) }}" class="chip {{ $jenis === $k ? 'chip-aktif' : '' }}">{{ $l }}</a>@endforeach
        </nav>
        <form method="get" class="mt-3 flex items-center gap-2 lg:mt-0">
            @if ($jenis)<input type="hidden" name="jenis" value="{{ $jenis }}">@endif
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="isian w-auto!" aria-label="Tanggal"><button class="tombol">Tampilkan</button>
            @if ($tanggal)<a href="{{ route('riwayat', array_filter(['jenis' => $jenis])) }}" class="tombol">Semua tanggal</a>@endif
        </form>
    </div>
    @if ($transaksi->isEmpty())<x-kosong>Tidak ada transaksi yang cocok.</x-kosong>@endif
    @foreach ($transaksi->groupBy(fn ($t) => $t->tanggal->toDateString()) as $tgl => $isi)
        <section class="mb-5">
            <h2 class="judul-bagian">{{ tanggal($tgl, 'l, j F Y') }}</h2>
            <ul class="kartu divide-y divide-garis/60 lg:hidden">@foreach ($isi as $t)<x-transaksi :t="$t" oleh/>@endforeach</ul>
            <div class="kartu hidden overflow-hidden lg:block"><table class="tabel table-fixed">
                <thead><tr><th class="w-1/4">Bahan</th><th class="w-1/6">Jenis</th><th>Keterangan</th><th class="w-1/8">Dicatat oleh</th><th class="w-1/6 text-right!">Perubahan</th></tr></thead>
                <tbody>@foreach ($isi as $t)@php $n = $t->perubahan(); @endphp<tr><td class="font-semibold">{{ $t->bahan->nama }}</td><td>{{ $t->jenis->label() }}</td><td class="text-redup">{{ $t->keterangan() }}</td><td>{{ $t->pengguna->nama }}</td><td class="text-right font-semibold tabular-nums {{ $n < 0 ? 'text-habis' : 'text-cukup' }}">{{ $n < 0 ? '−' : '+' }}{{ angka(abs($n)) }} {{ $t->bahan->satuan }}</td></tr>@endforeach</tbody>
            </table></div>
        </section>
    @endforeach
    {{ $transaksi->links('halaman') }}
</x-layout>
