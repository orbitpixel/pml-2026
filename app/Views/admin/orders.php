<h1 class="h4 mb-3">Orders</h1>
<form class="row g-2 mb-3" method="get">
  <div class="col-6 col-md-2"><select name="status" class="form-select" aria-label="Status"><option value="">All statuses</option><?php foreach (['pending', 'paid', 'failed', 'cancelled', 'refunded'] as $s): ?><option value="<?= $s ?>" <?= $f['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
  <div class="col-6 col-md-3"><select name="plan_id" class="form-select" aria-label="Plan"><option value="">All plans</option><?php foreach ($plans as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (string) $f['plan_id'] === (string) $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select></div>
  <div class="col-6 col-md-2"><input type="date" name="from" value="<?= e($f['from']) ?>" class="form-control" aria-label="From date"></div>
  <div class="col-6 col-md-2"><input type="date" name="to" value="<?= e($f['to']) ?>" class="form-control" aria-label="To date"></div>
  <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Order</th><th>Date</th><th>Customer</th><th>Plan</th><th>Type</th><th class="text-end">Subtotal</th><th class="text-end">Tax</th><th class="text-end">Total</th><th>Status</th><th>Details</th></tr></thead><tbody>
  <?php foreach ($orders as $o): $snapshot = json_decode((string) ($o['snapshot'] ?? ''), true); $customer = is_array($snapshot) && is_array($snapshot['customer'] ?? null) ? $snapshot['customer'] : []; ?>
    <tr><td class="small"><?= e($o['order_no']) ?></td><td><?= e(fdate($o['created_at'])) ?></td><td><?= e($o['user_name']) ?><div class="small text-muted"><?= e($o['user_email']) ?></div>
      <?php if (!empty($customer['domain_name'])): ?><div class="small">Domain: <?= e($customer['domain_name']) ?></div><?php endif; ?>
      <?php if (!empty($customer['email']) && $customer['email'] !== $o['user_email']): ?><div class="small text-muted">Order email: <?= e($customer['email']) ?></div><?php endif; ?>
      <?php if (!empty($customer['phone'])): ?><div class="small text-muted">Order phone: <?= e($customer['phone']) ?></div><?php endif; ?>
    </td><td><?= e($o['plan_name']) ?></td><td><?= e(ucfirst($o['type'])) ?></td>
    <td class="text-end"><?= e(money($o['subtotal'])) ?></td><td class="text-end"><?= e(money($o['tax_amount'])) ?></td><td class="text-end"><?= e(money($o['amount'])) ?></td><td><?= status_badge($o['status']) ?></td>
    <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/admin/orders/' . rawurlencode($o['order_no']))) ?>">View details</a></td></tr>
  <?php endforeach; ?>
  <?php if (!$orders): ?><tr><td colspan="10" class="text-center text-muted py-4">No orders found.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<div class="mt-3"><?php App\Core\View::partial('pagination', ['pg' => $pg]); ?></div>
