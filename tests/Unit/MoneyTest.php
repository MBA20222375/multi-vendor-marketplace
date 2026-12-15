<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_formats_amounts_with_two_decimals_and_the_currency(): void
    {
        $this->assertSame('1,250.00 ج.م', Money::format(1250));
        $this->assertSame('0.00 ج.م', Money::format(null));
        $this->assertSame('99.90 ج.م', Money::format('99.9'));
    }
}
