<?php

namespace App\Enums;

enum UserRole: string
{
    case Buyer = 'buyer';
    case Seller = 'seller';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Buyer => 'مشتري',
            self::Seller => 'بائع',
            self::Admin => 'مدير المنصة',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Buyer => 'account.orders',
            self::Seller => 'seller.dashboard',
            self::Admin => 'admin.dashboard',
        };
    }
}
