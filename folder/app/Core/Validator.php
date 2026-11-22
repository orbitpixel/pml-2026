<?php
declare(strict_types=1);
namespace App\Core;

final class Validator
{
    public const GSTIN_REGEX = '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/';

    public static function email(string $v): bool { return strlen($v) <= 150 && filter_var($v, FILTER_VALIDATE_EMAIL) !== false; }
    public static function phone(string $v): bool { return (bool) preg_match('/^[0-9]{10,15}$/', $v); }
    public static function password(string $v): ?string
    {
        if (strlen($v) < 8) { return 'Password must be at least 8 characters.'; }
        if (strlen($v) > 72) { return 'Password must be at most 72 characters.'; }
        if (!preg_match('/[A-Za-z]/', $v) || !preg_match('/[0-9]/', $v)) { return 'Password must contain letters and numbers.'; }
        return null;
    }
    public static function money(string $v): bool { return (bool) preg_match('/^\d{1,8}(\.\d{1,2})?$/', $v) && (float) $v > 0; }

    /** Returns an error string or null. $stateCode is the state the GSTIN must belong to. */
    public static function gstin(string $v, ?string $stateCode): ?string
    {
        if (!preg_match(self::GSTIN_REGEX, $v)) { return 'GSTIN format is invalid (15 characters, e.g. 27ABCDE1234F1Z5).'; }
        if ($stateCode !== null && $stateCode !== '' && substr($v, 0, 2) !== $stateCode) {
            return 'The first two digits of the GSTIN must match the selected state code (' . $stateCode . ').';
        }
        return null;
    }
}
