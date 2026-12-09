<header class="pml-support-hero"><p class="site-eyebrow">PAPER MUG LAB / CUSTOMER SUPPORT</p><h1>Support</h1><p>Contact support for cancellations or refunds. We are happy to help.</p></header>
<div class="row justify-content-center"><div class="col-lg-7"><div class="card shadow-sm"><div class="card-body">
  <dl class="row mb-0">
    <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= setting('support_email') ? '<a href="mailto:' . e(setting('support_email')) . '">' . e(setting('support_email')) . '</a>' : '—' ?></dd>
    <dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><?= e(setting('support_phone', '—')) ?></dd>
    <dt class="col-sm-4">Support hours</dt><dd class="col-sm-8"><?= e(setting('support_hours', '—')) ?></dd>
  </dl>
  <hr><p class="small text-muted mb-0">Cancellations and refunds are handled manually by our team. Please include your order number when you write to us.</p>
</div></div></div></div>
