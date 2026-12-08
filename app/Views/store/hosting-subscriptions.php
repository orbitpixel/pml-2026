<?php $plans = $plans ?? []; $taxNote = $taxNote ?? null; ?>
<section class="marketing-plans" id="web-hosting-plans" aria-labelledby="marketing-plans-title">
  <div class="marketing-section-heading">
    <div><p class="site-eyebrow">WEB HOSTING PLANS</p><h2 id="marketing-plans-title">Web hosting, clearly laid out.</h2><p>Compare current hosting plans, billing periods, and included features. <?= $taxNote ? e($taxNote) : '' ?></p></div>
    <a class="btn btn-secondary" href="<?= e(url('/web-hosting')) ?>">All hosting plans <span aria-hidden="true">&rarr;</span></a>
  </div>
  <?php if ($plans): ?>
    <div class="marketing-subscription-grid">
      <?php foreach ($plans as $i => $plan): ?>
        <article class="marketing-subscription-card">
          <div class="marketing-subscription-card-top"><span><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?> / HOSTING PLAN</span><span aria-hidden="true"></span></div>
          <h3><?= e($plan['name']) ?></h3>
          <?php if ($plan['description']): ?><p class="marketing-subscription-description"><?= e($plan['description']) ?></p><?php endif; ?>
          <p class="marketing-subscription-price"><span class="currency-amount" data-inr-price="<?= e((string) $plan['price']) ?>"><?= e(money($plan['price'])) ?></span><span>/ <?= e(duration_label($plan['duration_value'], $plan['duration_unit'])) ?></span></p>
          <?php if ($plan['feature_list']): ?>
            <ul>
              <?php foreach ($plan['feature_list'] as $feature): ?><li><span aria-hidden="true">+</span><?= e($feature) ?></li><?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <a class="btn btn-primary" href="<?= e(url('/checkout/' . $plan['id'])) ?>">Choose this plan <span aria-hidden="true">&rarr;</span></a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="marketing-plans-empty">Plans are being updated. <a href="<?= e(url('/lets-discuss')) ?>">Contact us</a> if you need help.</p>
  <?php endif; ?>
</section>

<?php require BASE_PATH . '/app/Views/store/currency-display.php'; ?>
