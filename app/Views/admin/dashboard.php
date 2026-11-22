<header class="admin-page-heading">
  <div><h1>Subscription overview</h1><p><?= e(date('l, F j, Y')) ?></p></div>
  <a class="btn btn-primary" href="<?= e(url('/admin/plans/create')) ?>">Add plan</a>
</header>

<section class="admin-metrics" aria-label="Subscription overview metrics">
  <?php foreach ([
      ['Total revenue', money($rev['total'] ?? 0), 'Excl. GST ' . money($rev['subtotal'] ?? 0)],
      ['Total customers', (string) $customers, 'Registered accounts'],
      ['Refunds this month', (string) $refundsThisMonth, 'Refunds recorded this calendar month'],
      ['Renewing in 7 days', money($renewalsAmountIn7Days), $renewalsIn7Days . ' estimated charges'],
  ] as [$label, $value, $hint]): ?>
    <article class="admin-metric"><span><?= e($label) ?></span><strong><?= e($value) ?></strong><small><?= e($hint) ?></small></article>
  <?php endforeach; ?>
</section>

<section class="admin-panel renewal-panel">
  <div class="renewal-chart-panel">
    <div class="admin-panel-heading">
      <div><h2>Next 30 days</h2><p><?= count($renewals) ?> renewals, estimated total <?= e(money($renewalTotal)) ?> using current tax settings</p></div>
    </div>
    <div class="renewal-chart" role="img" aria-label="<?= count($renewals) ?> subscriptions renewing in the next 30 days, totalling <?= e(money($renewalTotal)) ?>">
      <?php foreach ($chartDays as $day): ?>
        <div class="renewal-chart-day">
          <div class="renewal-chart-track">
            <?php if ($day['count']): ?>
              <span class="renewal-chart-bar" style="height: <?= max(8, $day['height']) ?>%" title="<?= e(fdate($day['date'])) ?>: <?= (int) $day['count'] ?> renewals, <?= e(money($day['amount'])) ?>"></span>
            <?php endif; ?>
          </div>
          <span class="renewal-chart-label"><?= $day['showLabel'] ? e($day['label']) : '' ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="renewal-chart-caption">Bars show the estimated total due each day. Hover over a bar for the date and total.</p>
  </div>
  <aside class="upcoming-panel">
    <div class="admin-panel-heading"><div><h2>Up next</h2><p>The five nearest estimated charges</p></div></div>
    <?php foreach ($upcomingRenewals as $renewal): ?>
      <article class="upcoming-renewal">
        <div><strong><?= e($renewal['plan_name']) ?></strong><small><?= e($renewal['name']) ?> &middot; <?= e(fdate($renewal['end_date'])) ?></small></div>
        <strong><?= e(money($renewal['estimated_amount'])) ?></strong>
      </article>
    <?php endforeach; ?>
    <?php if (!$upcomingRenewals): ?><p class="admin-empty">No renewals scheduled in the next 30 days.</p><?php endif; ?>
  </aside>
</section>

<section class="admin-dashboard-lower">
  <article class="admin-panel dashboard-table-panel">
    <div class="admin-panel-heading"><div><h2>Expiring in 7 days</h2><p>Active subscriptions due for renewal</p></div><a href="<?= e(url('/admin/customers')) ?>">View customers</a></div>
    <div class="table-responsive"><table class="table align-middle mb-0">
      <thead><tr><th>Customer</th><th>Plan</th><th>Ends</th></tr></thead><tbody>
      <?php foreach ($expiring as $x): ?><tr><td><?= e($x['name']) ?><small class="d-block"><?= e($x['email']) ?></small></td><td><?= e($x['plan_name']) ?></td><td><?= e(fdate($x['end_date'])) ?></td></tr><?php endforeach; ?>
      <?php if (!$expiring): ?><tr><td colspan="3" class="text-center admin-empty">Nothing expiring soon.</td></tr><?php endif; ?>
      </tbody></table></div>
  </article>
  <article class="admin-panel dashboard-table-panel">
    <div class="admin-panel-heading"><div><h2>Recent orders</h2><p>Latest customer payments and checkouts</p></div><a href="<?= e(url('/admin/orders')) ?>">All orders</a></div>
    <div class="table-responsive"><table class="table align-middle mb-0">
      <thead><tr><th>Order</th><th>Customer</th><th class="text-end">Amount</th><th>Status</th></tr></thead><tbody>
      <?php foreach ($recent as $o): ?><tr><td class="small"><?= e($o['order_no']) ?></td><td><?= e($o['user_name']) ?></td><td class="text-end"><?= e(money($o['amount'])) ?></td><td><?= status_badge($o['status']) ?></td></tr><?php endforeach; ?>
      <?php if (!$recent): ?><tr><td colspan="4" class="text-center admin-empty">No orders yet.</td></tr><?php endif; ?>
      </tbody></table></div>
  </article>
</section>
