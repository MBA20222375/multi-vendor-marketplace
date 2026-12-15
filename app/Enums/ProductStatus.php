<?php

namespace App\Enums;

enum ProductStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'بانتظار الموافقة',
            self::Approved => 'منشور',
            self::Rejected => 'مرفوض',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800 ring-amber-200',
            self::Approved => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            self::Rejected => 'bg-rose-100 text-rose-800 ring-rose-200',
        };
    }
}
