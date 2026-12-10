<article class="web-hosting-page">
  <header class="web-hosting-hero">
    <p class="site-eyebrow"><span></span> PAPER MUG LAB / HOSTING</p>
    <h1><?= e($landing[1]) ?></h1>
    <p><?= e($landing[3]) ?></p>
    <a class="btn btn-primary" href="<?= e(url('/web-hosting')) ?>#web-hosting-plans">Compare hosting plans</a>
  </header>
  <?php if ($landingSlug === 'starter-hosting'): ?>
    <section class="marketing-plans">
      <h2>Current annual starter offer</h2>
      <?php if ($starterPlans): foreach ($starterPlans as $plan): ?>
        <h3><?= e($plan['name']) ?> — <?= e(money($plan['price'])) ?> / <?= e(duration_label($plan['duration_value'], $plan['duration_unit'])) ?></h3>
        <ul><?php foreach (\App\Models\Plan::featureList($plan['features']) as $feature): ?><li><?= e($feature) ?></li><?php endforeach; ?></ul>
        <p><?= e($taxNote ?? '') ?> Review renewal terms at checkout.</p>
        <a class="btn btn-primary" href="<?= e(url('/checkout/' . $plan['id'])) ?>">Choose starter plan</a>
      <?php endforeach; else: ?>
        <p>The ₹500 annual starter offer is not currently confirmed in our active plans. <a href="<?= e(url('/web-hosting')) ?>">View current pricing</a>.</p>
      <?php endif; ?>
    </section>
  <?php endif; ?>
  <section class="marketing-plans">
    <div class="marketing-section-heading"><h2>What to look for in your hosting plan</h2></div>
    <div class="row g-3">
      <?php foreach ($landing[4] as [$heading, $copy]): ?>
        <div class="col-md-4"><div class="card h-100 p-4"><h3 class="h5"><?= e($heading) ?></h3><p class="mb-0"><?= e($copy) ?></p></div></div>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="marketing-plans pml-faq-layout">
    <div class="marketing-section-heading"><h2>Frequently asked questions</h2></div>
    <div><?php foreach ($landing[5] as [$question, $answer]): ?><details class="pml-faq"><summary><?= e($question) ?></summary><p><?= e($answer) ?></p></details><?php endforeach; ?></div>
  </section>
  <section class="marketing-plans">
    <h2>Helpful insights</h2>
    <ul><?php foreach ($landing[6] as $slug): $guide = \App\Services\InsightsRepository::findBySlug($slug); if (!$guide) continue; ?><li><a href="<?= e(url('/insights/' . rawurlencode($slug))) ?>"><?= e($guide['title']) ?></a></li><?php endforeach; ?></ul>
    <p>Compare <a href="<?= e(url('/web-hosting')) ?>">all shared hosting plans</a> or explore <a href="<?= e(url('/cloud')) ?>">cloud hosting</a> and <a href="<?= e(url('/paas')) ?>">application platform hosting</a> for more complex workloads.</p>
    <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss your hosting requirements</a>
  </section>
</article>
