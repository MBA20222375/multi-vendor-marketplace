<?php

namespace Tests\Unit;

use App\Enums\SellerOrderStatus;
use PHPUnit\Framework\TestCase;

class SellerOrderStatusTest extends TestCase
{
    public function test_a_new_order_can_be_accepted_or_cancelled(): void
    {
        $next = SellerOrderStatus::Pending->nextStatuses();

        $this->assertContains(SellerOrderStatus::Accepted, $next);
        $this->assertContains(SellerOrderStatus::Cancelled, $next);
        $this->assertNotContains(SellerOrderStatus::Delivered, $next);
    }

    public function test_a_delivered_order_is_final(): void
    {
        $this->assertTrue(SellerOrderStatus::Shipped->canMoveTo(SellerOrderStatus::Delivered));
        $this->assertFalse(SellerOrderStatus::Delivered->canMoveTo(SellerOrderStatus::Cancelled));
        $this->assertSame([], SellerOrderStatus::Cancelled->nextStatuses());
    }
}
