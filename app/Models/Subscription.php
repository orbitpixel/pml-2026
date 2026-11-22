<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database as DB;

final class Subscription
{
    public static function find(int $id): ?array { return DB::one('SELECT * FROM subscriptions WHERE id=?', [$id]); }

    /** Ownership-scoped lookup (prevents IDOR). */
    public static function findForUser(int $id, int $userId): ?array
    {
        return DB::one('SELECT s.*, p.name AS plan_name, p.status AS plan_status, p.duration_value, p.duration_unit, p.price
                        FROM subscriptions s JOIN plans p ON p.id = s.plan_id WHERE s.id=? AND s.user_id=?', [$id, $userId]);
    }

    public static function forUser(int $userId): array
    {
        return DB::all('SELECT s.*, p.name AS plan_name, p.status AS plan_status, p.duration_value, p.duration_unit, p.price
                        FROM subscriptions s JOIN plans p ON p.id = s.plan_id WHERE s.user_id=? ORDER BY s.end_date DESC, s.id DESC', [$userId]);
    }

    public static function forAdminUser(int $userId): array { return self::forUser($userId); }

    public static function cancel(int $id, string $note): void
    {
        DB::run("UPDATE subscriptions SET status='cancelled', cancel_note=? WHERE id=? AND status IN ('active','grace')", [$note, $id]);
    }

    public static function countActive(): int { return (int) DB::value("SELECT COUNT(*) FROM subscriptions WHERE status IN ('active','grace')"); }

    public static function expiringSoon(int $days = 7): array
    {
        return DB::all("SELECT s.id, s.end_date, u.name, u.email, u.state_code, p.name AS plan_name, p.price FROM subscriptions s
                        JOIN users u ON u.id=s.user_id JOIN plans p ON p.id=s.plan_id
                        WHERE s.status='active' AND s.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY) ORDER BY s.end_date", [$days]);
    }
}
