<?php
declare(strict_types=1);
namespace App\Services;

final class CouponService
{
    /** Return the discount in rupees, capped so at least one rupee remains payable on plans priced at ₹1 or more. */
    public static function discount(string|float|int $price, array $coupon): string
    {
        $pricePaise = TaxService::paise($price);
        $maxDiscount = max(0, $pricePaise - 100);
        if ($coupon['discount_type'] === 'percentage') {
            $basisPoints = (int) round((float) $coupon['discount_value'] * 100);
            $discountPaise = intdiv($pricePaise * $basisPoints + 5000, 10000);
        } elseif ($coupon['discount_type'] === 'fixed') {
            $discountPaise = TaxService::paise($coupon['discount_value']);
        } else {
            return '0.00';
        }
        return TaxService::rupees(min($discountPaise, $maxDiscount));
    }

    public static function priceAfterDiscount(string|float|int $price, string|float|int $discount): string
    {
        $pricePaise = TaxService::paise($price);
        $minimumPayable = min(100, max(1, $pricePaise));
        return TaxService::rupees(max($minimumPayable, $pricePaise - TaxService::paise($discount)));
    }
}
