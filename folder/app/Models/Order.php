<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database as DB;

final class Order
{
    public static function findByNoForUser(string $no, int $userId): ?array
    {
        return DB::one('SELECT o.*, p.name AS plan_name FROM orders o JOIN plans p ON p.id=o.plan_id WHERE o.order_no=? AND o.user_id=?', [$no, $userId]);
    }

    public static function findByNo(string $no): ?array
    {
        return DB::one('SELECT o.*, p.name AS plan_name FROM orders o JOIN plans p ON p.id=o.plan_id WHERE o.order_no=?', [$no]);
    }

    public static function adminFindByNo(string $no): ?array
    {
        return DB::one('SELECT o.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone, p.name AS plan_name,
                               i.id AS invoice_id, i.invoice_no
                        FROM orders o
                        JOIN users u ON u.id=o.user_id
                        JOIN plans p ON p.id=o.plan_id
                        LEFT JOIN invoices i ON i.order_id=o.id
                        WHERE o.order_no=?', [$no]);
    }

    public static function paymentsForOrder(int $orderId): array
    {
        return DB::all('SELECT id, gateway, gateway_txn_id, amount, status, created_at
                        FROM payments WHERE order_id=? ORDER BY id DESC', [$orderId]);
    }

    public static function countForUser(int $userId): int { return (int) DB::value('SELECT COUNT(*) FROM orders WHERE user_id=?', [$userId]); }

    /** Purchase history rows with invoice id (only for paid orders). */
    public static function historyForUser(int $userId, int $limit, int $offset): array
    {
        return DB::all('SELECT o.id, o.order_no, o.type, o.amount, o.status, o.gateway, o.created_at, p.name AS plan_name, i.id AS invoice_id, i.invoice_no
                        FROM orders o JOIN plans p ON p.id=o.plan_id LEFT JOIN invoices i ON i.order_id=o.id
                        WHERE o.user_id=? ORDER BY o.id DESC LIMIT ? OFFSET ?', [$userId, $limit, $offset]);
    }

    private static function where(array $f): array
    {
        $w = ['1=1']; $p = [];
        if (!empty($f['status']) && in_array($f['status'], ['pending', 'paid', 'failed', 'cancelled', 'refunded'], true)) { $w[] = 'o.status=?'; $p[] = $f['status']; }
        if (!empty($f['plan_id'])) { $w[] = 'o.plan_id=?'; $p[] = (int) $f['plan_id']; }
        if (!empty($f['from']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $f['from'])) { $w[] = 'o.created_at >= ?'; $p[] = $f['from'] . ' 00:00:00'; }
        if (!empty($f['to']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $f['to'])) { $w[] = 'o.created_at <= ?'; $p[] = $f['to'] . ' 23:59:59'; }
        return [implode(' AND ', $w), $p];
    }

    public static function adminCount(array $f): int
    {
        [$w, $p] = self::where($f);
        return (int) DB::value("SELECT COUNT(*) FROM orders o WHERE $w", $p);
    }

    public static function adminList(array $f, int $limit, int $offset): array
    {
        [$w, $p] = self::where($f);
        return DB::all("SELECT o.*, u.name AS user_name, u.email AS user_email, p.name AS plan_name
                        FROM orders o JOIN users u ON u.id=o.user_id JOIN plans p ON p.id=o.plan_id
                        WHERE $w ORDER BY o.id DESC LIMIT ? OFFSET ?", [...$p, $limit, $offset]);
    }

    /** Paid orders in a date range (by order date) for reports. */
    public static function revenueRows(string $from, string $to): array
    {
        return DB::all("SELECT o.order_no, o.created_at, o.type, o.subtotal, o.tax_amount, o.amount, o.place_of_supply, o.gst_type,
                               u.name AS user_name, p.name AS plan_name, i.invoice_no
                        FROM orders o JOIN users u ON u.id=o.user_id JOIN plans p ON p.id=o.plan_id LEFT JOIN invoices i ON i.order_id=o.id
                        WHERE o.status='paid' AND o.created_at BETWEEN ? AND ? ORDER BY o.created_at", [$from . ' 00:00:00', $to . ' 23:59:59']);
    }

    public static function totalRevenue(): array
    {
        return DB::one("SELECT COALESCE(SUM(amount),0) AS total, COALESCE(SUM(subtotal),0) AS subtotal, COALESCE(SUM(tax_amount),0) AS tax FROM orders WHERE status='paid'") ?? [];
    }
}
