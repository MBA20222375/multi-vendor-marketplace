<?php

namespace App\Enums;

enum StoreStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'قيد المراجعة',
            self::Approved => 'معتمد',
            self::Suspended => 'موقوف',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800 ring-amber-200',
            self::Approved => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            self::Suspended => 'bg-rose-100 text-rose-800 ring-rose-200',
        };
    }
}
