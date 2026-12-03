<x-panel judul="Pratinjau pesan" :sub="'Ke '.$s->nama.' · '.$s->nomorTampil()" :kembali="route('belanja')">
    <form method="post" action="{{ route('belanja.simpan', $s) }}" data-kirim data-wa class="space-y-4">
        @csrf
        @foreach ($jumlah as $id => $n)<input type="hidden" name="jumlah[{{ $id }}]" value="{{ angka_isian($n) }}">@endforeach
        <x-isian nama="tanggal_dibutuhkan" label="Dibutuhkan tanggal" tipe="date" :nilai="$besok" min="{{ today()->toDateString() }}" data-tanggal-pesan/>
        <div>
            <label for="teks-pesan" class="mb-1 block text-sm font-semibold">Isi pesan (bisa diubah)</label>
            <textarea id="teks-pesan" name="teks" rows="10" maxlength="2000" class="isian">{{ old('teks', $teks) }}</textarea>
            <p class="galat" data-galat="teks">{{ $errors->first('teks') }}</p>
        </div>
        <p class="text-sm text-redup">Pesan terkirim setelah kamu menekan Kirim di WhatsApp. Stok tidak berubah sampai barang diterima.</p>
        <button type="submit" class="tombol tombol-wa w-full">Buka WhatsApp</button>
        <button type="button" data-salin="teks-pesan" class="tombol w-full">Salin pesan</button>
    </form>
</x-panel>
