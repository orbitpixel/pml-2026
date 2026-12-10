<div class="go-live-page">
  <section class="go-live-hero">
    <div class="go-live-hero-copy">
      <p class="site-eyebrow"><span></span> INFRASTRUCTURE &amp; DEPLOYMENT</p>
      <h1>Website deployment.<br><em>From server to production.</em></h1>
      <p class="go-live-hero-description">Your application is ready. Now it needs somewhere reliable to run. We help you choose, configure, deploy and support the infrastructure behind your digital product.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss your setup</a>
        <a class="store-text-link" href="#infrastructure-solutions">Explore infrastructure <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="go-live-system" aria-label="Application infrastructure diagram">
      <div class="go-live-system-core">
        <span>INFRASTRUCTURE / CORE</span>
        <strong>APP</strong>
        <small><i></i> SYSTEM ONLINE</small>
      </div>
      <ul>
        <li>DB</li>
        <li>API</li>
        <li>WEB</li>
        <li>HOST</li>
      </ul>
      <div class="go-live-system-status"><span>DEPLOYMENT STATUS</span><strong><i></i> READY FOR PRODUCTION</strong></div>
    </aside>
  </section>

  <section class="go-live-intro">
    <p class="site-eyebrow">GO LIVE</p>
    <h2>Infrastructure shouldn’t<br><em>be another problem.</em></h2>
    <p>Whether you are launching a new website, deploying an application or looking for reliable infrastructure, we help you get from development to production without unnecessary complexity.</p>
  </section>

  <section class="go-live-solutions" id="infrastructure-solutions">
    <div class="go-live-solutions-heading">
      <p class="site-eyebrow"><span></span> INFRASTRUCTURE SOLUTIONS</p>
      <h2>Everything you need to go live.</h2>
      <p>Choose the infrastructure and support that fits your application, business and budget.</p>
    </div>
    <div class="go-live-solutions-grid">
      <?php foreach ([
          ['01', 'SERVER', 'Servers for Sale', 'Infrastructure for businesses that need dedicated computing resources for websites, applications or internal systems.', 'Explore servers'],
          ['02', 'USED', 'Pre-Owned Servers', 'Cost-conscious infrastructure options for businesses looking for capable hardware without the cost of buying everything new.', 'View options'],
          ['03', 'HOST', 'Hosting', 'Hosting infrastructure for websites and applications with practical support for deployment and ongoing operation.', 'Explore hosting'],
          ['04', 'DEPLOY', 'Application Deployment', 'Take your website or application from development to a production environment with the right deployment setup.', 'Deployment support'],
          ['05', 'CONFIG', 'Server Configuration', 'Configure the required environment for websites, APIs, databases and application workloads.', 'Configure infrastructure'],
          ['06', 'SUPPORT', 'Infrastructure Support', 'Get technical support for your server, hosting environment and deployed applications when you need help after launch.', 'Talk to us'],
      ] as [$number, $label, $title, $description, $linkLabel]): ?>
        <article class="go-live-solution-card">
          <div class="go-live-solution-meta"><span><?= e($number) ?></span><span><?= e($label) ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($description) ?></p>
          <a href="<?= e(url('/lets-discuss')) ?>"><?= e($linkLabel) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="go-live-flow">
    <div class="go-live-flow-heading">
      <p class="site-eyebrow">FROM CODE TO PRODUCTION</p>
      <h2>Your product.<br><em>Our infrastructure thinking.</em></h2>
      <p>Going live isn’t just about putting files on a server. The environment needs to support the application, database, APIs and the way you expect to use it.</p>
      <a class="marketing-inline-link" href="<?= e(url('/lets-discuss')) ?>">Discuss your setup</a>
    </div>
    <ol class="go-live-flow-steps">
      <?php foreach ([
          ['01', 'CODE', 'Application'],
          ['02', 'SERVER', 'Infrastructure'],
          ['03', 'DEPLOY', 'Production'],
          ['04', 'LIVE', 'Running'],
      ] as [$number, $label, $description]): ?>
        <li><span><?= e($number) ?></span><div><strong><?= e($label) ?></strong><small><?= e($description) ?></small></div></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="go-live-support">
    <div>
      <p class="site-eyebrow"><span></span> INFRASTRUCTURE SUPPORT</p>
      <h2>What can we help you run?</h2>
      <p>Infrastructure and deployment help for the applications and services your team relies on.</p>
    </div>
    <ul>
      <?php foreach (['Websites', 'Web Applications', 'Mobile APIs', 'Databases', 'WordPress', 'React Applications', 'PHP Applications', 'AI Applications'] as $workload): ?>
        <li><?= e($workload) ?></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="go-live-why">
    <div>
      <p class="site-eyebrow">WHY GO LIVE</p>
      <h2>Launching is only<br><em>the beginning.</em></h2>
    </div>
    <div class="go-live-why-grid">
      <?php foreach ([
          ['01', 'Practical Infrastructure', 'Infrastructure decisions based on what your application actually needs.'],
          ['02', 'Deployment Support', 'Help getting your application from development into a working production environment.'],
          ['03', 'Ongoing Technical Support', 'Infrastructure problems don’t always happen during development. Get help when they happen in production too.'],
      ] as [$number, $title, $description]): ?>
        <article><span><?= e($number) ?></span><div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div></article>
      <?php endforeach; ?>
    </div>
  </section>

  <?php $insightServicePath = '/website-deployment'; require BASE_PATH . '/app/Views/partials/service-insights.php'; ?>
  <section class="go-live-closing">
    <div>
      <p class="site-eyebrow">READY TO LAUNCH?</p>
      <h2>Let’s get your<br>product <em>live.</em></h2>
    </div>
    <div>
      <p>Tell us what you’re building, what you’re running and where you want to go.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
