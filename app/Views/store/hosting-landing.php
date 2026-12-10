<?php
$creative = [
    'wordpress-hosting' => ['Publish with confidence', 'Focus on content rather than maintaining a separate server. Choose resources for your plugins, media and publishing workflow.', ['Blogs and magazines', 'Portfolio websites', 'Company websites'], 'M45 45h150v105H45z M45 65h150 M65 83h42v47H65z M120 85h55 M120 100h55 M120 115h40', 'WP'],
    'starter-hosting' => ['Keep your first launch affordable', 'Start with a modest resource allocation and compare annual costs before committing. Upgrade when actual usage justifies it.', ['Personal portfolios', 'First blogs', 'Simple landing pages'], 'M50 45h140v105H50z M50 65h140 M78 110l30-24 25 20 29-28 M150 78h12v12', 'START'],
    'small-business-hosting' => ['Build a dependable online presence', 'A clear website and reliable enquiry workflow help customers discover and contact your business. Plan for recovery and secure access.', ['Local service businesses', 'Company profiles', 'Professional practices'], 'M55 85h130v65H55z M45 85l20-40h110l20 40z M85 150v-42h30v42 M135 105h30v25h-30z', 'BUSINESS'],
    'php-hosting' => ['Deploy with the right runtime', 'Match application dependencies and database requirements to the hosting environment before deployment to reduce compatibility problems.', ['PHP websites', 'Database-backed portals', 'Compatible framework projects'], 'M40 40h160v90H40z M40 60h160 M90 77l-18 15 18 15 M150 77l18 15-18 15 M130 73l-20 38 M85 145h70', 'PHP / SQL'],
    'startup-hosting' => ['Invest in capacity when you need it', 'Validate demand first, then select infrastructure based on measured workload, deployment needs and growth rather than speculative traffic.', ['Startup marketing sites', 'Early MVPs', 'Product launch campaigns'], 'M45 145h150 M55 135v-25h30v25 M105 135V85h30v50 M155 135V55h30v80 M55 90l45-25 40 5 45-35 M170 35h15v15', 'GROW'],
];
[$whyTitle, $whyCopy, $uses, $heroPath, $heroLabel] = $creative[$landingSlug];
$icons = ['M4 12h16M12 4v16M5 5h14v14H5z','M12 3l8 4v5c0 5-8 9-8 9s-8-4-8-9V7z M8 12l3 3 5-6','M3 19h18M5 15l5-5 4 4 6-8'];
?>
<style>
.pml-hosting-creative .pml-landing-section{margin:clamp(28px,5vw,64px) 0}
.pml-hosting-creative .pml-landing-kicker{font-size:.75rem;font-weight:700;letter-spacing:.12em;color:#82500b}
.pml-hosting-creative .pml-why-panel{background:#191b1f;color:#fff9ed;border-radius:24px;padding:clamp(24px,4vw,48px);display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:center}
.pml-hosting-creative .pml-why-panel h2,.pml-hosting-creative .pml-why-panel p{color:inherit;margin:0}
.pml-hosting-creative .pml-why-panel .pml-landing-kicker{color:#ffc36b;margin-bottom:12px}
.pml-hosting-creative .pml-feature-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.pml-hosting-creative .pml-feature{border:1px solid #ded4c4;border-radius:18px;padding:24px;background:#f6f0e5;color:#191b1f;min-width:0}
.pml-hosting-creative .pml-feature h3,.pml-hosting-creative .pml-feature p{color:#191b1f}
.pml-hosting-creative .pml-feature svg{width:48px;height:48px;padding:10px;background:#ffc36b;border-radius:12px;margin-bottom:18px;color:#191b1f}
.pml-hosting-creative .pml-use-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.pml-hosting-creative .pml-use{display:flex;align-items:center;gap:14px;border:1px solid #ded4c4;border-radius:14px;padding:20px}
.pml-hosting-creative .pml-use svg{width:28px;height:28px;flex-shrink:0;color:#82500b}
@media(max-width:767px){.pml-hosting-creative .pml-why-panel,.pml-hosting-creative .pml-feature-grid,.pml-hosting-creative .pml-use-grid{grid-template-columns:minmax(0,1fr)}}
</style>
<article class="web-hosting-page pml-hosting-creative">
  <header class="marketing-hero pml-minimal-hero"><div class="marketing-hero-box"><div class="marketing-hero-copy">
    <p class="site-eyebrow"><span></span> PAPER MUG LAB / HOSTING</p>
    <?php $heroWords = explode(' ', rtrim($landing[1], '.'), 3); ?>
    <h1><?= e(implode(' ', array_slice($heroWords, 0, 2))) ?><br><em><?= e($heroWords[2] ?? '') ?>.</em></h1>
    <p class="marketing-hero-description"><?= e($landing[3]) ?></p>
    <div class="store-hero-actions"><a class="btn btn-primary" href="<?= e(url('/web-hosting')) ?>#web-hosting-plans">Compare hosting plans</a></div>
    </div>
    <div class="pml-hero-art" aria-hidden="true"><svg viewBox="0 0 420 340" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
      <circle cx="210" cy="166" r="139" fill="#ffc36b"/>
      <circle cx="210" cy="166" r="154" fill="none" stroke="#b89b70" stroke-dasharray="3 8"/><g transform="translate(30 16) scale(1.5)">
      <rect x="28" y="28" width="184" height="138" rx="12" fill="#191b1f"/>
      <path d="<?= e($heroPath) ?>" fill="none" stroke="#fff9ed" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      <text x="120" y="192" text-anchor="middle" font-size="10" font-weight="700" fill="#82500b" letter-spacing="2"><?= e($heroLabel) ?></text>
      </g>
    </svg></div></div>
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
  <section class="pml-landing-section pml-why-panel" aria-labelledby="landing-why">
    <div><p class="pml-landing-kicker">01 / WHY</p><h2 id="landing-why"><?= e($whyTitle) ?></h2></div>
    <p><?= e($whyCopy) ?></p>
  </section>
  <section class="pml-landing-section" aria-labelledby="landing-what">
    <p class="pml-landing-kicker">02 / WHAT</p><h2 id="landing-what">What to look for in your hosting plan</h2>
    <div class="pml-feature-grid">
      <?php foreach ($landing[4] as $i => [$heading, $copy]): ?>
        <div class="pml-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= e($icons[$i]) ?>"/></svg><h3 class="h5"><?= e($heading) ?></h3><p class="mb-0"><?= e($copy) ?></p></div>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="pml-landing-section" aria-labelledby="landing-where">
    <p class="pml-landing-kicker">03 / WHERE</p><h2 id="landing-where">Where this hosting fits</h2>
    <div class="pml-use-grid">
      <?php foreach ($uses as $use): ?><div class="pml-use"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M3 9h18M8 14l3 3 5-5"/></svg><h3 class="h6 mb-0"><?= e($use) ?></h3></div><?php endforeach; ?>
    </div>
    <p class="mt-3">Confirm plan resources and application compatibility before ordering.</p>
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
