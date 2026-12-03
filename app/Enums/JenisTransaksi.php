<?php

namespace App\Enums;

enum JenisTransaksi: string
{
    case Masuk = 'masuk';
    case KeluarMenu = 'keluar_menu';
    case Pemakaian = 'pemakaian';
    case Penyesuaian = 'penyesuaian';

    public function label(): string
    {
        return match ($this) {
            self::Masuk => 'Masuk',
            self::KeluarMenu => 'Menu terjual',
            self::Pemakaian => 'Pemakaian langsung',
            self::Penyesuaian => 'Penyesuaian',
        };
    }

    public function mengurangi(): bool
    {
        return in_array($this, [self::KeluarMenu, self::Pemakaian]);
    }
}
