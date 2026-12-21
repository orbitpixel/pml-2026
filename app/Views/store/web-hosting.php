<article class="web-hosting-page pml-hosting-v2">
  <header class="marketing-hero pml-minimal-hero"><div class="marketing-hero-box"><div class="marketing-hero-copy">
    <h1>Affordable web hosting<br><em>plans in India.</em></h1>
    <p class="marketing-hero-description">Affordable web hosting plans in India. Start small and grow with Paper Mug Lab. Compare our current shared hosting plans, billing periods, and included features. Choose a plan to see the order details and applicable taxes before checkout.</p>
    <div class="store-hero-actions"><a class="btn btn-primary" href="#web-hosting-plans" data-pml-hosting-cta="compare">Compare hosting plans</a></div>
    </div><div class="pml-hero-art"><svg viewBox="0 0 420 340" fill="none" role="img" aria-label="Three shared hosting server layers"><circle cx="210" cy="166" r="139" fill="#ffc36b"/><circle cx="210" cy="166" r="154" stroke="#b89b70" stroke-dasharray="3 8"/><g stroke="#191b1f" stroke-width="3" stroke-linejoin="round"><path d="m83 204 127-58 127 58-127 62z" fill="#fff9ed"/><path d="M83 204v25l127 62 127-62v-25l-127 62z" fill="#191b1f"/><path d="m83 154 127-58 127 58-127 62z" fill="#fff9ed"/><path d="M83 154v25l127 62 127-62v-25l-127 62z" fill="#191b1f"/><path d="m83 104 127-58 127 58-127 62z" fill="#fff9ed"/><path d="M83 104v25l127 62 127-62v-25l-127 62z" fill="#191b1f"/></g></svg></div></div>
  </header>

  <?php require BASE_PATH . '/app/Views/store/hosting-subscriptions.php'; ?>

  <style>
    .hosting-comparison-wrap { border: 1px solid var(--bs-border-color, #ddd); border-radius: 16px; overflow: visible; }
    .hosting-comparison-table { width: 100%; min-width: 0; table-layout: fixed; border-collapse: separate; border-spacing: 0; font-size: .875rem; color: inherit; }
    .hosting-comparison-table th, .hosting-comparison-table td { padding: 1rem .85rem; border-bottom: 1px solid var(--bs-border-color, #ddd); text-align: center; vertical-align: middle; }
    .hosting-comparison-table th:first-child { text-align: left; padding-left: 1.25rem; }
    .hosting-comparison-table thead th { background: rgba(128,128,128,.07); font-weight: 800; letter-spacing: .04em; }
    .hosting-comparison-table thead th:nth-child(2) { border-top: 3px solid #0d9488; }
    .hosting-comparison-table thead th:nth-child(3) { border-top: 3px solid #d97706; }
    .hosting-comparison-table thead th:nth-child(4) { border-top: 3px solid #6366f1; }
    .hosting-comparison-table thead th:nth-child(5) { border-top: 3px solid #0e7490; }
    .hosting-comparison-table tbody tr:nth-child(even) { background: rgba(128,128,128,.045); }
    .hosting-comparison-table tbody tr:hover { background: rgba(13,148,136,.07); }
    .hosting-comparison-table tbody tr:last-child > * { border-bottom: 0; }
    .hosting-comparison-check { display: inline-grid; place-items: center; width: 28px; height: 28px; border-radius: 50%; background: rgba(13,148,136,.13); color: inherit; font-weight: 800; }
    .hosting-comparison-unavailable { font-size: .75rem; opacity: .75; }
    .hosting-comparison-retention { display: inline-block; padding: .3rem .65rem; border-radius: 20px; background: rgba(99,102,241,.12); font-weight: 600; }
    .hosting-comparison-meter { display: flex; gap: 4px; justify-content: center; margin: .4rem auto 0; max-width: 76px; }
    .hosting-comparison-meter i { flex: 1; height: 5px; border-radius: 3px; background: currentColor; opacity: .15; }
    .hosting-comparison-meter i.is-active { background: #0d9488; opacity: 1; }
    .hosting-comparison-table th, .hosting-comparison-table td { overflow-wrap: anywhere; }
    .hosting-comparison-table th:first-child { width: 28%; }
    @media (max-width: 767.98px) {
      .hosting-comparison-table { font-size: .75rem; }
      .hosting-comparison-table th, .hosting-comparison-table td { padding: .65rem .3rem; }
      .hosting-comparison-table th:first-child { padding-left: .5rem; }
      .hosting-comparison-table thead th { letter-spacing: 0; }
      .hosting-comparison-retention { padding: .2rem .25rem; }
      .hosting-comparison-unavailable { font-size: inherit; }
      .hosting-comparison-meter { gap: 2px; }
    }
  </style>
  <section class="marketing-plans" aria-labelledby="hosting-comparison-title">
    <div class="marketing-section-heading">
      <div>
        
        <h2 id="hosting-comparison-title">Advanced hosting features.</h2>
        <p>Compare backup options, developer tools, security and resource tiers across our shared hosting packages. Confirm the included features in the active plan before ordering.</p>
      </div>
    </div>
    <div class="hosting-comparison-wrap" role="region" aria-labelledby="hosting-comparison-title">
      <table class="hosting-comparison-table">
        <caption class="visually-hidden">Advanced features by shared hosting package</caption>
        <thead>
          <tr>
            <th scope="col">Feature</th>
            <?php foreach (['SPARK', 'IGNITE', 'ELEVATE', 'BEYOND'] as $package): ?>
              <th scope="col"><?= e($package) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ([
              ['Automated backups', 'Weekly', 'Daily', 'Daily', 'Daily'],
              ['Backup retention', '7 days', '7 days', '14 days', '30 days'],
              ['WordPress staging', 'Not included', 'Yes', 'Yes', 'Yes'],
              ['Git deployment', 'Not included', 'Yes', 'Yes', 'Yes'],
              ['Cron jobs', 'Yes', 'Yes', 'Yes', 'Yes'],
              ['Composer support', 'Yes', 'Yes', 'Yes', 'Yes'],
              ['Malware protection', 'Yes', 'Yes', 'Yes', 'Yes'],
              ['CPU allocation', 'Basic', 'Enhanced', 'Advanced', 'Maximum'],
          ] as $values): $feature = array_shift($values); ?>
            <tr>
              <th scope="row"><?= e($feature) ?></th>
              <?php foreach ($values as $value): ?>
                <td>
                  <?php if ($value === 'Yes'): ?>
                    <span class="hosting-comparison-check" aria-hidden="true">&#10003;</span><span class="visually-hidden">Yes</span>
                  <?php elseif ($value === 'Not included'): ?>
                    <span class="hosting-comparison-unavailable">Not included</span>
                  <?php elseif ($feature === 'Backup retention'): ?>
                    <span class="hosting-comparison-retention"><?= e($value) ?></span>
                  <?php elseif ($feature === 'CPU allocation'): ?>
                    <?= e($value) ?>
                    <span class="hosting-comparison-meter" aria-hidden="true">
                      <?php $level = ['Basic' => 1, 'Enhanced' => 2, 'Advanced' => 3, 'Maximum' => 4][$value] ?? 0; ?>
                      <?php for ($bar = 1; $bar <= 4; $bar++): ?><i class="<?= $bar <= $level ? 'is-active' : '' ?>"></i><?php endfor; ?>
                    </span>
                  <?php else: ?>
                    <?= e($value) ?>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <style>
    .web-hosting-benefits-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; counter-reset: hosting-benefit; }
    .web-hosting-benefit { position: relative; isolation: isolate; overflow: hidden; counter-increment: hosting-benefit; background: var(--bs-body-bg, #fff); color: var(--bs-body-color, #212529); border: 1px solid var(--bs-border-color, #ddd); border-radius: 16px; padding: 1.5rem 1.15rem; text-align: left; min-width: 0; transition: transform .2s ease, box-shadow .2s ease; }
    .web-hosting-benefit::before { content: counter(hosting-benefit, decimal-leading-zero); position: absolute; top: 1rem; right: 1rem; font-size: .7rem; font-weight: 700; letter-spacing: .12em; opacity: .55; }
    .web-hosting-benefit::after { content: ""; position: absolute; width: 110px; height: 110px; border: 1px solid currentColor; border-radius: 50%; right: -65px; bottom: -65px; opacity: .12; z-index: -1; }
    .web-hosting-benefit svg { display: block; box-sizing: content-box; width: 30px; height: 30px; padding: 12px; border-radius: 14px; margin: 0 0 1.5rem; background: rgba(13,148,136,.12); color: #0d9488; }
    .web-hosting-benefit:nth-child(3n+2) svg { background: rgba(99,102,241,.12); color: #6366f1; }
    .web-hosting-benefit:nth-child(3n) svg { background: rgba(217,119,6,.12); color: #b45309; }
    .web-hosting-benefit h3 { font-size: 1rem; font-weight: 700; line-height: 1.35; margin: 0 0 .5rem; }
    .web-hosting-benefit p { font-size: .875rem; line-height: 1.6; margin: 0; }
    @media (hover: hover) { .web-hosting-benefit:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0,0,0,.09); } }
    @media (max-width: 1199.98px) { .web-hosting-benefits-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 991.98px) { .web-hosting-benefits-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { .web-hosting-benefits-grid { grid-template-columns: minmax(0, 1fr); } }
    @media (prefers-reduced-motion: reduce) { .web-hosting-benefit { transition: none; } .web-hosting-benefit:hover { transform: none; } }
  </style>
  <section class="marketing-plans" aria-labelledby="hosting-benefits-title">
    <div class="marketing-section-heading">
      <div><p class="site-eyebrow">BUILT FOR YOUR GROWTH</p><h2 id="hosting-benefits-title">Why choose shared hosting for your business website?</h2></div>
    </div>
    <div class="web-hosting-benefits-grid">
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="4" width="17" height="16" rx="2"/><path d="M5 9h17M1 7h2M1 11h2M1 15h2M9 13h9M9 16h6"/></svg>
        <h3>Fast website hosting</h3>
        <p>Hosting designed for responsive websites.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 9v12M12 13h5M12 17h5"/></svg>
        <h3>Powerful Enhance panel</h3>
        <p>Manage your hosting from one intuitive dashboard.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-6 5 2 2 3-3"/></svg>
        <h3>Free SSL certificates</h3>
        <p>Secure your website with encrypted HTTPS connections.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 14v-3a9 9 0 0 1 18 0v3M3 13h3v6H3zm15 0h3v6h-3zm0 6c0 2-3 3-6 3"/></svg>
        <h3>24/7 expert support</h3>
        <p>Get hosting assistance whenever you need it.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"/><path d="m6 7 4 11 3-8 3 8 3-11M4 7h5m7 0h4"/></svg>
        <h3>1-click WordPress install</h3>
        <p>Launch your WordPress website with a simple setup.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 2 9 4v6c0 5-5 9-9 10-4-1-9-5-9-10V6zM8 12l3 3 5-5"/></svg>
        <h3>Enhanced security</h3>
        <p>Application firewall and vulnerability scanning help protect your site.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 20h18M5 16l6-6 4 4 6-10m-6 0h6v6"/></svg>
        <h3>Easy hosting upgrades</h3>
        <p>Move to a higher hosting tier as your business grows.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m6 9 4 3-4 3m7 0h5"/></svg>
        <h3>Secure SSH access</h3>
        <p>Manage supported hosting plans over an encrypted connection.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="3" width="20" height="15" rx="2"/><path d="M8 22h8m-4-4v4M9 7l-3 3 3 3m6-6 3 3-3 3"/></svg>
        <h3>PHP and MySQL support</h3>
        <p>Build dynamic websites with familiar development tools.</p>
      </div>
      <div class="web-hosting-benefit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="3" width="12" height="8" rx="1"/><rect x="10" y="14" width="12" height="8" rx="1"/><path d="M17 3h2v8m-3-3 3 3 3-3M5 14v7h2m-5-4 3-3 3 3"/></svg>
        <h3>Free website migration</h3>
        <p>Get help moving your website on eligible hosting plans.</p>
      </div>
    </div>
    <p class="small mt-3">Feature availability varies by hosting plan.</p>
  </section>

  <section class="pml-landing-section">
    <h2>Start your website in three steps</h2>
    <ol class="pml-step-grid"><li><h3>Compare plans</h3><p>Choose storage, bandwidth and email resources based on your website.</p></li><li><h3>Review your order</h3><p>Check billing period, taxes, domains and renewal terms before paying.</p></li><li><h3>Launch your site</h3><p>Connect your domain, set up HTTPS and test your website on mobile.</p></li></ol>
  </section>
  <section class="marketing-plans pml-faq-layout"><div class="marketing-section-heading"><h2>Web hosting FAQs</h2></div><div><?php foreach (['What is affordable web hosting?' => 'Shared hosting lets several websites use the same server infrastructure. Compare actual resources and total cost rather than price alone.', 'Can I buy hosting for ₹500 per year?' => 'Check our starter hosting page for the current offer. The annual ₹500 price is displayed only when a matching active plan is available.', 'Can I host a WordPress site?' => 'Compare plan-specific WordPress installation, PHP compatibility, backups and staging before ordering.', 'Are taxes and domains included?' => 'Check the plan and checkout details for applicable GST and domain registration or renewal costs.'] as $q => $a): ?><details class="pml-faq"><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?></div></section>
  <section class="marketing-plans">
    <h2>Find hosting for your needs</h2>
    <div class="pml-link-grid"><?php foreach (\App\Services\HostingLandingPages::PAGES as $slug => $page): ?><a href="<?= e(url('/web-hosting/' . $slug)) ?>"><?= e($page[0]) ?> <span aria-hidden="true">→</span></a><?php endforeach; ?><a href="<?= e(url('/cloud')) ?>">Cloud hosting</a><a href="<?= e(url('/dedicated-server')) ?>">Dedicated servers</a></div>
  </section>
  <?php $insightServicePath = '/web-hosting'; require BASE_PATH . '/app/Views/partials/service-insights.php'; ?>
  <section class="web-hosting-help" aria-labelledby="web-hosting-help-title">
    <div class="web-hosting-help-copy">
      <p class="site-eyebrow">NEED A DIFFERENT SETUP?</p>
      <h2 id="web-hosting-help-title">Need pay-as-you-go cloud servers?</h2>
      <p>For applications that need cloud infrastructure, tell us about your workload. We can discuss pay-as-you-go cloud servers, resource requirements and pricing.</p>
    </div>
    <div class="web-hosting-help-card">
      <p class="web-hosting-help-card-title">A few details help us guide you:</p>
      <ul>
        <li>What kind of website you’re building</li>
        <li>Whether you need email or server support</li>
        <li>What you’re looking to get done</li>
      </ul>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Talk to our team <span aria-hidden="true">&rarr;</span></a>
    </div>
  </section>
</article>
