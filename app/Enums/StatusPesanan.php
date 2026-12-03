<?php

namespace App\Enums;

enum StatusPesanan: string
{
    case Disiapkan = 'disiapkan';
    case Dipesan = 'dipesan';
    case Diterima = 'diterima';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return $this === self::Dipesan ? 'Sudah dipesan' : ucfirst($this->value);
    }

    /** Pesanan yang masih berjalan. */
    public static function berjalan(): array
    {
        return [self::Disiapkan, self::Dipesan];
    }
}
