<?php

namespace Monta\Helper;

class ProductHelper
{
    public static function getProductFromCart(int $variationId, int $productId)
    {
        if (!empty($variationId)) {
            return wc_get_product($variationId);
        } else {
            return wc_get_product($productId);
        }
    }

    public static function containsOnlyVirtualProducts($items) : bool
    {
        $hasDigitalProducts = false;
        
        foreach($items as $cart_item)
        {
            if ($cart_item['quantity']) {
                $product = ProductHelper::getProductFromCart($cart_item['variation_id'], $cart_item['product_id']);

                $virtual = $product->is_virtual();
                if ($virtual) {
                    $hasDigitalProducts = true;
                } else {
                    return false;
                }
            }
        }

        return $hasDigitalProducts;
    }
}
