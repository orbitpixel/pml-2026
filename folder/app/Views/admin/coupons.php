<div class="mb-4"><h1 class="h4 mb-1">Coupons</h1><p class="text-muted mb-0">Create percentage or fixed-amount codes customers can apply at checkout.</p></div>
<div class="row g-3">
  <div class="col-lg-4">
    <section class="card shadow-sm"><div class="card-body">
      <h2 class="h6 mb-3">Create coupon</h2>
      <form method="post" action="<?= e(url('/admin/coupons')) ?>"><?= csrf_field() ?>
        <?= input_field('code', 'Coupon code', ['maxlength' => 32, 'placeholder' => 'WELCOME10', 'required' => true, 'autocomplete' => 'off']) ?>
        <?= select_field('discount_type', 'Discount type', ['percentage' => 'Percentage (%)', 'fixed' => 'Fixed amount (₹)'], ['value' => 'percentage', 'required' => true]) ?>
        <?= input_field('discount_value', 'Discount value', ['type' => 'number', 'min' => '0.01', 'step' => '0.01', 'placeholder' => '10', 'required' => true]) ?>
        <p class="form-text">The discount applies to purchases and renewals. Plans priced at ₹1 or more retain at least ₹1 payable.</p>
        <button class="btn btn-primary">Create coupon</button>
      </form>
    </div></section>
  </div>
  <div class="col-lg-8">
    <section class="card shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
      <thead class="table-light"><tr><th>Code</th><th>Discount</th><th>Status</th><th class="text-end">Action</th></tr></thead><tbody>
      <?php foreach ($coupons as $coupon): ?>
        <tr><td><strong><?= e($coupon['code']) ?></strong></td><td><?= $coupon['discount_type'] === 'percentage' ? e(rtrim(rtrim($coupon['discount_value'], '0'), '.')) . '%' : e(money($coupon['discount_value'])) ?></td><td><?= status_badge($coupon['status']) ?></td>
          <td class="text-end"><div class="d-inline-flex gap-1">
            <form method="post" action="<?= e(url('/admin/coupons/' . $coupon['id'] . '/toggle')) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary"><?= $coupon['status'] === 'active' ? 'Deactivate' : 'Activate' ?></button></form>
            <form method="post" action="<?= e(url('/admin/coupons/' . $coupon['id'] . '/delete')) ?>" onsubmit="return confirm('Delete this coupon permanently? Existing orders and invoices will not be changed.')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Delete</button></form>
          </div></td></tr>
      <?php endforeach; ?>
      <?php if (!$coupons): ?><tr><td colspan="4" class="text-center text-muted py-4">No coupons created yet.</td></tr><?php endif; ?>
      </tbody></table></div></section>
  </div>
</div>
