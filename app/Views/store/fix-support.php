<div class="fix-support-page">
  <section class="fix-support-hero">
    <div class="fix-support-hero-copy">
      <p class="site-eyebrow"><span></span> WEBSITE &amp; APPLICATION SUPPORT</p>
      <h1>Website maintenance &amp; support.<br><em>We fix what’s broken.</em></h1>
      <p class="fix-support-hero-description">Websites slow down. Applications break. Old code becomes difficult to maintain. Bugs appear where nobody expected them. We investigate the problem, fix it and help make the product more reliable.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss a problem</a>
        <a class="store-text-link" href="#fix-services">Explore support <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="fix-support-terminal" aria-label="Example troubleshooting session">
      <div class="fix-support-terminal-top"><span></span><span></span><span></span><small>PML / DIAGNOSTICS</small></div>
      <div class="fix-support-terminal-lines" aria-hidden="true">
        <p><span>$</span> inspect application</p>
        <p class="fix-support-terminal-error">ERROR: unexpected response</p>
        <p><span>$</span> diagnose --system</p>
        <p class="fix-support-terminal-warning">3 issues detected</p>
        <p><span>$</span> fix --production</p>
        <p class="fix-support-terminal-success">✓ system restored</p>
        <p><span>$</span> <i></i></p>
      </div>
      <ul><li>BUG</li><li>FIX</li><li>LIVE</li></ul>
    </aside>
  </section>

  <section class="fix-support-intro">
    <p class="site-eyebrow">FIX SUPPORT</p>
    <h2>Don’t replace everything<br><em>because something broke.</em></h2>
    <p>Sometimes the right solution isn’t rebuilding the entire product. It is understanding what already exists, identifying the real problem and fixing it properly.</p>
  </section>

  <section class="fix-support-services" id="fix-services">
    <div class="fix-support-services-heading">
      <p class="site-eyebrow"><span></span> WHAT WE FIX</p>
      <h2>Problems don’t always need a rebuild.</h2>
      <p>From a single production bug to ongoing technical support, we work with the system you already have.</p>
    </div>
    <div class="fix-support-services-grid">
      <?php foreach ([
          ['01', 'WEB', 'Website Fixes', 'Broken layouts, frontend issues, CMS problems, JavaScript errors, compatibility issues and other website problems.', 'Fix my website'],
          ['02', 'APP', 'Application Fixes', 'Diagnose and resolve issues in web applications, APIs, dashboards and business systems.', 'Fix my application'],
          ['03', 'LEGACY', 'Legacy Systems', 'Work through older applications and codebases that still run important business operations.', 'Discuss legacy support'],
          ['04', 'SPEED', 'Performance Problems', 'Investigate slow pages, inefficient frontend code, heavy applications and performance bottlenecks.', 'Improve performance'],
          ['05', 'UI/UX', 'UI / UX Problems', 'Address interfaces that are difficult to use, inconsistent components, poor information hierarchy and outdated experiences.', 'Improve UI / UX'],
          ['06', 'SUPPORT', 'Ongoing Support', 'Keep your website or application running with ongoing maintenance, troubleshooting and technical support.', 'Get support'],
      ] as [$number, $label, $title, $description, $linkLabel]): ?>
        <article class="fix-support-service-card">
          <div class="fix-support-service-meta"><span><?= e($number) ?></span><span><?= e($label) ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($description) ?></p>
          <a href="<?= e(url('/lets-discuss')) ?>"><?= e($linkLabel) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="fix-support-approach" aria-labelledby="fix-support-approach-title">
    <div class="fix-support-approach-heading">
      <p class="site-eyebrow">OUR APPROACH</p>
      <h2 id="fix-support-approach-title">Find the problem.<br><em>Fix the cause.</em></h2>
      <p>The objective is to understand why the problem happened and address it at the right level—not simply hide an error.</p>
    </div>
    <ol class="fix-support-approach-steps">
      <?php foreach ([
          ['Understand', 'Understand the product, environment and symptoms.'],
          ['Diagnose', 'Trace the issue through the application, code, infrastructure or user flow.'],
          ['Fix', 'Implement the appropriate solution without unnecessary changes.'],
          ['Validate', 'Test the fix and check that the original problem is resolved.'],
          ['Support', 'Help maintain the product after the immediate issue is resolved.'],
      ] as $index => [$title, $description]): ?>
        <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="fix-support-technology">
    <div>
      <p class="site-eyebrow"><span></span> TECHNOLOGY</p>
      <h2>We work across the stack.</h2>
      <p>Support for the technologies behind websites, applications and connected services.</p>
    </div>
    <ul>
      <?php foreach (['HTML / CSS', 'JavaScript', 'React', 'Next.js', 'PHP', 'WordPress', 'MySQL', 'REST APIs', 'React Native', 'AWS', 'Git', 'CI / CD'] as $technology): ?>
        <li><?= e($technology) ?></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="fix-support-options">
    <?php foreach ([
        ['ONE-TIME', 'Need a specific problem fixed?', 'Bring us the issue. We’ll investigate and work towards a practical fix.', 'Discuss a problem'],
        ['ONGOING', 'Need someone to maintain it?', 'Get continuing technical assistance for your website or application.', 'Discuss support'],
        ['NOT SURE?', 'Don’t know what’s wrong?', 'Start with the symptoms and we’ll help determine where to look.', 'Start a conversation'],
    ] as [$label, $title, $description, $linkLabel]): ?>
      <article><span><?= e($label) ?></span><h3><?= e($title) ?></h3><p><?= e($description) ?></p><a href="<?= e(url('/lets-discuss')) ?>"><?= e($linkLabel) ?></a></article>
    <?php endforeach; ?>
  </section>

  <?php $insightServicePath = '/website-maintenance-support'; require BASE_PATH . '/app/Views/partials/service-insights.php'; ?>
  <section class="fix-support-closing">
    <div>
      <p class="site-eyebrow">SOMETHING ISN’T WORKING?</p>
      <h2>Let’s find out<br><em>what’s wrong.</em></h2>
    </div>
    <div>
      <p>Tell us what happened, what you’ve tried and what you need to get working again.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
