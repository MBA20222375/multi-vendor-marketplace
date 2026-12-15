<?php

namespace App\Enums;

enum SellerOrderStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'جديد',
            self::Accepted => 'تم القبول',
            self::Shipped => 'تم الشحن',
            self::Delivered => 'تم التسليم',
            self::Cancelled => 'ملغي',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800 ring-amber-200',
            self::Accepted => 'bg-sky-100 text-sky-800 ring-sky-200',
            self::Shipped => 'bg-indigo-100 text-indigo-800 ring-indigo-200',
            self::Delivered => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            self::Cancelled => 'bg-rose-100 text-rose-800 ring-rose-200',
        };
    }

    /**
     * Allowed transitions for a seller moving an order along.
     *
     * @return array<int, self>
     */
    public function nextStatuses(): array
    {
        return match ($this) {
            self::Pending => [self::Accepted, self::Cancelled],
            self::Accepted => [self::Shipped, self::Cancelled],
            self::Shipped => [self::Delivered],
            self::Delivered, self::Cancelled => [],
        };
    }

    public function canMoveTo(self $status): bool
    {
        return in_array($status, $this->nextStatuses(), true);
    }
}
