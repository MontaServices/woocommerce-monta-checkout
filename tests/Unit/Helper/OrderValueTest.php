<?php

namespace Tests\Unit\Helper;

use Codeception\Test\Unit;
use Monta\Helper\OrderValue;

class OrderValueTest extends Unit
{
    public function testReturnsDiscountedUnitPrice(): void
    {
        $cartItem = ['quantity' => 3, 'line_total' => 27.81, 'line_tax' => 2.50];

        $price = OrderValue::UnitPriceAfterCoupons($cartItem, false);

        $this->assertEqualsWithDelta(9.27, $price, 0.001);
    }

    public function testDivisionByZero(): void
    {
        $cartItem = ['quantity' => 0, 'line_total' => 27.81, 'line_tax' => 2.50];

        $price = OrderValue::UnitPriceAfterCoupons($cartItem, false);

        $this->assertEquals(0.0, $price);
    }

    public function testReturnsWithTax(): void
    {
        $cartItem = ['quantity' => 3, 'line_total' => 76.53, 'line_tax' => 6.90];

        $price = OrderValue::UnitPriceAfterCoupons($cartItem, true);

        $this->assertEqualsWithDelta(27.81, $price, 0.001);
    }

    public function testReturnsZeroForFullDiscount(): void
    {
        $cartItem = ['quantity' => 2, 'line_total' => 0.0, 'line_tax' => 0.0];

        $price = OrderValue::UnitPriceAfterCoupons($cartItem, true);

        $this->assertEquals(0.0, $price);
    }
}
