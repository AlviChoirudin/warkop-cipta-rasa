<div data-baris>
    <div class="flex flex-wrap items-center gap-2">
        <select name="resep[{{ $n }}][id_bahan]" class="isian min-w-40 flex-1" aria-label="Bahan">
            <option value="">Pilih bahan</option>
            @foreach ($bahan as $b)<option value="{{ $b->id_bahan }}" data-satuan="{{ $b->satuan }}" @selected(($r['id_bahan'] ?? '') == $b->id_bahan)>{{ $b->nama }}</option>@endforeach
        </select>
        <input name="resep[{{ $n }}][jumlah]" value="{{ $r['jumlah'] ?? '' }}" inputmode="decimal" class="isian w-20!" aria-label="Jumlah per porsi">
        <span data-teks-satuan class="w-16 text-sm text-redup"></span>
        <button type="button" data-hapus-baris class="grid size-11 place-items-center rounded-xl text-habis hover:bg-habis-muda" aria-label="Hapus baris"><x-ikon n="tutup"/></button>
    </div>
    <p class="galat" data-galat="resep.{{ $n }}.id_bahan">{{ $errors->first("resep.$n.id_bahan") }}</p>
    <p class="galat" data-galat="resep.{{ $n }}.jumlah">{{ $errors->first("resep.$n.jumlah") }}</p>
</div>
