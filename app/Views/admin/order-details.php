<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
  <div>
    <a class="small" href="<?= e(url('/admin/orders')) ?>">&larr; Back to orders</a>
    <h1 class="h4 mt-2 mb-1">Order <?= e($order['order_no']) ?></h1>
    <div><?= status_badge($order['status']) ?> <span class="text-muted small"><?= e(fdate($order['created_at'], 'd M Y H:i')) ?></span></div>
  </div>
  <?php if ($order['invoice_id']): ?><a class="btn btn-outline-primary" href="<?= e(url('/admin/invoices/' . $order['invoice_id'])) ?>">View invoice <?= e($order['invoice_no']) ?></a><?php endif; ?>
</div>

<section class="card border-primary-subtle mb-4"><div class="card-body">
  <h2 class="h6 mb-2">Change order status</h2>
  <form method="post" action="<?= e(url('/admin/orders/' . rawurlencode($order['order_no']) . '/status')) ?>" class="d-flex flex-wrap align-items-end gap-2" onsubmit="return confirm('Confirm this order status change?')"><?= csrf_field() ?>
    <div><label class="form-label mb-1" for="order-status">New status</label><select class="form-select" id="order-status" name="status" required>
      <?php foreach (['pending' => 'Pending', 'on_hold' => 'On Hold (stored as Pending)', 'paid' => 'Paid — confirm funds received', 'cancelled' => 'Canceled', 'refunded' => 'Refunded — provider refund already issued'] as $value => $label): ?>
        <option value="<?= e($value) ?>" <?= $order['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select></div>
    <div id="refund-reference-field" <?= $order['status'] === 'refunded' ? '' : 'hidden' ?>><label class="form-label mb-1" for="refund-reference">Provider refund reference</label><input class="form-control" id="refund-reference" name="refund_reference" maxlength="100" pattern="[A-Za-z0-9._-]{1,100}" <?= $order['status'] === 'refunded' ? 'required' : '' ?>></div>
    <button class="btn btn-primary" type="submit">Update status</button>
  </form>
  <p class="small text-muted mt-2 mb-0">Status changes are available at any time. Changing to Pending or Canceled revokes active subscription access but preserves payment history and invoices. Mark Paid only after confirming funds have been received (or recollected). Issue refunds in the payment provider before recording Refunded; recording a refund sends the customer an email using the configured system email transport, cancels subscription access immediately, and automatically changes the order to Canceled after 12 hours.</p>
</div></section>
<script>
(() => {
  const status = document.getElementById('order-status');
  const refundField = document.getElementById('refund-reference-field');
  const refundReference = document.getElementById('refund-reference');
  const form = status?.form;
  const updateRefundField = () => {
    const needsReference = status.value === 'refunded';
    refundField.hidden = !needsReference;
    refundReference.required = needsReference;
    form.onsubmit = () => !needsReference || confirm('Confirm the refund has already been issued through the payment provider?');
  };
  status.addEventListener('change', updateRefundField);
  updateRefundField();
})();
</script>

<div class="row g-3 mb-4">
  <div class="col-lg-6">
    <section class="card h-100"><div class="card-body">
      <h2 class="h6 mb-3">Order information</h2>
      <dl class="row mb-0">
        <dt class="col-sm-5">Plan</dt><dd class="col-sm-7"><?= e($order['plan_name']) ?></dd>
        <dt class="col-sm-5">Order type</dt><dd class="col-sm-7"><?= e(ucfirst($order['type'])) ?></dd>
        <dt class="col-sm-5">Order number</dt><dd class="col-sm-7"><?= e($order['order_no']) ?></dd>
        <dt class="col-sm-5">Gateway</dt><dd class="col-sm-7"><?= e(ucfirst($order['gateway'])) ?></dd>
        <dt class="col-sm-5">Gateway order ID</dt><dd class="col-sm-7"><?= e($order['gateway_order_id'] ?: '—') ?></dd>
        <?php if (!empty($order['coupon_code'])): ?><dt class="col-sm-5">Coupon</dt><dd class="col-sm-7"><?= e($order['coupon_code']) ?> (<?= e(money($order['discount_amount'])) ?> off)</dd><?php endif; ?>
        <?php if ($order['subscription_id']): ?><dt class="col-sm-5">Subscription ID</dt><dd class="col-sm-7"><?= (int) $order['subscription_id'] ?></dd><?php endif; ?>
      </dl>
    </div></section>
  </div>
  <div class="col-lg-6">
    <section class="card h-100"><div class="card-body">
      <h2 class="h6 mb-3">Customer &amp; service details</h2>
      <dl class="row mb-0">
        <dt class="col-sm-4">Customer</dt><dd class="col-sm-8"><?= e($order['user_name']) ?></dd>
        <dt class="col-sm-4">Account email</dt><dd class="col-sm-8"><?= e($order['user_email']) ?></dd>
        <dt class="col-sm-4">Domain</dt><dd class="col-sm-8"><?= e($customer['domain_name'] ?? '—') ?></dd>
        <dt class="col-sm-4">Contact email</dt><dd class="col-sm-8"><?= e($customer['email'] ?? $order['user_email']) ?></dd>
        <dt class="col-sm-4">Contact number</dt><dd class="col-sm-8"><?= e($customer['phone'] ?? $order['user_phone'] ?? '—') ?></dd>
        <dt class="col-sm-4">Address</dt><dd class="col-sm-8"><?= nl2br(e($customer['address'] ?? '—'), false) ?></dd>
        <dt class="col-sm-4">Billing state</dt><dd class="col-sm-8"><?= e($customer['state_name'] ?? $order['place_of_supply'] ?? '—') ?></dd>
        <dt class="col-sm-4">Customer GSTIN</dt><dd class="col-sm-8"><?= e($customer['gst_no'] ?? '—') ?></dd>
      </dl>
    </div></section>
  </div>
</div>

<section class="card mb-4"><div class="card-body">
  <h2 class="h6 mb-3">Price breakdown</h2>
  <div class="table-responsive"><table class="table table-sm mb-0">
    <tbody>
      <?php if (!empty($order['coupon_code'])): ?>
        <tr><td>Plan price</td><td class="text-end"><?= e(money($snapshot['original_price'] ?? ((float) $order['subtotal'] + (float) $order['discount_amount']))) ?></td></tr>
        <tr><td>Coupon (<?= e($order['coupon_code']) ?>)</td><td class="text-end text-success">−<?= e(money($order['discount_amount'])) ?></td></tr>
      <?php endif; ?>
      <tr><th>Subtotal</th><td class="text-end"><?= e(money($order['subtotal'])) ?></td></tr>
      <?php if ($order['gst_type'] === 'cgst_sgst'): ?>
        <tr><td>CGST (<?= e(rtrim(rtrim($order['cgst_rate'], '0'), '.')) ?>%)</td><td class="text-end"><?= e(money($order['cgst_amount'])) ?></td></tr>
        <tr><td>SGST (<?= e(rtrim(rtrim($order['sgst_rate'], '0'), '.')) ?>%)</td><td class="text-end"><?= e(money($order['sgst_amount'])) ?></td></tr>
      <?php elseif ($order['gst_type'] === 'igst'): ?>
        <tr><td>IGST (<?= e(rtrim(rtrim($order['igst_rate'], '0'), '.')) ?>%)</td><td class="text-end"><?= e(money($order['igst_amount'])) ?></td></tr>
      <?php endif; ?>
      <tr><td>Total tax</td><td class="text-end"><?= e(money($order['tax_amount'])) ?></td></tr>
      <tr class="fw-bold"><th>Total</th><th class="text-end"><?= e(money($order['amount'])) ?></th></tr>
    </tbody>
  </table></div>
</div></section>

<section class="card"><div class="card-body">
  <h2 class="h6 mb-3">Payment attempts</h2>
  <div class="table-responsive"><table class="table table-sm align-middle mb-0">
    <thead class="table-light"><tr><th>Date</th><th>Gateway</th><th>Transaction reference</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($payments as $payment): ?>
        <tr><td><?= e(fdate($payment['created_at'], 'd M Y H:i')) ?></td><td><?= e(ucfirst($payment['gateway'])) ?></td><td><?= e($payment['gateway_txn_id'] ?: '—') ?></td><td class="text-end"><?= e(money($payment['amount'])) ?></td><td><?= status_badge($payment['status']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$payments): ?><tr><td colspan="5" class="text-center text-muted py-3">No payment attempts recorded.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div></section>
