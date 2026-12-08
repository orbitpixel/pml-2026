<style>
  @property --pml-hosting-border-angle {
    syntax: "<angle>";
    initial-value: 35deg;
    inherits: false;
  }
  @keyframes pml-hosting-border-spin {
    from { --pml-hosting-border-angle: 35deg; }
    to { --pml-hosting-border-angle: 395deg; }
  }
  @media (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) {
    #web-hosting-plans .hosting-recommended:hover {
      animation: pml-hosting-border-spin 2s linear infinite;
    }
  }

  #web-hosting-plans .hosting-recommended {
    border: 2px solid transparent;
    background: linear-gradient(var(--bs-body-bg, #fff), var(--bs-body-bg, #fff)) padding-box,
      conic-gradient(from var(--pml-hosting-border-angle, 35deg), #4285f4, #34a853, #fbbc05, #ea4335, #4285f4) border-box;
    box-shadow: 5px -5px 18px rgba(66,133,244,.18), 5px 5px 18px rgba(52,168,83,.18), -5px 5px 18px rgba(251,188,5,.18), -5px -5px 18px rgba(234,67,53,.18);
  }
  #web-hosting-plans .hosting-recommended { transition: transform .3s ease, box-shadow .3s ease; }
  @media (hover: hover) and (pointer: fine) {
    #web-hosting-plans .hosting-recommended:hover {
      transform: translateY(-6px);
      box-shadow: 7px -7px 24px rgba(66,133,244,.32), 7px 7px 24px rgba(52,168,83,.32), -7px 7px 24px rgba(251,188,5,.32), -7px -7px 24px rgba(234,67,53,.32);
    }
  }
  @media (prefers-reduced-motion: reduce) {
    #web-hosting-plans .hosting-recommended { transition: none; }
    #web-hosting-plans .hosting-recommended:hover { transform: none; }
  }
  #web-hosting-plans .hosting-recommended--spark { --hosting-accent: #0d9488; }
  #web-hosting-plans .hosting-recommended--ignite { --hosting-accent: #6366f1; }
  #web-hosting-plans .hosting-recommendation-label { display: inline-flex; align-self: flex-start; align-items: center; gap: .35rem; padding: .35rem .75rem; margin-bottom: .75rem; border-radius: 999px; background: var(--hosting-accent); color: #fff; font-size: .7rem; font-weight: 800; letter-spacing: .06em; line-height: 1.4; }

  #web-hosting-plans .marketing-subscription-price > .currency-amount { font-size: 28px; font-weight: 800; line-height: 1.1; color: inherit; letter-spacing: -0.035em; }
  #web-hosting-plans .marketing-subscription-price > span:not(.currency-amount) { font-size: .875rem; font-weight: 400; }

  #web-hosting-plans .hosting-three-column-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); align-items: start; }
  #web-hosting-plans .hosting-features-trigger { display: inline-flex; align-items: center; align-self: flex-start; gap: .4rem; margin: 0 0 1rem; padding: .35rem 0; border: 0; border-radius: 0; background: transparent; color: inherit; font: inherit; font-size: .875rem; font-weight: 600; line-height: 1.5; text-align: left; text-decoration: none; cursor: pointer; }
  #web-hosting-plans .hosting-features-trigger:hover { text-decoration: underline; text-underline-offset: 3px; }
  #web-hosting-plans .hosting-features-trigger:focus-visible { outline: 2px solid currentColor; outline-offset: 4px; }
  #web-hosting-plans .hosting-features-trigger svg { flex-shrink: 0; }
  #web-hosting-plans .hosting-features-dialog { width: min(560px, calc(100% - 2rem)); max-height: 85vh; overflow: auto; border: 1px solid currentColor; border-radius: 12px; padding: 1.5rem; background: var(--bs-body-bg, #fff); color: var(--bs-body-color, #212529); }
  #web-hosting-plans .hosting-features-dialog::backdrop { background: rgba(0,0,0,.6); }
  #web-hosting-plans .hosting-features-dialog header { display: flex; align-items: start; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
  #web-hosting-plans .hosting-features-dialog ul { margin-bottom: 1.5rem; }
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
        <?php $planKey = strtolower(trim((string) $plan['name'])); $recommendation = ['spark' => 'BEST VALUE', 'ignite' => 'BEST CHOICE'][$planKey] ?? null; ?>
        <article class="marketing-subscription-card<?= $recommendation ? ' hosting-recommended hosting-recommended--' . e($planKey) : '' ?>">
          <?php if ($recommendation): ?>
            <div class="hosting-recommendation-label"><svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2 3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z"/></svg><?= e($recommendation) ?></div>
          <?php endif; ?>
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
              <button type="button" class="hosting-features-trigger" aria-haspopup="dialog" data-hosting-dialog="hosting-features-<?= (int) $i ?>">Show More Features (+<?= count($features) - 6 ?>) <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>
              <dialog class="hosting-features-dialog" id="hosting-features-<?= (int) $i ?>" aria-labelledby="hosting-features-title-<?= (int) $i ?>">
                <header>
                  <h3 id="hosting-features-title-<?= (int) $i ?>"><?= e($plan['name']) ?> — All Features</h3>
                  <button type="button" class="btn-close" aria-label="Close features" data-hosting-close autofocus></button>
                </header>
                <ul>
                  <?php foreach ($features as $feature): ?><li><span aria-hidden="true">+</span><?= e($feature) ?></li><?php endforeach; ?>
                </ul>
                <button type="button" class="btn btn-secondary" data-hosting-close>Close</button>
              </dialog>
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

<section class="marketing-plans"><h2>Hosting for every stage of growth</h2><p>Need more flexible infrastructure? Explore <a href="<?= e(url('/cloud')) ?>">cloud hosting</a> for variable workloads or <a href="<?= e(url('/dedicated-server')) ?>">dedicated server hosting</a> for physical hardware requirements.</p></section>

<?php require BASE_PATH . '/app/Views/store/currency-display.php'; ?>

<script>
(() => {
  const section = document.getElementById('web-hosting-plans');
  if (!section) return;
  section.querySelectorAll('[data-hosting-dialog]').forEach(trigger => {
    const dialog = document.getElementById(trigger.dataset.hostingDialog);
    if (!dialog) return;
    trigger.addEventListener('click', () => dialog.showModal());
    dialog.querySelectorAll('[data-hosting-close]').forEach(button => {
      button.addEventListener('click', () => dialog.close());
    });
    dialog.addEventListener('close', () => trigger.focus());
  });
})();
</script>
