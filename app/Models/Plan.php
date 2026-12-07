<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database as DB;

final class Plan
{
    public static function find(int $id): ?array { return DB::one('SELECT * FROM plans WHERE id = ?', [$id]); }
    public static function active(): array { return DB::all("SELECT * FROM plans WHERE status='active' ORDER BY price ASC, id ASC"); }

    private static function where(string $q, string $status): array
    {
        $w = ['1=1']; $p = [];
        if ($q !== '') { $w[] = 'name LIKE ?'; $p[] = '%' . addcslashes($q, '%_\\') . '%'; }
        if (in_array($status, ['active', 'inactive'], true)) { $w[] = 'status = ?'; $p[] = $status; }
        return [implode(' AND ', $w), $p];
    }
    public static function count(string $q, string $status): int
    {
        [$w, $p] = self::where($q, $status);
        return (int) DB::value("SELECT COUNT(*) FROM plans WHERE $w", $p);
    }
    public static function search(string $q, string $status, int $limit, int $offset): array
    {
        [$w, $p] = self::where($q, $status);
        return DB::all("SELECT p.*, (SELECT COUNT(*) FROM orders o WHERE o.plan_id = p.id) AS order_count FROM plans p WHERE $w ORDER BY p.id DESC LIMIT ? OFFSET ?", [...$p, $limit, $offset]);
    }

    public static function create(array $d): int
    {
        return DB::insert('INSERT INTO plans (name, description, features, price, duration_value, duration_unit, status) VALUES (?,?,?,?,?,?,?)',
            [$d['name'], $d['description'] ?: null, $d['features'] ?: null, $d['price'], $d['duration_value'], $d['duration_unit'], $d['status']]);
    }
    public static function update(int $id, array $d): void
    {
        DB::run('UPDATE plans SET name=?, description=?, features=?, price=?, duration_value=?, duration_unit=?, status=? WHERE id=?',
            [$d['name'], $d['description'] ?: null, $d['features'] ?: null, $d['price'], $d['duration_value'], $d['duration_unit'], $d['status'], $id]);
    }
    public static function setStatus(int $id, string $status): void { DB::run('UPDATE plans SET status=? WHERE id=?', [$status, $id]); }

    public static function hasPurchases(int $id): bool
    {
        return (int) DB::value('SELECT (SELECT COUNT(*) FROM orders WHERE plan_id=?) + (SELECT COUNT(*) FROM subscriptions WHERE plan_id=?)', [$id, $id]) > 0;
    }
    public static function delete(int $id): void { DB::run('DELETE FROM plans WHERE id=?', [$id]); }

    public static function featureList(?string $features): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $features) ?: [])));
    }
}
