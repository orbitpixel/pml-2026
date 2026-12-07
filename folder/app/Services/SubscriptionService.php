<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\Database as DB;
use DateTimeImmutable as D;

final class SubscriptionService
{
    /** Add months/years/days without month-end overflow (31 Jan + 1 month = 28/29 Feb). */
    public static function addDuration(D $from, int $value, string $unit): D
    {
        if ($unit === 'day') { return $from->modify("+{$value} days"); }
        $months = $unit === 'year' ? $value * 12 : $value;
        $day = (int) $from->format('j');
        $first = $from->modify('first day of this month')->modify("+{$months} months");
        return $first->setDate((int) $first->format('Y'), (int) $first->format('n'), min($day, (int) $first->format('t')));
    }

    /** Status derived purely from dates (so logic is right even if cron has not run yet). */
    public static function effectiveStatus(array $sub, D $today): string
    {
        if ($sub['status'] === 'cancelled') { return 'cancelled'; }
        $end = new D($sub['end_date']); $grace = new D($sub['grace_end_date']);
        return $today <= $end ? 'active' : ($today <= $grace ? 'grace' : 'expired');
    }

    /**
     * New purchase: $sub = null. Renewal: pass the current subscription row.
     * Active/grace extends from the old end date; expired restarts from today.
     * @return array{start_date:string,end_date:string,grace_end_date:string}
     */
    public static function computeDates(?array $sub, int $durValue, string $durUnit, D $today, int $graceDays): array
    {
        if ($sub === null || self::effectiveStatus($sub, $today) === 'expired') {
            $start = $today; $end = self::addDuration($today, $durValue, $durUnit);
        } else {
            $start = new D($sub['start_date']); $end = self::addDuration(new D($sub['end_date']), $durValue, $durUnit);
        }
        return [
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'grace_end_date' => $end->modify("+{$graceDays} days")->format('Y-m-d'),
        ];
    }

    /** FR-REN-01 / FR-REN-06. @return array{allowed:bool,reason:?string} */
    public static function renewalState(array $sub, ?D $today = null): array
    {
        $today ??= new D('today');
        $eff = self::effectiveStatus($sub, $today);
        if ($eff === 'cancelled') { return ['allowed' => false, 'reason' => null]; }
        if ($eff === 'active') {
            $daysLeft = (int) $today->diff(new D($sub['end_date']))->format('%r%a');
            if ($daysLeft > 30) { return ['allowed' => false, 'reason' => null]; }
        }
        if (($sub['plan_status'] ?? 'active') !== 'active') {
            return ['allowed' => false, 'reason' => 'This plan is no longer available. Please contact support or choose another plan.'];
        }
        return ['allowed' => true, 'reason' => null];
    }

    public static function daysLeft(array $sub, ?D $today = null): int
    {
        $today ??= new D('today');
        return (int) $today->diff(new D($sub['end_date']))->format('%r%a');
    }

    /** FR-CRON-01 (+ status notices). Returns counts. */
    public static function runStatusUpdates(?D $today = null): array
    {
        $t = ($today ?? new D('today'))->format('Y-m-d');
        $toGrace = DB::all("SELECT id FROM subscriptions WHERE status='active' AND end_date < ?", [$t]);
        $toExpire = DB::all("SELECT id FROM subscriptions WHERE status IN ('active','grace') AND grace_end_date < ?", [$t]);
        $expireIds = array_column($toExpire, 'id');
        foreach ($toGrace as $r) {
            if (in_array($r['id'], $expireIds, true)) { continue; } // jumped straight past grace (cron was down)
            DB::run("UPDATE subscriptions SET status='grace' WHERE id=? AND status='active'", [$r['id']]);
            NotificationService::graceStarted((int) $r['id']);
        }
        foreach ($expireIds as $id) {
            DB::run("UPDATE subscriptions SET status='expired' WHERE id=? AND status IN ('active','grace')", [$id]);
            NotificationService::expired((int) $id);
        }
        return ['grace' => count($toGrace) - count(array_intersect(array_column($toGrace, 'id'), $expireIds)), 'expired' => count($expireIds)];
    }

    /** FR-CRON-03 */
    public static function cancelStaleOrders(): int
    {
        $orders = DB::all("SELECT id FROM orders WHERE status='pending' AND created_at < (NOW() - INTERVAL 24 HOUR)");
        $cancelled = 0;
        foreach ($orders as $order) {
            $changed = DB::run(
                "UPDATE orders SET status='cancelled' WHERE id=? AND status='pending' AND created_at < (NOW() - INTERVAL 24 HOUR)",
                [$order['id']]
            )->rowCount();
            if ($changed > 0) {
                $cancelled++;
                NotificationService::orderStatusChanged((int) $order['id'], 'pending', 'cancelled');
            }
        }
        return $cancelled;
    }

    /** Does the user currently have access via this subscription? (active or grace) */
    public static function hasAccess(array $sub, ?D $today = null): bool
    {
        return in_array(self::effectiveStatus($sub, $today ?? new D('today')), ['active', 'grace'], true);
    }

    public static function userHasAccessToPlan(int $userId, int $planId): bool
    {
        foreach (DB::all("SELECT * FROM subscriptions WHERE user_id=? AND plan_id=? AND status IN ('active','grace')", [$userId, $planId]) as $s) {
            if (self::hasAccess($s)) { return true; }
        }
        return false;
    }
}
