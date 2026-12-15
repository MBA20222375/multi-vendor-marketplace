<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'قيد التنفيذ',
            self::Processing => 'جاري الشحن',
            self::Completed => 'مكتمل',
            self::Cancelled => 'ملغي',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'bg-sky-100 text-sky-800 ring-sky-200',
            self::Processing => 'bg-indigo-100 text-indigo-800 ring-indigo-200',
            self::Completed => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            self::Cancelled => 'bg-slate-200 text-slate-700 ring-slate-300',
        };
    }
}
