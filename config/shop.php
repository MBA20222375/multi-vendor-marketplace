<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Marketplace settings
    |--------------------------------------------------------------------------
    |
    | Shipping is charged once per seller, because each seller ships its own
    | part of the order. Commission is taken from each seller's subtotal.
    |
    */

    'shipping_per_store' => env('SHOP_SHIPPING_PER_STORE', 25),

    'default_commission_rate' => env('SHOP_DEFAULT_COMMISSION_RATE', 10),

    'currency' => 'ج.م',
];
