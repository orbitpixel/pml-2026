<section class="marketing-hero">
  <div class="marketing-hero-box">
    <div class="marketing-hero-copy">
      <p class="site-eyebrow"><span></span> SHARED HOSTING <i></i> CLOUD <i></i> SOFTWARE DEVELOPMENT</p>
      <h1>Big ambitions.<br>Small hosting<br><em>bills.</em></h1>
      <p class="marketing-hero-description">Affordable web hosting for small businesses, creators and startups in India and the USA. Launch a WordPress website, explore pay-as-you-go cloud servers or plan your next application deployment with Paper Mug Lab.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/web-hosting')) ?>">Explore Hosting</a>
        <a class="store-text-link" href="#services">Explore solutions <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="marketing-hero-aside" aria-label="How we help">
      <span>PML / SYSTEM</span>
      <strong>01—03</strong>
      <ul><li>Host your website</li><li>Scale with cloud servers</li><li>Build custom software</li></ul>
      <span class="marketing-aside-foot">HOST / BUILD / SCALE</span>
    </aside>
  </div>
</section>

<section class="marketing-intro">
  <p class="site-eyebrow">01 / WHAT WE DO</p>
  <div><h2>Host. Build. Scale.<br><em>On your terms.</em></h2></div>
  <p>From your first website to your next cloud application, choose affordable shared hosting, usage-based cloud infrastructure or professional software development.</p>
</section>

<section class="marketing-problem">
  <div><p class="site-eyebrow">THE PROBLEM</p><h2>Choose hosting that fits your ambitions.</h2></div>
  <div class="marketing-problem-copy">
    <h3>Start small. Scale when you need to.</h3>
    <p>Choose a shared hosting plan for your website or discuss pay-as-you-go cloud servers for more demanding workloads. Our development services help when you need a custom solution.</p>
    <a class="marketing-inline-link" href="<?= e(url('/lets-discuss')) ?>">Discuss cloud servers <span aria-hidden="true">&rarr;</span></a>
  </div>
</section>

<section class="marketing-expertise" id="services">
  <div class="marketing-expertise-heading">
    <p class="site-eyebrow"><span></span> TECHNICAL EXPERTISE</p>
    <h2>Serious technology.<br><em>Without the extra noise.</em></h2>
    <p>From user-facing interfaces to application logic and deployment, get practical help across the product stack.</p>
  </div>
  <div class="marketing-expertise-content">
    <div class="marketing-stack-list">
      <?php foreach ([
          ['01', 'Shared Hosting', 'Affordable website hosting'],
          ['02', 'Cloud Servers', 'Pay-as-you-go infrastructure'],
          ['03', 'Development', 'Web applications & software'],
          ['04', 'Support', 'Deployment & maintenance'],
      ] as [$number, $title, $detail]): ?>
        <article class="marketing-stack-item"><span><?= e($number) ?></span><div><strong><?= e($title) ?></strong><small><?= e($detail) ?></small></div></article>
      <?php endforeach; ?>
    </div>
    <div class="marketing-tech-stack">
      <span class="marketing-mono-label">CORE TECHNOLOGIES / USED IN OUR PRODUCTS</span>
      <div class="marketing-tech-chips">
        <?php foreach (['PHP', 'MySQL', 'JavaScript', 'HTML & CSS', 'REST APIs', 'Payment integrations'] as $technology): ?>
          <span><?= e($technology) ?></span>
        <?php endforeach; ?>
      </div>
      <a class="marketing-inline-link" href="<?= e(url('/work')) ?>">Explore our work</a>
    </div>
  </div>
  <div class="marketing-capability-strip">
    <?php foreach ([
        ['Product', 'UI · UX · Architecture'],
        ['Engineering', 'Code · APIs · Systems'],
        ['Infrastructure', 'Hosting · Deployment · Support'],
        ['AI', 'Build · Review · Improve'],
    ] as [$title, $detail]): ?>
      <div><strong><?= e($title) ?></strong><span><?= e($detail) ?></span></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="marketing-process">
  <div class="marketing-process-heading"><p class="site-eyebrow">OUR PROCESS</p><h2>A straightforward way<br>to get things done.</h2></div>
  <ol>
    <?php foreach ([
        ['Understand', 'Get to know the product, the problem and the business goal.'],
        ['Plan', 'Agree on a practical product and technical approach.'],
        ['Build / Fix', 'Design, develop or repair the parts that need attention.'],
        ['Test', 'Check the work for functionality, quality and fit.'],
        ['Go Live', 'Prepare and deploy the product into its intended environment.'],
        ['Support', 'Keep improving and maintaining the product after release.'],
    ] as $i => [$title, $description]): ?>
      <li><span><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div></li>
    <?php endforeach; ?>
  </ol>
</section>

<section class="marketing-work">
  <div class="marketing-work-heading">
    <div><p class="site-eyebrow">SELECTED PROJECT TYPES / WEB · MOBILE · API</p><h2>Built around<br><em>real workflows.</em></h2></div>
    <p>Examples of product challenges our team can help solve. Specific client names and outcomes are shared only when verified and approved.</p>
  </div>
  <div class="marketing-work-grid">
    <?php foreach ([
        ['01', 'OPERATIONS / MOBILE · WEB · API', 'Service operations platform', 'A workflow concept connecting intake, status tracking and customer updates for teams working in the field.', ['Mobile', 'Web', 'API']],
        ['02', 'BUSINESS / COMMUNICATION', 'Internal communication system', 'A business messaging concept focused on account access, internal communication and team workflows.', ['Web', 'Authentication', 'Workflows']],
        ['03', 'CUSTOMER SYSTEMS / CRM', 'Customer management platform', 'A connected workspace concept for customer information, everyday processes and operational records.', ['CRM', 'Business data', 'Web']],
    ] as [$number, $label, $title, $description, $tags]): ?>
      <article class="marketing-work-card">
        <div class="marketing-work-card-top"><span><?= e($number) ?> / <?= e($label) ?></span></div>
        <div class="marketing-work-visual" aria-hidden="true"><div class="marketing-work-visual-window"><i></i><i></i><i></i><div class="marketing-work-visual-lines"><b></b><b></b><b></b></div></div></div>
        <h3><?= e($title) ?></h3><p><?= e($description) ?></p>
        <div class="marketing-work-tags"><?php foreach ($tags as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="marketing-why">
  <div><p class="site-eyebrow">WHY PAPER MUG LAB</p><h2>One technical team.<br><em>From idea to ongoing support.</em></h2></div>
  <div class="marketing-why-grid">
    <?php foreach ([
        ['Engineering first', 'Build working software with an approach your team can understand and maintain.'],
        ['Fix what exists', 'Assess and improve an existing product before assuming it needs a full rebuild.'],
        ['Design meets development', 'Connect the user experience to the engineering that makes it work.'],
        ['Support after launch', 'Plan for maintenance and future changes—not just the first release.'],
    ] as $i => [$title, $description]): ?>
      <article><span>+</span><div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div></article>
    <?php endforeach; ?>
  </div>
</section>

<section class="marketing-closing">
  <div><p class="site-eyebrow">LET’S BUILD SOMETHING</p><h2>Have something to build?<br>Something to fix?<br><em>Let’s talk.</em></h2></div>
  <div class="marketing-closing-action"><p>Tell us what you’re working on. We’ll help you work out a sensible next step.</p><a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a></div>
</section>
