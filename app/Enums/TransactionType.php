<?php

namespace App\Enums;

enum TransactionType: string
{
    case IN = 'IN';
    case OUT = 'OUT';
    case CORRECTION_IN = 'CORRECTION_IN';
    case CORRECTION_OUT = 'CORRECTION_OUT';

    public function label(): string
    {
        return match ($this) {
            self::IN => 'Barang Masuk',
            self::OUT => 'Barang Keluar',
            self::CORRECTION_IN => 'Koreksi Masuk',
            self::CORRECTION_OUT => 'Koreksi Keluar',
        };
    }

    public function isIncoming(): bool
    {
        return in_array($this, [self::IN, self::CORRECTION_IN], true);
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::IN => 'bg-green-100 text-green-800',
            self::OUT => 'bg-red-100 text-red-800',
            self::CORRECTION_IN => 'bg-blue-100 text-blue-800',
            self::CORRECTION_OUT => 'bg-orange-100 text-orange-800',
        };
    }
}
