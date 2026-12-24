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
}
