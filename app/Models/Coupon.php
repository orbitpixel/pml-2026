<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database as DB;

final class Coupon
{
    public static function all(): array
    {
        return DB::all('SELECT * FROM coupons ORDER BY created_at DESC, id DESC');
    }

    public static function findActive(string $code): ?array
    {
        return DB::one("SELECT * FROM coupons WHERE code=? AND status='active'", [strtoupper(trim($code))]);
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM coupons WHERE id=?', [$id]);
    }

    public static function exists(string $code): bool
    {
        return DB::value('SELECT id FROM coupons WHERE code=?', [strtoupper(trim($code))]) !== null;
    }

    public static function create(string $code, string $type, string $value): int
    {
        return DB::insert('INSERT IGNORE INTO coupons (code, discount_type, discount_value) VALUES (?,?,?)', [$code, $type, $value]);
    }

    public static function setStatus(int $id, string $status): void
    {
        DB::run('UPDATE coupons SET status=? WHERE id=?', [$status, $id]);
    }

    public static function delete(int $id): bool
    {
        return DB::run('DELETE FROM coupons WHERE id=?', [$id])->rowCount() === 1;
    }
}
