<?php

return [
    /*
    |--------------------------------------------------------------------------
    | GST Rate
    |--------------------------------------------------------------------------
    |
    | GST is DISABLED for now (future reserved). The frontend (checkout view,
    | cart totals, order messages) has been cleaned up so customers never see
    | any GST line. Backend calculations in CheckoutController and CartController
    | are commented out with `$tax = 0` / `$gst = 0` hardcoded — so even if this
    | value is changed, GST will NOT be added until those lines are un-commented.
    |
    | To re-enable GST in future:
    |   1. Set gst_rate below (e.g. 0.17 for 17%)
    |   2. Un-comment the tax calculation lines in:
    |        - CheckoutController::checkout()
    |        - CheckoutController::process()
    |        - CartController::buy()
    |        - CartController::getCartItems()
    |   3. Un-comment the GST line in resources/views/checkout.blade.php
    |
    */
    'gst_rate' => 0,
];