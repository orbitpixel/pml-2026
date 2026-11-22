<?php /** @var array $plan @var ?array $sub @var array $user @var array $checkoutBilling @var ?array $tax @var array $states @var array $gateways @var ?string $problem @var ?array $placeState @var string $payUrl @var string $returnTo @var ?string $newEnd */
$mode = setting('tax_mode', 'exclusive');
$coupon = $coupon ?? null;
$couponProblem = $couponProblem ?? null;
$discount = $discount ?? '0.00'; ?>
<div class="row g-4">
<div class="col-lg-7">
  <div class="card shadow-sm mb-3"><div class="card-body">
    <h1 class="h4 mb-3"><?= $sub ? 'Renew subscription' : 'Order summary' ?></h1>
    <h2 class="h5 mb-1"><?= e($plan['name']) ?></h2>
    <p class="text-muted small mb-2"><?= e($plan['description']) ?></p>
    <p class="mb-1">Duration: <strong><?= e(duration_label($plan['duration_value'], $plan['duration_unit'])) ?></strong></p>
    <?php if ($sub): ?>
      <p class="mb-1 small text-muted">Current end date: <?= e(fdate($sub['end_date'])) ?> &rarr; New end date: <strong><?= e(fdate($newEnd)) ?></strong></p>
      <p class="small text-muted mb-0">Renewals use today's plan price.</p>
    <?php endif; ?>
  </div></div>

  <div class="card shadow-sm"><div class="card-body">
    <h2 class="h6">Domain &amp; contact details</h2>
    <p class="small text-muted">Enter the domain to configure and the contact details for this order. All fields are required.</p>
    <form method="post" action="<?= e(url('/checkout/billing')) ?>" novalidate><?= csrf_field() ?>
      <input type="hidden" name="return" value="<?= e($returnTo) ?>">
      <div class="row">
        <div class="col-md-6"><?= input_field('domain_name', 'Domain name', ['value' => $checkoutBilling['domain_name'] ?? '', 'maxlength' => 253, 'placeholder' => 'example.com', 'required' => true, 'autocomplete' => 'url']) ?></div>
        <div class="col-md-6"><?= input_field('contact_no', 'Contact number', ['value' => $checkoutBilling['contact_no'] ?? $user['phone'], 'maxlength' => 20, 'type' => 'tel', 'placeholder' => '+91 9876543210', 'required' => true, 'autocomplete' => 'tel']) ?></div>
      </div>
      <?= input_field('email', 'Contact email', ['value' => $checkoutBilling['email'] ?? $user['email'], 'maxlength' => 150, 'type' => 'email', 'required' => true, 'autocomplete' => 'email']) ?>
      <?= input_field('address', 'Billing address', ['value' => $checkoutBilling['address'] ?? $user['address'], 'maxlength' => 300, 'placeholder' => 'Street address, city, postal code', 'required' => true, 'autocomplete' => 'street-address']) ?>
      <h3 class="h6 mt-2">Billing state <span class="text-danger">*</span></h3>
      <p class="small text-muted">GST depends on your billing state.</p>
      <div class="row">
        <div class="col-md-7"><?= select_field('state_code', 'State', state_options($states), ['value' => $user['state_code'], 'required' => true, 'placeholder' => 'Select state']) ?></div>
        <div class="col-md-5"><?= input_field('gst_no', 'Your GSTIN (optional)', ['value' => $user['gst_no'], 'maxlength' => 15]) ?></div>
      </div>
      <button class="btn btn-outline-primary btn-sm">Save billing details</button>
    </form>
  </div></div>
</div>

<div class="col-lg-5"><div class="card shadow-sm"><div class="card-body">
  <h2 class="h5 mb-3">Price details</h2>
  <?php if ($problem): ?><div class="alert alert-danger"><?= e($problem) ?></div><?php endif; ?>
  <?php if ($couponProblem): ?><div class="alert alert-warning"><?= e($couponProblem) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('/checkout/coupon')) ?>" class="mb-3"><?= csrf_field() ?>
    <input type="hidden" name="return" value="<?= e($returnTo) ?>">
    <label class="form-label" for="coupon_code">Coupon code</label>
    <div class="input-group">
      <input class="form-control text-uppercase" id="coupon_code" name="coupon_code" value="<?= e($coupon['code'] ?? '') ?>" maxlength="32" autocomplete="off" placeholder="Enter code">
      <button class="btn btn-outline-primary">Apply</button>
      <?php if ($coupon): ?><button class="btn btn-outline-secondary" name="coupon_code" value="">Remove</button><?php endif; ?>
    </div>
  </form>
  <?php if ($tax === null): ?>
    <p class="text-muted">Select and save your billing state to see the GST breakup and total.</p>
    <button class="btn btn-primary w-100" disabled>Pay now</button>
  <?php else: ?>
    <table class="table table-sm mb-3">
      <?php if ($coupon): ?>
        <tr><td>Plan price</td><td class="text-end"><?= e(money($plan['price'])) ?></td></tr>
        <tr><td>Coupon (<?= e($coupon['code']) ?>)</td><td class="text-end text-success">−<?= e(money($discount)) ?></td></tr>
      <?php endif; ?>
      <tr><td>Subtotal</td><td class="text-end"><?= e(money($tax['subtotal'])) ?></td></tr>
      <?php if ($tax['gst_type'] === 'cgst_sgst'): ?>
        <tr><td>CGST (<?= e(rtrim(rtrim($tax['cgst_rate'], '0'), '.')) ?>%)</td><td class="text-end"><?= e(money($tax['cgst_amount'])) ?></td></tr>
        <tr><td><?= !empty($placeState['is_ut_no_legislature']) ? 'UTGST' : 'SGST' ?> (<?= e(rtrim(rtrim($tax['sgst_rate'], '0'), '.')) ?>%)</td><td class="text-end"><?= e(money($tax['sgst_amount'])) ?></td></tr>
      <?php elseif ($tax['gst_type'] === 'igst'): ?>
        <tr><td>IGST (<?= e(rtrim(rtrim($tax['igst_rate'], '0'), '.')) ?>%)</td><td class="text-end"><?= e(money($tax['igst_amount'])) ?></td></tr>
      <?php endif; ?>
      <tr class="fw-bold"><td>Total</td><td class="text-end"><?= e(money($tax['amount'])) ?></td></tr>
    </table>
    <p class="small text-muted">Place of supply: <?= e($placeState['name'] ?? '') ?>. <?= $tax['gst_type'] !== 'none' ? 'Price is ' . ($mode === 'inclusive' ? 'inclusive of' : 'exclusive of') . ' GST.' : '' ?></p>
    <form method="post" action="<?= e(url($payUrl)) ?>"><?= csrf_field() ?>
      <?php if (count($gateways) > 1): ?>
        <div class="mb-3"><label class="form-label" for="gateway">Pay with</label><select id="gateway" name="gateway" class="form-select"><?php foreach ($gateways as $g): ?><option value="<?= e($g) ?>"><?= e(ucfirst($g)) ?></option><?php endforeach; ?></select></div>
      <?php endif; ?>
      <button class="btn btn-primary w-100" <?= $problem ? 'disabled' : '' ?>>Pay <?= e(money($tax['amount'])) ?></button>
    </form>
    <p class="small text-muted mt-2 mb-0">Secure payment by Cashfree (UPI, cards, net banking, wallets). We never see your card details.</p>
  <?php endif; ?>
</div></div></div>
</div>
