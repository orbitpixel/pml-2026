<div class="blogs-page">
  <section class="blogs-hero">
    <div class="blogs-hero-copy">
      <p class="site-eyebrow"><span></span> BLOG &amp; CONTENT PLATFORM DEVELOPMENT</p>
      <h1>Build a platform<br><em>for every story.</em></h1>
      <p class="blogs-hero-description">We develop fast, searchable blog and publishing platforms that help teams create, manage, distribute and monetize valuable content.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss a content platform</a>
        <a class="store-text-link" href="#blogs-services">Explore blog services <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="blogs-system" aria-label="Publishing platform overview">
      <div class="blogs-system-header"><span>CONTENT / LIVE</span><small><i></i> PUBLISHED</small></div>
      <div class="blogs-post-list" aria-hidden="true">
        <div><span></span><strong>Latest article</strong><small>READY</small></div>
        <div><span></span><strong>Weekly edition</strong><small>SCHEDULED</small></div>
        <div><span></span><strong>Newsletter</strong><small>SENDING</small></div>
      </div>
      <div class="blogs-system-footer"><span>MONTHLY READERS</span><strong>24.8K</strong></div>
    </aside>
  </section>

  <section class="blogs-intro">
    <p class="site-eyebrow">CONTENT THAT PERFORMS</p>
    <h2>From first draft<br><em>to loyal audience.</em></h2>
    <p>Build a publishing experience that works for writers, editors, marketers and readers—not just a collection of articles.</p>
  </section>

  <section class="blogs-services" id="blogs-services">
    <div class="blogs-services-heading">
      <div>
        <p class="site-eyebrow"><span></span> BLOG DEVELOPMENT SERVICES</p>
        <h2>One platform for<br>the whole publishing cycle.</h2>
      </div>
      <p>Custom content systems for editorial teams, independent publishers, companies and subscription-based publications.</p>
    </div>
    <div class="blogs-services-grid">
      <?php foreach ([
          ['01', 'PUBLISH', 'Custom Publishing Platform', 'A flexible website for articles, categories, authors, media, search and a distinctive reading experience.'],
          ['02', 'EDIT', 'Editorial Workflow', 'Draft, review, approval, scheduling and publishing tools with roles and clear team responsibilities.'],
          ['03', 'CMS', 'Content Management', 'Manage articles, pages, media, taxonomy, reusable blocks and content relationships from a practical admin workspace.'],
          ['04', 'SEO', 'SEO & Discovery', 'Search-friendly URLs, structured metadata, sitemaps, content previews and technical performance improvements.'],
          ['05', 'AUDIENCE', 'Audience & Members', 'Reader accounts, subscriptions, saved articles, preferences, access controls and member-only content.'],
          ['06', 'EMAIL', 'Newsletters & Alerts', 'Create editions, manage subscribers and send notifications across email or in-app channels.'],
          ['07', 'MONETIZE', 'Ads & Monetization', 'Support subscriptions, paywalls, sponsored content, affiliate workflows and advertising placements.'],
          ['08', 'DATA', 'Analytics & Insights', 'Understand readership, popular topics, engagement, conversions and the performance of published content.'],
      ] as [$number, $label, $title, $description]): ?>
        <article class="blogs-service-card">
          <div class="blogs-service-meta"><span><?= e($number) ?></span><span><?= e($label) ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($description) ?></p>
          <a href="<?= e(url('/lets-discuss')) ?>">Discuss this service</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="blogs-workflow">
    <div class="blogs-workflow-heading">
      <p class="site-eyebrow">THE PUBLISHING WORKFLOW</p>
      <h2>Plan. Publish.<br><em>Learn what works.</em></h2>
    </div>
    <ol>
      <?php foreach ([
          ['Plan', 'Define topics, authors and editorial schedules'],
          ['Create', 'Write, edit and organize multimedia content'],
          ['Publish', 'Review, schedule and distribute each story'],
          ['Grow', 'Measure engagement and improve the next edition'],
      ] as $index => [$title, $description]): ?>
        <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="blogs-closing">
    <div>
      <p class="site-eyebrow">BUILD YOUR CONTENT PLATFORM</p>
      <h2>Give every story<br><em>a place to grow.</em></h2>
    </div>
    <div>
      <p>Tell us what you publish, who reads it and how your editorial or subscription workflow should work.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
