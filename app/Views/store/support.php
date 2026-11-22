<div class="row justify-content-center"><div class="col-lg-7"><div class="card shadow-sm"><div class="card-body">
  <h1 class="h4">Support</h1>
  <p class="text-muted">Contact support for cancellations or refunds. We are happy to help.</p>
  <dl class="row mb-0">
    <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= setting('support_email') ? '<a href="mailto:' . e(setting('support_email')) . '">' . e(setting('support_email')) . '</a>' : '—' ?></dd>
    <dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><?= e(setting('support_phone', '—')) ?></dd>
    <dt class="col-sm-4">Support hours</dt><dd class="col-sm-8"><?= e(setting('support_hours', '—')) ?></dd>
  </dl>
  <hr><p class="small text-muted mb-0">Cancellations and refunds are handled manually by our team. Please include your order number when you write to us.</p>
</div></div></div></div>
