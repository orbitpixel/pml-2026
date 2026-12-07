<?php
declare(strict_types=1);
namespace App\Services;

/**
 * GST calculation using integer paise to avoid float rounding drift.
 * Rounding is half-up to the nearest paisa.
 */
final class TaxService
{
    public static function paise(string|float|int $amount): int { return (int) round(((float) $amount) * 100); }
    public static function rupees(int $paise): string { return number_format($paise / 100, 2, '.', ''); }

    /**
     * @return array{subtotal:string,tax_amount:string,amount:string,gst_type:string,place_of_supply:?string,
     *               cgst_rate:string,cgst_amount:string,sgst_rate:string,sgst_amount:string,igst_rate:string,igst_amount:string}
     */
    public static function calculate(string|float $price, float $rate, string $mode, bool $enabled, ?string $businessState, ?string $customerState): array
    {
        $pricePaise = self::paise($price);
        $zero = '0.00';
        $out = [
            'subtotal' => self::rupees($pricePaise), 'tax_amount' => $zero, 'amount' => self::rupees($pricePaise),
            'gst_type' => 'none', 'place_of_supply' => $customerState ?: null,
            'cgst_rate' => $zero, 'cgst_amount' => $zero, 'sgst_rate' => $zero, 'sgst_amount' => $zero, 'igst_rate' => $zero, 'igst_amount' => $zero,
        ];
        if (!$enabled) { return $out; }                                             // FR-SET-05

        $bp = (int) round($rate * 100);                                              // rate in basis points (18% = 1800)
        if ($mode === 'inclusive') {                                                 // FR-SET-02
            $den = 10000 + $bp;
            $subPaise = intdiv($pricePaise * 20000 + $den, 2 * $den);                // round-half-up(price / (1+rate))
            $taxPaise = $pricePaise - $subPaise;
            $totalPaise = $pricePaise;
        } else {
            $subPaise = $pricePaise;
            $taxPaise = intdiv($pricePaise * $bp + 5000, 10000);                     // round-half-up(price * rate / 100)
            $totalPaise = $pricePaise + $taxPaise;
        }
        $out['subtotal'] = self::rupees($subPaise);
        $out['tax_amount'] = self::rupees($taxPaise);
        $out['amount'] = self::rupees($totalPaise);

        $intra = $businessState !== null && $businessState !== '' && $customerState === $businessState;   // FR-SET-06/07/08
        if ($intra) {
            $cgst = intdiv($taxPaise + 1, 2);                                        // round(tax/2); SGST gets the remainder
            $sgst = $taxPaise - $cgst;
            $half = number_format($rate / 2, 2, '.', '');
            $out['gst_type'] = 'cgst_sgst';
            $out['cgst_rate'] = $half; $out['cgst_amount'] = self::rupees($cgst);
            $out['sgst_rate'] = $half; $out['sgst_amount'] = self::rupees($sgst);
        } else {
            $out['gst_type'] = 'igst';
            $out['igst_rate'] = number_format($rate, 2, '.', ''); $out['igst_amount'] = self::rupees($taxPaise);
        }
        return $out;
    }

    /** Convenience: calculate using the current Settings. */
    public static function forPlan(array $plan, ?string $customerState): array
    {
        return self::calculate($plan['price'], SettingsService::taxRate(), SettingsService::taxMode(),
            SettingsService::taxEnabled(), SettingsService::get('business_state_code'), $customerState);
    }
}
