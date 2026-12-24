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

    /** Get Cart subtotal (incl. tax)
    * @return float
    */
    public static function cartSubtotal()
    {
        // cart subtotal (excl.)
        return WC()->cart->get_subtotal()
            // plus cart taxes
            + WC()->cart->get_subtotal_tax();
    }
}
