<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0"><?= e($u['name']) ?> <?= status_badge($u['status']) ?></h1>
  <form method="post" action="<?= e(url('/admin/customers/' . $u['id'] . '/status')) ?>"><?= csrf_field() ?>
    <input type="hidden" name="status" value="<?= $u['status'] === 'active' ? 'blocked' : 'active' ?>">
    <button class="btn btn-sm <?= $u['status'] === 'active' ? 'btn-outline-danger' : 'btn-outline-success' ?>"><?= $u['status'] === 'active' ? 'Block customer' : 'Unblock customer' ?></button>
  </form>
</div>
<div class="card shadow-sm mb-3"><div class="card-body"><dl class="row mb-0 small">
  <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= e($u['email']) ?></dd>
  <dt class="col-sm-3">Phone</dt><dd class="col-sm-9"><?= e($u['phone']) ?></dd>
  <dt class="col-sm-3">Address</dt><dd class="col-sm-9"><?= e(implode(', ', array_filter([$u['address'], $u['city'], $state['name'] ?? null, $u['postal_code']]))) ?: '—' ?></dd>
  <dt class="col-sm-3">GSTIN</dt><dd class="col-sm-9"><?= e($u['gst_no']) ?: '—' ?></dd>
  <dt class="col-sm-3">Joined</dt><dd class="col-sm-9"><?= e(fdate($u['created_at'])) ?></dd>
</dl></div></div>

<div class="card shadow-sm mb-4"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
  <div><h2 class="h6 mb-1">Customer password</h2><p class="small text-muted mb-0">Send a one-time password reset link to the customer’s email. Passwords are never displayed or sent by email.</p></div>
  <form method="post" action="<?= e(url('/admin/customers/' . $u['id'] . '/password-reset')) ?>" onsubmit="return confirm('Send a password reset link to this customer?')"><?= csrf_field() ?><button type="submit" class="btn btn-outline-primary" <?= $u['status'] !== 'active' ? 'disabled' : '' ?>>Send password reset link</button></form>
</div></div>

<h2 class="h5">Subscriptions</h2>
<div class="card shadow-sm mb-4"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead class="table-light"><tr><th>Plan</th><th>Start</th><th>End</th><th>Grace ends</th><th>Status</th><th>Cancel</th></tr></thead><tbody>
  <?php foreach ($subs as $s): ?>
    <tr><td><?= e($s['plan_name']) ?></td><td><?= e(fdate($s['start_date'])) ?></td><td><?= e(fdate($s['end_date'])) ?></td><td><?= e(fdate($s['grace_end_date'])) ?></td>
    <td><?= status_badge($s['status']) ?><?php if ($s['cancel_note']): ?><div class="small text-muted"><?= e($s['cancel_note']) ?></div><?php endif; ?></td>
    <td><?php if (in_array($s['status'], ['active', 'grace'], true)): ?>
      <form method="post" action="<?= e(url('/admin/subscriptions/' . $s['id'] . '/cancel')) ?>" class="d-flex gap-1" onsubmit="return confirm('Cancel this subscription?')"><?= csrf_field() ?>
        <input name="note" class="form-control form-control-sm" placeholder="Reason (required)" maxlength="255" required aria-label="Cancellation note"><button class="btn btn-sm btn-outline-danger">Cancel</button></form>
    <?php endif; ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$subs): ?><tr><td colspan="6" class="text-muted text-center py-3">No subscriptions.</td></tr><?php endif; ?>
  </tbody></table></div></div>

<h2 class="h5">Payments</h2>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-sm align-middle mb-0">
  <thead class="table-light"><tr><th>Date</th><th>Order</th><th>Gateway ref</th><th class="text-end">Amount</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($payments as $p): ?><tr><td><?= e(fdate($p['created_at'])) ?></td><td class="small"><?= e($p['order_no']) ?></td><td class="small"><?= e($p['gateway_txn_id']) ?></td><td class="text-end"><?= e(money($p['amount'])) ?></td><td><?= status_badge($p['status']) ?></td></tr><?php endforeach; ?>
  <?php if (!$payments): ?><tr><td colspan="5" class="text-muted text-center py-3">No payments.</td></tr><?php endif; ?>
  </tbody></table></div></div>
