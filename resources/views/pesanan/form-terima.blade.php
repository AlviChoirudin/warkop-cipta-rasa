<x-panel :judul="'Terima '.$p->kode()" :sub="$p->supplier->nama" :kembali="auth()->user()->pemilik() ? route('pesanan') : route('terima')">
    <form method="post" action="{{ route('terima.simpan', $p) }}" data-kirim class="space-y-4">
        @csrf
        @foreach ($p->detail as $d)
            <x-isian :nama="'diterima['.$d->id_detail.']'" :label="$d->bahan->nama" :nilai="angka_isian($d->jumlah_dipesan)" inputmode="decimal" :bantuan="'Dipesan '.angka($d->jumlah_dipesan).' '.$d->bahan->satuan.'. Isi 0 jika tidak datang.'"><x-slot:akhiran><span class="min-w-14 text-sm text-redup">{{ $d->bahan->satuan }}</span></x-slot:akhiran></x-isian>
        @endforeach
        <x-isian nama="tanggal" label="Tanggal diterima" tipe="date" :nilai="today()->toDateString()" max="{{ today()->toDateString() }}"/>
        <p class="galat" data-galat="status">{{ $errors->first('status') }}</p>
        <button type="submit" class="tombol tombol-utama w-full">Catat penerimaan</button>
    </form>
</x-panel>
