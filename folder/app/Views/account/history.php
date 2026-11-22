<h1 class="h4 mb-3">Purchase history</h1>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Date</th><th>Order</th><th>Plan</th><th>Type</th><th class="text-end">Amount</th><th>Status</th><th>Invoice</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td><?= e(fdate($o['created_at'])) ?></td><td class="small"><?= e($o['order_no']) ?></td><td><?= e($o['plan_name']) ?></td>
      <td><?= e(ucfirst($o['type'])) ?></td><td class="text-end"><?= e(money($o['amount'])) ?></td><td><?= status_badge($o['status']) ?></td>
      <td><?php if ($o['invoice_id']): ?><a href="<?= e(url('/account/invoices/' . $o['invoice_id'])) ?>"><?= e($o['invoice_no']) ?></a><?php else: ?>—<?php endif; ?></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$orders): ?><tr><td colspan="7" class="text-center text-muted py-4">No purchases yet.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<div class="mt-3"><?php App\Core\View::partial('pagination', ['pg' => $pg]); ?></div>
