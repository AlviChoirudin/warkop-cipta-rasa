@php $pemilik = auth()->user()->pemilik(); @endphp
<x-layout judul="Beranda" :sub="tanggal(today(), 'l, j F Y')">
    <div class="grid gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            <section class="rounded-2xl bg-kopi p-5 text-white lg:p-7">
                @if ($perlu->isEmpty())
                    <h2 class="text-lg font-bold">Semua bahan cukup</h2><p class="mt-1 text-krem/90">Belum ada bahan yang perlu dibeli.</p>
                @else
                    <h2 class="text-lg font-bold lg:text-xl">{{ $perlu->count() }} bahan perlu dibeli</h2>
                    <p class="mt-1 text-krem/90">{{ $perlu->take(4)->pluck('nama')->join(', ') }}{{ $perlu->count() > 4 ? ', dan '.($perlu->count() - 4).' lainnya' : '' }}{{ $supplier ? ", dari $supplier supplier" : '' }}.</p>
                    @if ($pemilik)<a href="{{ route('belanja') }}" class="tombol mt-4">Buka daftar belanja</a>
                    @else<p class="mt-3 text-sm text-krem/90">Pemilik akan meninjau dan memesan ke supplier.</p>@endif
                @endif
            </section>
            <section class="grid grid-cols-3 gap-3" aria-label="Jumlah bahan per status">
                @foreach (App\Enums\StatusStok::cases() as $s)
                    <a href="{{ route('stok', ['status' => $s->value]) }}" class="rounded-2xl p-4 l-{{ $s->value }} hover:ring-2 hover:ring-current/30">
                        <b class="block text-2xl lg:text-3xl">{{ $jumlah[$s->value] ?? 0 }}</b><span class="text-sm font-semibold">{{ $s->label() }}</span>
                    </a>
                @endforeach
            </section>
            <section>
                <h2 class="judul-bagian">Catat cepat</h2>
                <div class="grid grid-cols-3 gap-3">
                    @foreach ([['menu', 'menu', 'Menu terjual'], ['masuk', 'masuk', 'Bahan masuk'], $pemilik ? ['penyesuaian', 'sesuai', 'Penyesuaian'] : ['pakai', 'naik', 'Pakai langsung']] as [$tab, $ikon, $label])
                        <a href="{{ route('catat', $tab) }}" class="kartu flex flex-col items-center gap-2 p-4 text-center text-sm font-semibold hover:bg-susu"><x-ikon :n="$ikon" class="size-6 text-kopi"/>{{ $label }}</a>
                    @endforeach
                </div>
            </section>
        </div>
        <div class="space-y-5">
            <section>
                <h2 class="judul-bagian">Pesanan belum diterima ({{ $pesanan->count() }})</h2>
                @forelse ($pesanan as $p)
                    <a href="{{ $pemilik ? route('pesanan') : route('terima') }}" class="kartu mb-3 flex items-center gap-3 p-4 hover:bg-susu">
                        <x-ikon n="terima" class="size-6 text-kopi"/>
                        <span class="min-w-0 flex-1"><b class="block truncate text-sm">{{ $p->kode() }} · {{ $p->supplier->nama }}</b><span class="text-sm text-redup">Dibutuhkan {{ tanggal($p->tanggal_dibutuhkan) }}</span></span>
                        <x-status :s="$p->status"/>
                    </a>
                @empty
                    <p class="kartu p-4 text-sm text-redup">Tidak ada pesanan yang berjalan.</p>
                @endforelse
            </section>
            <section>
                <h2 class="judul-bagian">Transaksi terakhir</h2>
                @if ($transaksi->isEmpty())<p class="kartu p-4 text-sm text-redup">Belum ada transaksi.</p>
                @else<ul class="kartu divide-y divide-garis/60">@foreach ($transaksi as $t)<x-transaksi :t="$t"/>@endforeach</ul>@endif
            </section>
        </div>
    </div>
</x-layout>
