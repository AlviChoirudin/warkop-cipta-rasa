@php $penyesuaian = $tab === 'penyesuaian'; @endphp
<form method="post" action="{{ route('catat.'.$tab) }}" data-arah="{{ ['masuk' => '1', 'pakai' => '-1', 'penyesuaian' => 'pilih'][$tab] }}" class="grid gap-5 lg:grid-cols-3">
    @csrf
    <div class="kartu space-y-4 p-5 lg:col-span-2">
        <p class="text-sm text-redup">{{ ['masuk' => 'Untuk bahan yang dibeli tanpa pesanan. Barang dari pesanan dicatat lewat Terima.', 'pakai' => 'Untuk bahan di luar resep, misalnya gas, air galon, dan es batu.', 'penyesuaian' => 'Untuk mengoreksi stok setelah hitung fisik, atau bahan rusak dan kedaluwarsa.'][$tab] }}</p>
        <x-pilih nama="id_bahan" label="Bahan">
            <option value="">Pilih bahan</option>
            @foreach ($bahan as $b)<option value="{{ $b->id_bahan }}" data-stok="{{ $b->stok }}" data-min="{{ $b->stok_minimum }}" data-satuan="{{ $b->satuan }}" @selected(old('id_bahan', $pilihan) == $b->id_bahan)>{{ $b->nama }}</option>@endforeach
        </x-pilih>
        @if ($penyesuaian)
            <fieldset>
                <legend class="mb-1 text-sm font-semibold">Arah penyesuaian</legend>
                <div class="grid grid-cols-2 gap-2">
                    @foreach (['kurang' => 'Kurangi stok', 'tambah' => 'Tambah stok'] as $k => $l)
                        <label class="tombol has-checked:border-kopi has-checked:bg-susu"><input type="radio" name="arah" value="{{ $k }}" class="accent-kopi" @checked(old('arah', 'kurang') === $k)>{{ $l }}</label>
                    @endforeach
                </div>
                <p class="galat" data-galat="arah">{{ $errors->first('arah') }}</p>
            </fieldset>
        @endif
        <div class="grid gap-4 sm:grid-cols-2">
            <x-isian nama="jumlah" label="Jumlah" inputmode="decimal" autocomplete="off"><x-slot:akhiran><span data-satuan-jumlah class="min-w-14 text-sm text-redup"></span></x-slot:akhiran></x-isian>
            <x-isian nama="tanggal" :label="$tab === 'masuk' ? 'Tanggal diterima' : 'Tanggal'" tipe="date" :nilai="today()->toDateString()" max="{{ today()->toDateString() }}"/>
        </div>
        @if ($tab === 'masuk')
            <x-pilih nama="id_supplier" label="Supplier (opsional)"><option value="">Beli sendiri</option>@foreach ($supplier as $s)<option value="{{ $s->id_supplier }}" @selected(old('id_supplier') == $s->id_supplier)>{{ $s->nama }}</option>@endforeach</x-pilih>
        @elseif ($penyesuaian)
            <x-pilih nama="alasan" label="Alasan"><option value="">Pilih alasan</option>@foreach (App\Http\Controllers\CatatController::ALASAN as $a)<option @selected(old('alasan') === $a)>{{ $a }}</option>@endforeach</x-pilih>
            <x-isian nama="keterangan" label="Keterangan (opsional)" maxlength="120"/>
        @endif
    </div>
    <aside class="self-start lg:sticky lg:top-6">
        <div data-pratinjau hidden class="kartu mb-4 p-5">
            <h2 class="mb-2 font-bold">Pratinjau</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-redup">Stok sekarang</dt><dd data-sebelum class="font-semibold"></dd></div>
                <div class="flex justify-between"><dt class="text-redup">Sesudah disimpan</dt><dd data-sesudah class="font-semibold"></dd></div>
                <div class="flex items-center justify-between"><dt class="text-redup">Status</dt><dd data-status></dd></div>
            </dl>
        </div>
        <button type="submit" class="tombol tombol-utama w-full">Simpan</button>
    </aside>
</form>
