<x-layout judul="Akun Pegawai" sub="Hanya pemilik yang mengelola akun" :kembali="route('lainnya')">
    <x-slot:aksi><a href="{{ route('akun.create') }}" data-panel class="tombol tombol-utama"><x-ikon n="catat"/>Tambah akun</a></x-slot:aksi>
    <div class="grid gap-3 md:grid-cols-2">
        @foreach ($akun as $p)
            <article class="kartu p-5">
                <div class="flex items-start justify-between gap-3"><span><b class="block">{{ $p->nama }}</b><span class="text-sm text-redup">{{ $p->username }} · {{ $p->peran }}</span></span><span class="lencana {{ $p->aktif ? 'l-cukup' : 'l-habis' }}">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span></div>
                @if (! $p->pemilik() || $p->is(auth()->user()))
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('akun.sandi', $p) }}" data-panel class="tombol flex-1">Ganti kata sandi</a>
                        @unless ($p->pemilik())<form method="post" action="{{ route('akun.status', $p) }}" class="flex-1">@csrf<button type="submit" class="tombol w-full {{ $p->aktif ? 'tombol-bahaya' : '' }}">{{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>@endunless
                    </div>
                @endif
            </article>
        @endforeach
    </div>
</x-layout>
