<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\{Controller, Database as DB};
use App\Models\{Order, Subscription};
use App\Services\TaxService;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $rev = Order::totalRevenue();
        $monthStart = date('Y-m-01 00:00:00');
        $nextMonthStart = date('Y-m-01 00:00:00', strtotime('first day of next month'));
        $refundsThisMonth = (int) DB::value(
            "SELECT COUNT(DISTINCT order_id) FROM payments WHERE status='refunded' AND refunded_at >= ? AND refunded_at < ?",
            [$monthStart, $nextMonthStart]
        );
        $renewals = Subscription::expiringSoon(30);
        $renewalsByDay = [];
        foreach ($renewals as &$renewal) {
            $renewal['estimated_amount'] = TaxService::forPlan(['price' => $renewal['price']], $renewal['state_code'])['amount'];
            $date = $renewal['end_date'];
            $renewalsByDay[$date] ??= ['count' => 0, 'amount' => 0.0];
            $renewalsByDay[$date]['count']++;
            $renewalsByDay[$date]['amount'] += (float) $renewal['estimated_amount'];
        }
        unset($renewal);

        $chartDays = [];
        $today = new \DateTimeImmutable('today');
        $maxRenewalAmount = max(array_column($renewalsByDay, 'amount') ?: [0]);
        for ($i = 0; $i < 30; $i++) {
            $date = $today->modify("+{$i} days");
            $key = $date->format('Y-m-d');
            $day = $renewalsByDay[$key] ?? ['count' => 0, 'amount' => 0.0];
            $day['date'] = $key;
            $day['label'] = $date->format('j');
            $day['showLabel'] = $i % 5 === 0;
            $day['height'] = $maxRenewalAmount > 0 ? (int) round($day['amount'] / $maxRenewalAmount * 100) : 0;
            $chartDays[] = $day;
        }
        $upcomingRenewals = array_slice($renewals, 0, 5);
        $renewalsIn7Days = array_filter($renewals, static fn(array $renewal): bool => $renewal['end_date'] <= $today->modify('+7 days')->format('Y-m-d'));
        $renewalsAmountIn7Days = array_sum(array_map(static fn(array $renewal): float => (float) $renewal['estimated_amount'], $renewalsIn7Days));

        $this->view('admin/dashboard', [
            'title' => 'Dashboard', 'nav' => 'dashboard', 'rev' => $rev,
            'refundsThisMonth' => $refundsThisMonth,
            'customers' => (int) DB::value("SELECT COUNT(*) FROM users WHERE role='user'"),
            'expiring' => Subscription::expiringSoon(7),
            'renewals' => $renewals, 'chartDays' => $chartDays, 'upcomingRenewals' => $upcomingRenewals,
            'renewalsIn7Days' => count($renewalsIn7Days), 'renewalsAmountIn7Days' => $renewalsAmountIn7Days,
            'renewalTotal' => array_sum(array_map(static fn(array $renewal): float => (float) $renewal['estimated_amount'], $renewals)),
            'recent' => Order::adminList([], 5, 0),
        ], 'admin');
    }
}
