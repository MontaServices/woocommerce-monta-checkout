<?php

namespace Monta\Helper;

class CartHelper
{
    public static function reachesMinimum(float $minimum) : bool
    {
        if (WC()->cart->get_cart_contents_total() >= $minimum) {
            return true;
        }

        return false;
    }
}

