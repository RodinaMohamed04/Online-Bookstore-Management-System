<?php
// Christmas discount: 10% off when the cart has 3 or more items
const CHRISTMAS_DISCOUNT_RATE = 0.10;
const CHRISTMAS_DISCOUNT_MIN_ITEMS = 3;

function getCartDiscount($subtotal, $total_items) {
    $eligible = $total_items >= CHRISTMAS_DISCOUNT_MIN_ITEMS;
    $discount = $eligible ? round($subtotal * CHRISTMAS_DISCOUNT_RATE, 2) : 0.00;

    return [
        "eligible" => $eligible,
        "discount" => $discount,
        "total"    => round($subtotal - $discount, 2),
    ];
}
?>