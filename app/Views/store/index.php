<section class="public-page-hero plans-hero">
  <p class="site-eyebrow"><span></span> SUBSCRIPTION PLANS / <?= date('Y') ?></p>
  <h1>Choose the plan<br><em>that works for you.</em></h1>
  <p>Review the available options, select a plan and complete your subscription through secure checkout.</p>
  <?php if ($taxNote): ?><small><?= e($taxNote) ?></small><?php endif; ?>
</section>

<?php if (!$plans): ?>
  <div class="alert alert-info mt-4">No plans are available right now. Please check back soon.</div>
<?php else: ?>
  <section class="store-plans-section" id="plans">
    <header class="store-section-heading">
      <div><p class="site-eyebrow">01 / AVAILABLE PLANS</p><h2>Find the right fit.</h2></div>
    </header>
    <div class="store-plan-grid">
      <?php foreach ($plans as $i => $p): ?>
        <article class="store-plan-card">
          <div class="store-plan-topline"><span>PLAN / <?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span><span class="store-plan-dot" aria-hidden="true"></span></div>
          <h3><?= e($p['name']) ?></h3>
          <?php if ($p['description']): ?><p class="store-plan-description"><?= e($p['description']) ?></p><?php endif; ?>
          <div class="store-plan-price"><span class="currency-amount" data-inr-price="<?= e((string) $p['price']) ?>"><?= e(money($p['price'])) ?></span><span>/ <?= e(duration_label($p['duration_value'], $p['duration_unit'])) ?></span></div>
          <div class="store-plan-rule"></div>
          <?php if ($p['feature_list']): ?>
            <ul class="store-plan-features">
              <?php foreach ($p['feature_list'] as $f): ?><li><span aria-hidden="true">+</span><?= e($f) ?></li><?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <a href="<?= e(url('/checkout/' . $p['id'])) ?>" class="btn btn-primary store-plan-action">Choose this plan <span aria-hidden="true">&rarr;</span></a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

<?php require BASE_PATH . '/app/Views/store/currency-display.php'; ?>
