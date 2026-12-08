<style>
  #web-hosting-plans .marketing-subscription-price > .currency-amount { font-size: clamp(2.25rem, 4vw, 3rem); font-weight: 800; line-height: 1.1; color: inherit; letter-spacing: -0.035em; }
  #web-hosting-plans .marketing-subscription-price > span:not(.currency-amount) { font-size: .875rem; font-weight: 400; }

  #web-hosting-plans .hosting-three-column-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); align-items: start; }
  #web-hosting-plans .hosting-extra-features { margin-bottom: 1rem; }
  #web-hosting-plans .hosting-extra-features summary { cursor: pointer; font-weight: 600; padding: .5rem 0; }
  #web-hosting-plans .hosting-extra-features .hosting-show-less,
  #web-hosting-plans .hosting-extra-features[open] .hosting-show-more { display: none; }
  #web-hosting-plans .hosting-extra-features[open] .hosting-show-less { display: inline; }
  @media (max-width: 991.98px) {
    #web-hosting-plans .hosting-three-column-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 575.98px) {
    #web-hosting-plans .hosting-three-column-grid { grid-template-columns: minmax(0, 1fr); }
  }
</style>
<?php $plans = $plans ?? []; $taxNote = $taxNote ?? null; ?>
<section class="marketing-plans" id="web-hosting-plans" aria-labelledby="marketing-plans-title">
  <div class="marketing-section-heading">
    <div><p class="site-eyebrow">WEB HOSTING PLANS</p><h2 id="marketing-plans-title">Web hosting, clearly laid out.</h2><p>Compare current hosting plans, billing periods, and included features. <?= $taxNote ? e($taxNote) : '' ?></p></div>
    <a class="btn btn-secondary" href="<?= e(url('/web-hosting')) ?>">All hosting plans <span aria-hidden="true">&rarr;</span></a>
  </div>
  <?php if ($plans): ?>
    <div class="marketing-subscription-grid hosting-three-column-grid">
      <?php foreach ($plans as $i => $plan): ?>
        <article class="marketing-subscription-card">
          <div class="marketing-subscription-card-top"><span><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?> / HOSTING PLAN</span><span aria-hidden="true"></span></div>
          <h3><?= e($plan['name']) ?></h3>
          <?php if ($plan['description']): ?><p class="marketing-subscription-description"><?= e($plan['description']) ?></p><?php endif; ?>
          <p class="marketing-subscription-price"><span class="currency-amount" data-inr-price="<?= e((string) $plan['price']) ?>"><?= e(money($plan['price'])) ?></span><span>/ <?= e(duration_label($plan['duration_value'], $plan['duration_unit'])) ?></span></p>
          <?php if ($plan['feature_list']): ?>
            <?php $features = array_values($plan['feature_list']); ?>
            <ul>
              <?php foreach (array_slice($features, 0, 6) as $feature): ?><li><span aria-hidden="true">+</span><?= e($feature) ?></li><?php endforeach; ?>
            </ul>
            <?php if (count($features) > 6): ?>
              <details class="hosting-extra-features">
                <summary><span class="hosting-show-more">Show More Features (+<?= count($features) - 6 ?>)</span><span class="hosting-show-less">Show Less Features</span></summary>
                <ul>
                  <?php foreach (array_slice($features, 6) as $feature): ?><li><span aria-hidden="true">+</span><?= e($feature) ?></li><?php endforeach; ?>
                </ul>
              </details>
            <?php endif; ?>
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
