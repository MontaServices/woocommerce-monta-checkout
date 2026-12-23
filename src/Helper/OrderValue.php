<?php
namespace Monta\Helper;

class OrderValue
{
    public static function UnitPriceAfterCoupons(array $cartItem, bool $includeTax) : float
    {
        if ($cartItem['quantity'] <= 0) { return 0.0; }
        $total = $cartItem['line_total'];

        // Check if prices are with or without tax.
        if($includeTax == true) {
            $total += $cartItem['line_tax'];
        }

        return $total / $cartItem['quantity'];
    }
}
