@props(['t', 'oleh' => false])
@php $n = $t->perubahan(); @endphp
<li class="flex items-center gap-3 px-4 py-3">
    <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-susu text-kopi"><x-ikon :n="$t->jenis->value === 'masuk' ? 'masuk' : ($t->jenis->value === 'penyesuaian' ? 'sesuai' : 'naik')" class="size-4"/></span>
    <span class="min-w-0 flex-1">
        <b class="block truncate text-sm">{{ $t->bahan->nama }}</b>
        <span class="block truncate text-sm text-redup">{{ collect([$t->jenis->label(), $t->keterangan(), $oleh ? $t->pengguna->nama : null])->filter()->join(' · ') }}</span>
    </span>
    <span class="shrink-0 text-right">
        <b class="block text-sm tabular-nums {{ $n < 0 ? 'text-habis' : 'text-cukup' }}">{{ $n < 0 ? '−' : '+' }}{{ angka(abs($n)) }}</b>
        <span class="whitespace-nowrap text-sm text-redup">{{ $t->bahan->satuan }} · {{ tanggal($t->tanggal, 'j M') }}</span>
    </span>
</li>
