<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\Database as DB;
use App\Gateways\CashfreeGateway;

final class SettingsService
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            foreach (DB::all('SELECT setting_key, setting_value FROM settings') as $r) { self::$cache[$r['setting_key']] = $r['setting_value']; }
        }
        return self::$cache;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $v = self::all()[$key] ?? null;
        return ($v === null || $v === '') ? $default : $v;
    }

    public static function set(string $key, ?string $value): void
    {
        DB::run('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$key, $value]);
        self::$cache = null;
    }

    public static function setMany(array $pairs): void
    {
        DB::transaction(function () use ($pairs) { foreach ($pairs as $k => $v) { self::set($k, (string) $v); } });
    }

    public static function bool(string $key, bool $default = false): bool { return self::get($key, $default ? '1' : '0') === '1'; }
    public static function graceDays(): int { return max(0, (int) self::get('grace_days', '15')); }

    public static function taxEnabled(): bool { return self::bool('tax_enabled', true); }
    public static function taxRate(): float { return (float) self::get('tax_rate', '18'); }
    public static function taxMode(): string { return self::get('tax_mode', 'exclusive') === 'inclusive' ? 'inclusive' : 'exclusive'; }

    /** Names of enabled gateways that are actually usable in this release. */
    public static function enabledGateways(): array
    {
        $g = [];
        if (self::bool('cashfree_enabled', true) && (new CashfreeGateway())->isConfigured()) { $g[] = 'cashfree'; }
        if (self::bool('paypal_enabled', false)) { $g[] = 'paypal'; } // adapter is a stub in Phase 1
        return $g;
    }
}
