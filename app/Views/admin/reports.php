<h1 class="h4 mb-3">Revenue report</h1>
<form class="row g-2 mb-3" method="get">
  <div class="col-6 col-md-3"><label class="form-label small mb-0" for="from">From</label><input type="date" id="from" name="from" value="<?= e($from) ?>" class="form-control"></div>
  <div class="col-6 col-md-3"><label class="form-label small mb-0" for="to">To</label><input type="date" id="to" name="to" value="<?= e($to) ?>" class="form-control"></div>
  <div class="col-auto d-flex align-items-end gap-2"><button class="btn btn-primary">Apply</button><a class="btn btn-outline-secondary" href="<?= e(url('/admin/reports') . '?' . http_build_query(['from' => $from, 'to' => $to, 'export' => 'csv'])) ?>">Export CSV</a></div>
</form>
<div class="row g-3 mb-3">
  <?php foreach ([['Subtotal', $tot['subtotal']], ['GST collected', $tot['tax']], ['Total', $tot['total']]] as [$l, $v]): ?>
  <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="small text-muted"><?= e($l) ?></div><div class="h4 mb-0"><?= e(money($v)) ?></div></div></div></div>
  <?php endforeach; ?>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-sm align-middle mb-0">
  <thead class="table-light"><tr><th>Date</th><th>Order</th><th>Invoice</th><th>Customer</th><th>Plan</th><th class="text-end">Subtotal</th><th class="text-end">Tax</th><th class="text-end">Total</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr><td><?= e(fdate($r['created_at'])) ?></td><td class="small"><?= e($r['order_no']) ?></td><td class="small"><?= e($r['invoice_no']) ?></td><td><?= e($r['user_name']) ?></td><td><?= e($r['plan_name']) ?></td><td class="text-end"><?= e(money($r['subtotal'])) ?></td><td class="text-end"><?= e(money($r['tax_amount'])) ?></td><td class="text-end"><?= e(money($r['amount'])) ?></td></tr><?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="8" class="text-center text-muted py-4">No paid orders in this range.</td></tr><?php endif; ?>
  </tbody></table></div></div>
