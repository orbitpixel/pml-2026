<div class="saas-page">
  <section class="saas-hero">
    <div class="saas-hero-copy">
      <p class="site-eyebrow"><span></span> SAAS PRODUCT DEVELOPMENT</p>
      <h1>Build a SaaS product<br><em>ready to scale.</em></h1>
      <p class="saas-hero-description">We design and develop secure, maintainable SaaS platforms for ambitious businesses—from the first working product through subscriptions, integrations, analytics and ongoing growth.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss your SaaS product</a>
        <a class="store-text-link" href="#saas-services">Explore SaaS services <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="saas-system" aria-label="SaaS platform capabilities">
      <div class="saas-system-top">
        <span>PRODUCT / PLATFORM</span>
        <small><i></i> SYSTEM LIVE</small>
      </div>
      <div class="saas-system-grid" aria-hidden="true">
        <div><strong>AUTH</strong><span>Secure access</span></div>
        <div><strong>API</strong><span>Integrations</span></div>
        <div><strong>DATA</strong><span>Insights</span></div>
        <div><strong>BILL</strong><span>Subscriptions</span></div>
      </div>
    </aside>
  </section>

  <section class="saas-intro">
    <p class="site-eyebrow">FROM IDEA TO PLATFORM</p>
    <h2>One product.<br><em>Every business workflow.</em></h2>
    <p>A SaaS product needs more than a polished interface. We build the application, customer experience, administration tools and technical foundation that work together.</p>
  </section>

  <section class="saas-services" id="saas-services">
    <div class="saas-services-heading">
      <div>
        <p class="site-eyebrow"><span></span> SAAS DEVELOPMENT SERVICES</p>
        <h2>Build the complete platform.</h2>
      </div>
      <p>Practical engineering for new SaaS products, existing applications and products that need to scale.</p>
    </div>
    <div class="saas-services-grid">
      <?php foreach ([
          ['01', 'PRODUCT', 'SaaS MVP Development', 'Turn an initial idea into a focused, usable product with the core workflows needed to test, launch and learn.'],
          ['02', 'MULTI-TENANT', 'Multi-Tenant Architecture', 'Design isolated customer workspaces, permissions and data models that support growth without unnecessary complexity.'],
          ['03', 'ACCOUNT', 'Authentication & Accounts', 'Secure sign-up, login, roles, password recovery, team access and customer account management.'],
          ['04', 'SUBSCRIPTIONS', 'Billing & Subscriptions', 'Plans, trials, upgrades, cancellations, invoicing, payment gateways and automated renewal workflows.'],
          ['05', 'SYSTEM', 'API & Integrations', 'Connect your SaaS product with payment providers, CRM tools, email, automation systems and third-party platforms.'],
          ['06', 'GROWTH', 'Dashboards & Analytics', 'Give customers and teams useful views of activity, performance, revenue, usage and operational health.'],
          ['07', 'QUALITY', 'Modernization & Scaling', 'Improve an existing SaaS codebase, separate services, address bottlenecks and prepare the product for higher demand.'],
          ['08', 'SUPPORT', 'Maintenance & Support', 'Ongoing fixes, security updates, feature development, monitoring support and technical improvements.'],
      ] as [$number, $label, $title, $description]): ?>
        <article class="saas-service-card">
          <div class="saas-service-meta"><span><?= e($number) ?></span><span><?= e($label) ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($description) ?></p>
          <a href="<?= e(url('/lets-discuss')) ?>">Discuss this service</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="saas-stack">
    <div>
      <p class="site-eyebrow"><span></span> PLATFORM FOUNDATION</p>
      <h2>Designed for<br><em>real operations.</em></h2>
    </div>
    <div class="saas-stack-grid">
      <?php foreach ([
          ['01', 'Customer Portal', 'Simple, secure experiences for accounts, subscriptions and everyday product use.'],
          ['02', 'Admin Workspace', 'Operational tools for customers, orders, billing, permissions and support.'],
          ['03', 'Secure Backend', 'Reliable APIs, validated workflows and controlled access to business data.'],
          ['04', 'Production Ready', 'Deployment, monitoring, backups, updates and support for a dependable release.'],
      ] as [$number, $title, $description]): ?>
        <article><span><?= e($number) ?></span><h3><?= e($title) ?></h3><p><?= e($description) ?></p></article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="saas-process">
    <div class="saas-process-heading">
      <p class="site-eyebrow">HOW WE WORK</p>
      <h2>Build in stages.<br><em>Learn and improve.</em></h2>
    </div>
    <ol>
      <?php foreach ([
          ['Discover', 'Define users, workflows, priorities and the commercial model.'],
          ['Design', 'Shape the product experience, architecture and delivery plan.'],
          ['Develop', 'Build and test usable capabilities in focused iterations.'],
          ['Launch', 'Prepare the platform, deployment, data and support process.'],
          ['Scale', 'Improve performance, integrations and features as demand grows.'],
      ] as $index => [$title, $description]): ?>
        <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <?php $insightServicePath = '/saas'; require BASE_PATH . '/app/Views/partials/service-insights.php'; ?>
  <section class="saas-closing">
    <div>
      <p class="site-eyebrow">HAVE A SAAS IDEA?</p>
      <h2>Let’s build the<br><em>platform behind it.</em></h2>
    </div>
    <div>
      <p>Tell us what you are creating, who it serves and the first problem you need to solve.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
