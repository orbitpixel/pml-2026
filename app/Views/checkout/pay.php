<?php /** @var array $order @var array $co */ ?>
<div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card shadow-sm text-center"><div class="card-body p-4">
  <h1 class="h4">Complete your payment</h1>
  <p class="text-muted mb-1">Order <strong><?= e($order['order_no']) ?></strong> &middot; <?= e($order['plan_name']) ?></p>
  <p class="display-6 fw-bold"><?= e(money($order['amount'])) ?></p>
  <?php if ($co['mock']): ?>
    <div class="alert alert-warning small">Demo mode (CASHFREE_MOCK). No real payment will be taken.</div>
    <form method="post" action="<?= e(url('/payment/mock/' . $order['order_no'])) ?>" class="d-grid gap-2"><?= csrf_field() ?>
      <button name="outcome" value="success" class="btn btn-success">Simulate successful payment</button>
      <button name="outcome" value="failure" class="btn btn-outline-danger">Simulate failed payment</button>
    </form>
  <?php else: ?>
    <div id="paymentError" class="alert alert-danger small d-none" role="alert"></div>
    <button id="payBtn" class="btn btn-primary btn-lg w-100">Pay securely</button>
    <p class="small text-muted mt-3 mb-0">Do not close or refresh this page until the payment completes.</p>
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
    <script>
      (function () {
        var cfg = <?= json_encode([
            'paymentSessionId' => $co['payment_session_id'], 'mode' => $co['mode'],
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
        var button = document.getElementById('payBtn');
        var error = document.getElementById('paymentError');
        async function openCheckout() {
          button.disabled = true;
          error.classList.add('d-none');
          try {
            var cashfree = Cashfree({mode: cfg.mode});
            await cashfree.checkout({paymentSessionId: cfg.paymentSessionId, redirectTarget: '_self'});
          } catch (e) {
            error.textContent = 'Could not open Cashfree checkout. Please try again.';
            error.classList.remove('d-none');
            button.disabled = false;
          }
        }
        button.addEventListener('click', openCheckout);
        openCheckout();
      })();
    </script>
  <?php endif; ?>
</div></div></div></div>
