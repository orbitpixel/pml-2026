<?php /** @var array $order @var ?array $invoice @var ?array $sub @var string $retry @var string $state */ ?>
<div class="row justify-content-center"><div class="col-md-8 col-lg-6"><div class="card shadow-sm text-center"><div class="card-body p-4">
<?php if ($state === 'success'): ?>
  <div class="display-4 text-success">&#10003;</div>
  <h1 class="h4">Payment successful</h1>
  <p class="text-muted">Thank you! Your <?= $order['type'] === 'renewal' ? 'renewal' : 'subscription' ?> for <strong><?= e($order['plan_name']) ?></strong> is active.</p>
  <?php if ($sub): ?><p>Valid until <strong><?= e(fdate($sub['end_date'])) ?></strong></p><?php endif; ?>
  <p class="small text-muted">Order <?= e($order['order_no']) ?> &middot; <?= e(money($order['amount'])) ?></p>
  <div class="d-flex gap-2 justify-content-center">
    <?php if ($invoice): ?><a class="btn btn-outline-primary" href="<?= e(url('/account/invoices/' . $invoice['id'])) ?>">Download invoice</a><?php endif; ?>
    <a class="btn btn-primary" href="<?= e(url('/account')) ?>">Go to my account</a>
  </div>
<?php elseif ($state === 'failed'): ?>
  <div class="display-4 text-danger">&#10007;</div>
  <h1 class="h4">Payment not completed</h1>
  <p class="text-muted">Your payment did not go through and no subscription was created. If money was deducted, it will be returned by your bank, or contact support with order <strong><?= e($order['order_no']) ?></strong>.</p>
  <a class="btn btn-primary" href="<?= e(url($retry)) ?>">Try again</a>
<?php elseif ($state === 'refunded'): ?>
  <div class="display-4 text-info">&#10003;</div>
  <h1 class="h4">Payment refunded</h1>
  <p class="text-muted">This order has been refunded and its subscription canceled. Contact support if you have questions about the refund.</p>
  <p class="small text-muted">Order <?= e($order['order_no']) ?></p>
  <a class="btn btn-primary" href="<?= e(url('/account')) ?>">Go to my account</a>
<?php else: ?>
  <div class="display-4 text-warning">&#8987;</div>
  <h1 class="h4">Confirming your payment</h1>
  <p class="text-muted">We have not received confirmation yet. This usually takes under a minute. Refresh this page in a moment. If money was deducted, your subscription will activate automatically.</p>
  <a class="btn btn-outline-primary" href="<?= e(url('/payment/result/' . $order['order_no'])) ?>">Refresh status</a>
  <a class="btn btn-link" href="<?= e(url($retry)) ?>">Start a new payment</a>
<?php endif; ?>
</div></div></div></div>
