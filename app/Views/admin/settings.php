<?php $v = fn($k, $d = '') => (string) ($s[$k] ?? $d); ?>
<h1 class="h4 mb-3">Settings</h1>
<form method="post" action="<?= e(url('/admin/settings')) ?>" enctype="multipart/form-data" novalidate><?= csrf_field() ?>
<div class="row g-3">
 <div class="col-lg-6"><div class="card shadow-sm h-100"><div class="card-body">
  <h2 class="h6 text-uppercase text-muted">Business</h2>
  <?= input_field('business_name', 'Business name', ['value' => $v('business_name'), 'required' => true, 'maxlength' => 150]) ?>
  <?= input_field('business_address', 'Address', ['type' => 'textarea', 'rows' => 2, 'value' => $v('business_address'), 'maxlength' => 255]) ?>
  <?= select_field('business_state_code', 'Business state', state_options($states), ['value' => $v('business_state_code'), 'placeholder' => 'Select state', 'help' => 'Used to decide CGST+SGST (same state) or IGST.']) ?>
  <?= input_field('business_gst_no', 'Business GSTIN', ['value' => $v('business_gst_no'), 'maxlength' => 15, 'help' => '15 characters; first two digits must match the business state code.']) ?>
  <?= input_field('sac_code', 'SAC code', ['value' => $v('sac_code'), 'maxlength' => 8, 'help' => 'Confirm the correct code with your CA.']) ?>
  <div class="mb-3"><label class="form-label" for="logo">Logo (PNG/JPG, max 1 MB)</label>
    <?php if ($v('business_logo')): ?><div class="mb-2"><img src="<?= e(url('/uploads/' . basename($v('business_logo')))) ?>" alt="Current logo" style="max-height:50px"></div><?php endif; ?>
    <input type="file" class="form-control <?= errors('logo') ? 'is-invalid' : '' ?>" id="logo" name="logo" accept="image/png,image/jpeg"><?php if (errors('logo')): ?><div class="invalid-feedback"><?= e(errors('logo')) ?></div><?php endif; ?></div>
 </div></div></div>

 <div class="col-lg-6"><div class="d-flex flex-column gap-3 h-100">
  <div class="card shadow-sm"><div class="card-body">
   <h2 class="h6 text-uppercase text-muted">GST / Tax</h2>
   <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" id="tax_enabled" name="tax_enabled" value="1" <?= old_checked('tax_enabled', $v('tax_enabled', '1') === '1') ? 'checked' : '' ?>>><label class="form-check-label" for="tax_enabled">Charge GST</label></div>
   <div class="row"><div class="col-6"><?= input_field('tax_rate', 'GST rate (%)', ['value' => $v('tax_rate', '18'), 'inputmode' => 'decimal', 'required' => true]) ?></div>
   <div class="col-6"><?= select_field('tax_mode', 'Price entry', ['exclusive' => 'Tax-exclusive (GST added on top)', 'inclusive' => 'Tax-inclusive (GST inside price)'], ['value' => $v('tax_mode', 'exclusive')]) ?></div></div>
   <?= input_field('grace_days', 'Grace period (days)', ['value' => $v('grace_days', '15'), 'inputmode' => 'numeric', 'required' => true, 'help' => 'Access continues this many days after expiry. Applies to future renewals and purchases.']) ?>
  </div></div>
  <div class="card shadow-sm"><div class="card-body">
   <h2 class="h6 text-uppercase text-muted">Support</h2>
   <?= input_field('support_email', 'Support email', ['type' => 'email', 'value' => $v('support_email')]) ?>
   <div class="row"><div class="col-6"><?= input_field('support_phone', 'Support phone', ['value' => $v('support_phone'), 'maxlength' => 20]) ?></div><div class="col-6"><?= input_field('support_hours', 'Support hours', ['value' => $v('support_hours'), 'maxlength' => 100, 'placeholder' => 'Mon-Fri, 10am-6pm IST']) ?></div></div>
  </div></div>
  <div class="card shadow-sm"><div class="card-body">
   <h2 class="h6 text-uppercase text-muted">System email</h2>
   <p class="small text-muted">Choose PHP’s built-in mail() function or log email contents for development. PHP mail delivery must be enabled by your web host.</p>
   <?= select_field('mail_driver', 'Email delivery', ['log' => 'Log only (development)', 'php_mail' => 'PHP mail()'], ['value' => $v('mail_driver', 'log')]) ?>
   <?= input_field('mail_from', 'Sender email', ['type' => 'email', 'value' => $v('mail_from', 'no-reply@example.com'), 'maxlength' => 254, 'required' => true]) ?>
   <?= input_field('mail_from_name', 'Sender name', ['value' => $v('mail_from_name', 'Subscription Store'), 'maxlength' => 150, 'required' => true]) ?>
  </div></div>
  <div class="card shadow-sm"><div class="card-body">
   <h2 class="h6 text-uppercase text-muted">Form security</h2>
   <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="recaptcha_enabled" name="recaptcha_enabled" value="1" <?= old_checked('recaptcha_enabled', $v('recaptcha_enabled', '1') === '1') ? 'checked' : '' ?>><label class="form-check-label" for="recaptcha_enabled">Enable Google reCAPTCHA v2</label></div>
   <p class="small text-muted mb-0">Protects login, registration, and project enquiry forms. Site and secret keys are configured in the server environment and are never shown here.</p>
   <?php if (\App\Core\Config::get('app.recaptcha_site_key', '') === '' || \App\Core\Config::get('app.recaptcha_secret_key', '') === ''): ?><p class="small text-warning mt-2 mb-0">reCAPTCHA keys are not configured on the server.</p><?php endif; ?>
  </div></div>
  <div class="card shadow-sm"><div class="card-body">
   <h2 class="h6 text-uppercase text-muted">Payment gateways</h2>
   <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="cashfree_enabled" name="cashfree_enabled" value="1" <?= old_checked('cashfree_enabled', $v('cashfree_enabled', '1') === '1') ? 'checked' : '' ?>><label class="form-check-label" for="cashfree_enabled">Cashfree (INR: UPI, cards, net banking, wallets)</label></div>
   <div class="form-check form-switch mt-2"><input class="form-check-input" type="checkbox" id="paypal" disabled><label class="form-check-label text-muted" for="paypal">PayPal (on hold: does not accept INR)</label></div>
   <p class="small text-muted mt-2 mb-0">Cashfree client ID, secret, and environment are configured in the server environment and are never shown here.</p>
   <?php if (\App\Core\Config::get('gateway.cashfree.client_id', '') === '' || \App\Core\Config::get('gateway.cashfree.client_secret', '') === ''): ?>
    <?php if (!\App\Core\Config::get('gateway.cashfree.mock', false)): ?><p class="small text-warning mt-2 mb-0">Cashfree credentials are missing; checkout will remain unavailable until they are configured.</p><?php endif; ?>
   <?php endif; ?>
  </div></div>
 </div></div>
</div>
<div class="mt-3"><button class="btn btn-primary">Save settings</button></div>
</form>
