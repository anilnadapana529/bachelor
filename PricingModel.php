<?php

namespace Models;

class PricingModel
{
    public static function calculate($listing, $qty = 1)
    {
        $price = $listing["price"] * $qty;

        return [
            "price" => $listing["price"],
            "quantity" => $qty,
            "subtotal" => $price,
            "tax" => round($price * 0.05, 2),
            "delivery_fee" => $listing["delivery_fee"] ?? 0,
            "total" => $price + ($price * 0.05) + ($listing["delivery_fee"] ?? 0)
        ];
    }
}
