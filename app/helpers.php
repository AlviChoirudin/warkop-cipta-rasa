<?php

use Illuminate\Support\Carbon;

/** 2400 → "2.400", 0.5 → "0,5" (untuk ditampilkan). */
function angka(float|int|string|null $n): string
{
    $teks = number_format((float) $n, 2, ',', '.');

    return rtrim(rtrim($teks, '0'), ',');
}

/** Angka tanpa pemisah ribuan, untuk nilai awal kolom isian. */
function angka_isian(float|int|string|null $n): string
{
    return $n === null ? '' : str_replace('.', '', angka($n));
}

/** Terima gaya Indonesia ("1,5" atau "1.500") maupun "1.5". Selain itu dikembalikan apa adanya. */
function baca_angka(mixed $isian): mixed
{
    if (! is_string($isian)) {
        return $isian;
    }
    $s = trim($isian);
    if (preg_match('/^[+-]?\d{1,3}(\.\d{3})+(,\d+)?$/', $s)) {
        return str_replace(['.', ','], ['', '.'], $s);
    }

    return preg_match('/^[+-]?\d*,\d+$/', $s) ? str_replace(',', '.', $s) : $s;
}

function tanggal(Carbon|string|null $t, string $format = 'j M Y'): string
{
    return $t ? Carbon::parse($t)->translatedFormat($format) : '-';
}
