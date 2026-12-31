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

$campaignTag = $landingSlug === 'starter-hosting' ? \App\Services\HostingLandingPages::campaignTag($_GET) : null;
$campaign = $landingSlug === 'starter-hosting' && !empty($starterPlans)
    ? \App\Services\HostingLandingPages::seasonalCampaign($campaignTag) : null;
$discussUrl = url('/lets-discuss' . \App\Services\HostingLandingPages::campaignQuery($campaignTag));
$isChristmas = ($campaign['id'] ?? null) === 'spark_christmas_2026';
$campaignIcons = [
    'cafe' => 'M5 5h13v9a5 5 0 0 1-5 5h-3a5 5 0 0 1-5-5z M18 7h2a2 2 0 0 1 0 4h-2 M3 22h18',
    'jewel' => 'M3 9l4-5h10l4 5-9 12z M3 9h18 M7 4l5 17 5-17',
    'event' => 'M4 6h16v15H4z M4 10h16 M8 3v6 M16 3v6 M8 14h3 M13 14h3 M8 17h3',
    'portfolio' => 'M3 5h18v14H3z M3 9h18 M6 15l3-3 3 4 3-2 3 3',
];
?>
<article class="web-hosting-page pml-hosting-v2 pml-hosting-creative<?= $campaign ? ' pml-seasonal' : '' ?><?= $isChristmas ? ' pml-season-christmas' : '' ?>">
  <?php if ($campaign): ?>
  <header class="marketing-hero pml-minimal-hero pml-seasonal-hero"><div class="marketing-hero-box">
    <div class="marketing-hero-copy">
      <p class="pml-season-label"><?= e($campaign['label']) ?></p>
      <h1><?= e($campaign['headline']) ?><span class="pml-season-seo-title">₹500/year Starter Hosting in India</span></h1>
      <p class="marketing-hero-description"><?= e($campaign['description']) ?></p>
      <div class="pml-season-offer">
        <span class="pml-season-price"><span class="currency-amount" data-inr-price="<?= e((string) $starterPlans[0]['price']) ?>"><?= e(money($starterPlans[0]['price'])) ?></span><small> / year</small></span>
        <span class="pml-season-offer-name">Spark web hosting</span>
      </div>
      <p class="pml-season-terms">Hosting only. Domain registration and website design/setup are separate. <?= e($taxNote ?? '') ?> Check renewal terms and availability before ordering.</p>
      <div class="store-hero-actions pml-season-actions">
        <a class="btn btn-primary" href="#landing-pricing" data-pml-hosting-cta="compare">Get hosting</a>
        <a class="btn btn-outline-secondary" href="<?= e($discussUrl) ?>">Need help getting started?</a>
      </div>
    </div>
    <div class="pml-season-art" aria-hidden="true">
      <div class="pml-season-orbit"></div><?php if ($isChristmas): ?><div class="pml-christmas-glow"></div><?php endif; ?><div class="pml-season-spark pml-season-spark-one">✦</div><div class="pml-season-spark pml-season-spark-two">✧</div>
      <div class="pml-season-window">
        <div class="pml-season-window-top"><span></span><span></span><span></span><i></i></div>
        <div class="pml-season-window-body">
          <span class="pml-season-window-kicker"><?= $isChristmas ? 'A GIFT THAT GROWS' : 'YOUR WEBSITE' ?></span><strong><?= $isChristmas ? 'Your dream.' : 'Your idea.' ?><br><?= $isChristmas ? 'Your website.' : 'Your space.' ?></strong>
          <div class="pml-season-window-bars"><span></span><span></span></div>
          <div class="pml-season-window-tiles"><span></span><span></span><span></span></div>
        </div>
      </div>
      <?php if ($isChristmas): ?><div class="pml-christmas-gift" aria-hidden="true"><svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 45h64v43H18z" fill="#FF8A32" stroke="#252A31" stroke-width="2"/><path d="M12 35h76v13H12z" fill="#FFC928" stroke="#252A31" stroke-width="2"/><path d="M45 35h10v53H45z" fill="#FFF7E8"/><path d="M50 35C12 33 28 3 50 35C72 3 88 33 50 35Z" stroke="#252A31" stroke-width="3" fill="#FFB07C"/></svg></div><?php endif; ?>
      <div class="pml-season-art-tag"><?= $isChristmas ? 'GIVE A DREAM A HOME' : 'START SOMETHING' ?> <span>↗</span></div>
    </div>
  </div></header>
  <?php else: ?>
  <header class="marketing-hero pml-minimal-hero"><div class="marketing-hero-box"><div class="marketing-hero-copy">
    <h1><?= e($landingSlug === 'starter-hosting' && !empty($starterPlans) ? '₹500/Year Starter Hosting in India' : $landing[1]) ?></h1>
    <p class="marketing-hero-description"><?= e($landing[3]) ?></p>
    <div class="store-hero-actions"><a class="btn btn-primary" href="#landing-pricing" data-pml-hosting-cta="compare">See plans and pricing</a></div>
    </div>
    <div class="pml-hero-art"><svg viewBox="0 0 420 340" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="<?= e($heroLabel . ' hosting illustration') ?>" focusable="false">
      <circle cx="210" cy="166" r="139" fill="#ffc36b"/>
      <circle cx="210" cy="166" r="154" fill="none" stroke="#b89b70" stroke-dasharray="3 8"/><g transform="translate(30 16) scale(1.5)">
      <rect x="28" y="28" width="184" height="138" rx="12" fill="#191b1f"/>
      <path d="<?= e($heroPath) ?>" fill="none" stroke="#fff9ed" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      <text x="120" y="192" text-anchor="middle" font-size="10" font-weight="700" fill="#82500b" letter-spacing="2"><?= e($heroLabel) ?></text>
      </g>
    </svg></div></div>
  </header>
  <?php endif; ?>
  <?php if ($landingSlug === 'starter-hosting'): ?>
  <section class="pml-landing-section pml-plan-card" aria-label="Spark trial application"><h2>Not ready to commit?</h2><?php if (!empty($starterPlans)): ?><p>Request 15 days of Spark hosting free, subject to manual review. No upfront payment or automatic charge.</p><a class="btn btn-primary" href="<?= e(url('/web-hosting/spark-trial')) ?>">Apply for a free trial</a><?php else: ?><p>Check availability of the Spark trial.</p><a class="btn btn-outline-secondary" href="<?= e(url('/web-hosting/spark-trial')) ?>">Check trial availability</a><?php endif; ?>
    <?php if (new \DateTimeImmutable() < new \DateTimeImmutable('2027-01-30T00:00:00+05:30')): ?>
      <p class="mt-3 mb-0">Planning your first website? <a href="<?= e(url('/republic-day-offer')) ?>">Explore our Republic Day hosting campaign (6–29 January 2027)</a>.</p>
    <?php endif; ?>
  </section>
  <?php endif; ?>
  <section class="pml-landing-section" id="landing-pricing" aria-labelledby="landing-pricing-title">
    <div class="pml-section-head"><h2 id="landing-pricing-title"><?= $landingSlug === 'starter-hosting' ? 'Check ₹500 annual starter availability' : 'Compare current hosting prices' ?></h2><p>Prices and billing periods are taken from active plans. <?= e($taxNote ?? '') ?> Check the full features and renewal terms before ordering.</p></div>
    <?php if (!empty($landingPlans)): ?>
    <div class="pml-plan-grid">
      <?php foreach ($landingPlans as $plan): ?>
      <article class="pml-plan-card">
        <h3><?= e($plan['name']) ?></h3>
        <p class="pml-price"><span class="currency-amount" data-inr-price="<?= e((string) $plan['price']) ?>"><?= e(money($plan['price'])) ?></span><small> / <?= e(duration_label($plan['duration_value'], $plan['duration_unit'])) ?></small></p>
        <ul><?php foreach (array_slice($plan['feature_list'], 0, 3) as $feature): ?><li><?= e($feature) ?></li><?php endforeach; ?></ul>
        <a class="btn btn-primary" href="<?= e(url('/checkout/' . $plan['id'])) ?>">Choose <?= e($plan['name']) ?></a>
      </article>
      <?php endforeach; ?>
    </div>
    <?php elseif ($landingSlug === 'starter-hosting'): ?>
      <p>The ₹500 annual starter offer is not currently confirmed in our active plans.</p>
    <?php else: ?><p>No shared hosting plans are currently listed. Contact us to discuss availability.</p><?php endif; ?>
    <p class="mt-3"><a href="<?= e(url('/web-hosting')) ?>#web-hosting-plans">See full plan comparison and all features</a></p>
  </section>
  <?php if ($campaign): ?>
  <section class="pml-landing-section pml-season-examples" aria-labelledby="seasonal-ideas-title">
    <div class="pml-section-head">
      <h2 id="seasonal-ideas-title">What will you start?</h2>
      <p>Ideas for small informational or portfolio websites. Website design and setup are quoted separately.</p>
    </div>
    <div class="pml-season-grid">
      <?php foreach ($campaign['examples'] as [$icon, $heading, $copy]): ?>
      <article class="pml-season-example">
        <div class="pml-season-mini" aria-hidden="true"><div class="pml-season-mini-browser"><span></span><span></span><span></span></div><div class="pml-season-mini-body"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="<?= e($campaignIcons[$icon]) ?>"/></svg><div class="pml-season-mini-lines"><span></span><span></span><span></span></div></div></div>
        <h3><?= e($heading) ?></h3><p><?= e($copy) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
  <section class="pml-landing-section pml-why-panel" aria-labelledby="landing-why">
    <div><h2 id="landing-why"><?= e($whyTitle) ?></h2></div>
    <p><?= e($whyCopy) ?></p>
  </section>
  <section class="pml-landing-section" aria-labelledby="landing-what">
    <h2 id="landing-what">What to look for in your hosting plan</h2>
    <div class="pml-feature-grid">
      <?php foreach ($landing[4] as $i => [$heading, $copy]): ?>
        <div class="pml-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= e($icons[$i]) ?>"/></svg><h3 class="h5"><?= e($heading) ?></h3><p class="mb-0"><?= e($copy) ?></p></div>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="pml-landing-section" aria-labelledby="landing-where">
    <h2 id="landing-where">Where this hosting fits</h2>
    <div class="pml-use-grid">
      <?php foreach ($uses as $use): ?><div class="pml-use"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M3 9h18M8 14l3 3 5-5"/></svg><h3 class="h6 mb-0"><?= e($use) ?></h3></div><?php endforeach; ?>
    </div>
    <p class="mt-3">Confirm plan resources and application compatibility before ordering.</p>
  </section>
  <section class="pml-landing-section" aria-labelledby="landing-steps">
    <h2 id="landing-steps">How to get started</h2>
    <ol class="pml-step-grid"><?php foreach (\App\Services\HostingLandingPages::JOURNEYS[$landingSlug] as [$step, $copy]): ?><li><h3><?= e($step) ?></h3><p><?= e($copy) ?></p></li><?php endforeach; ?></ol>
  </section>
  <section class="marketing-plans pml-faq-layout">
    <div class="marketing-section-heading"><h2>Frequently asked questions</h2></div>
    <div><?php foreach ($landing[5] as [$question, $answer]): ?><details class="pml-faq"><summary><?= e($question) ?></summary><p><?= e($answer) ?></p></details><?php endforeach; ?></div>
  </section>
  <?php $insightServicePath = '/web-hosting/' . $landingSlug; require BASE_PATH . '/app/Views/partials/service-insights.php'; ?>
  <section class="pml-landing-section">
    <h2>Related hosting services</h2>
    <div class="pml-link-grid"><?php foreach (\App\Services\HostingLandingPages::PAGES as $slug => $page): if ($slug === $landingSlug) continue; ?><a href="<?= e(url('/web-hosting/' . $slug)) ?>"><?= e($page[0]) ?> <span aria-hidden="true">→</span></a><?php endforeach; ?><a href="<?= e(url('/cloud')) ?>">Cloud hosting <span aria-hidden="true">→</span></a></div>
  </section>
  <section class="pml-why-panel pml-landing-section"><div><h2>Ready to get started?</h2><p>Choose a plan or tell us what you need.</p></div><div class="store-hero-actions"><a class="btn btn-primary" href="#landing-pricing" data-pml-hosting-cta="compare">See current prices</a><a class="btn btn-outline-light" href="<?= e($discussUrl) ?>">Discuss requirements</a></div></section>
</article>

<?php require BASE_PATH . '/app/Views/store/currency-display.php'; ?>
