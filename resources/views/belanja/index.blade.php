<x-layout judul="Daftar Belanja" :sub="$jumlah.' bahan perlu dibeli'">
    <x-slot:aksi><a href="{{ route('pesanan') }}" class="tombol"><x-ikon n="pesanan"/>Lihat pesanan</a></x-slot:aksi>
    @if (! $jumlah)<x-kosong>Semua stok masih di atas minimum.</x-kosong>@endif
    <div class="grid items-start gap-5 lg:grid-cols-2">
        @foreach ($kelompok as $id => $daftar)
            @php $s = $daftar->first()->supplier; @endphp
            <form method="get" @if ($s) action="{{ route('belanja.pratinjau', $s) }}" data-kirim @endif class="kartu p-5">
                <h2 class="font-bold">{{ $s?->nama ?? 'Belum ada supplier' }}</h2>
                <p class="text-sm text-redup">{{ $s ? $s->nomorTampil().' · ' : '' }}{{ $daftar->count() }} bahan</p>
                <ul class="mt-3 divide-y divide-garis/60">
                    @foreach ($daftar as $b)
                        @php $terbuka = $b->pesananBerjalan; @endphp
                        <li class="py-3">
                            <div class="flex items-start gap-3">
                                @if ($s)<input type="checkbox" name="pilih[{{ $b->id_bahan }}]" value="1" id="pilih-{{ $b->id_bahan }}" class="mt-0.5 size-6 accent-kopi" @checked($terbuka->isEmpty())>@endif
                                <label @if ($s) for="pilih-{{ $b->id_bahan }}" @endif class="min-w-0 flex-1"><b class="block text-sm">{{ $b->nama }}</b><span class="text-sm text-redup">{{ $b->alasan }}</span></label>
                                <x-status :s="$b->status"/>
                            </div>
                            @foreach ($terbuka as $d)<p class="l-menipis mt-2 rounded-lg px-3 py-2 text-sm">Sudah ada di pesanan {{ $d->pesanan->kode() }} ({{ mb_strtolower($d->pesanan->status->label()) }}), {{ angka($d->jumlah_dipesan) }} {{ $b->satuan }}.</p>@endforeach
                            @if ($s)
                                <div class="mt-2 flex items-center gap-2 pl-9">
                                    <label for="beli-{{ $b->id_bahan }}" class="text-sm">Beli</label>
                                    <input id="beli-{{ $b->id_bahan }}" name="jumlah[{{ $b->id_bahan }}]" inputmode="decimal" autocomplete="off" class="isian max-w-32"><span class="text-sm text-redup">{{ $b->satuan }}</span>
                                </div>
                                <p class="galat pl-9" data-galat="jumlah.{{ $b->id_bahan }}"></p>
                            @endif
                        </li>
                    @endforeach
                </ul>
                @if ($s)
                    <p class="galat mb-2" data-galat="pilih"></p>
                    <button type="submit" class="tombol tombol-wa w-full">Siapkan pesan WhatsApp</button>
                @else
                    <a href="{{ route('stok') }}" class="tombol mt-2 w-full">Atur supplier di data bahan</a>
                @endif
            </form>
        @endforeach
    </div>
</x-layout>
