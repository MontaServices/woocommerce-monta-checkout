<?php

namespace Monta\Helper;

class CouponHelper
{
    public static function hasFreeShippingCoupon() : bool
    {
        global $woocommerce;
        if ($woocommerce->cart->get_applied_coupons()) {
            foreach ($woocommerce->cart->get_applied_coupons() as $coupon) {
                $getDetails = (new \WC_Coupon($coupon));

                if ($getDetails->get_free_shipping()) {
                    return true;
                }
            }
        }

        return false;
    }
}
