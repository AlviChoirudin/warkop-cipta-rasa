<?php

namespace App\Enums;

enum StatusStok: string
{
    case Habis = 'habis';
    case Menipis = 'menipis';
    case Cukup = 'cukup';

    /** Habis: stok 0. Menipis: 0 < stok ≤ minimum. Cukup: stok > minimum. */
    public static function dari(float $stok, float $minimum): self
    {
        return match (true) {
            $stok <= 0 => self::Habis,
            $stok <= $minimum => self::Menipis,
            default => self::Cukup,
        };
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
