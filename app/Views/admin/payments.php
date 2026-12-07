<h1 class="h4 mb-3">Payments</h1>
<form class="row g-2 mb-3" method="get"><div class="col-6 col-md-3"><select name="status" class="form-select" aria-label="Status"><option value="">All statuses</option><?php foreach (['success', 'failed', 'pending', 'refunded'] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div><div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div></form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Date</th><th>Order</th><th>Customer</th><th>Gateway</th><th>Reference</th><th class="text-end">Amount</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($payments as $p): ?><tr><td><?= e(fdate($p['created_at'], 'd M Y H:i')) ?></td><td class="small"><?= e($p['order_no']) ?></td><td><?= e($p['user_name']) ?></td><td><?= e(ucfirst($p['gateway'])) ?></td><td class="small"><?= e($p['gateway_txn_id']) ?></td><td class="text-end"><?= e(money($p['amount'])) ?></td><td><?= status_badge($p['status']) ?></td></tr><?php endforeach; ?>
  <?php if (!$payments): ?><tr><td colspan="7" class="text-center text-muted py-4">No payments found.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<div class="mt-3"><?php App\Core\View::partial('pagination', ['pg' => $pg]); ?></div>
<p class="small text-muted mt-3">Refunds are issued from the Cashfree dashboard; they are not processed in this system.</p>
