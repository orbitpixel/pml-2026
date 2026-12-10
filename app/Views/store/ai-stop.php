<div class="ai-stop-page">
  <section class="ai-stop-hero">
    <div class="ai-stop-hero-copy">
      <p class="site-eyebrow"><span></span> AI APPLICATION ENGINEERING</p>
      <h1>AI application development.<br><em>Build it. Fix it.<br>Improve it.</em></h1>
      <p class="ai-stop-hero-description">AI applications move fast. Codebases, integrations and production systems can get complicated just as quickly. We help you build AI products, fix existing ones, review AI-generated code and keep applications running.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss Your AI Project</a>
        <a class="store-text-link" href="#ai-services">Explore AI Services <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="ai-stop-system" aria-label="AI application engineering capabilities">
      <div class="ai-stop-system-core">
        <span>AI / CORE</span>
        <strong>AI</strong>
        <small><i></i> SYSTEM READY</small>
      </div>
      <ul>
        <li>BUILD</li>
        <li>FIX</li>
        <li>REVIEW</li>
        <li>SUPPORT</li>
      </ul>
    </aside>
  </section>

  <section class="ai-stop-intro">
    <p class="site-eyebrow">AI STOP</p>
    <h2>Don’t just add AI.<br><em>Build something useful with it.</em></h2>
    <p>From AI-powered products and intelligent workflows to applications created with AI coding tools, we work across the complete development lifecycle.</p>
  </section>

  <section class="ai-stop-services" id="ai-services">
    <div class="ai-stop-services-heading">
      <div>
        <p class="site-eyebrow"><span></span> WHAT WE DO / AI ENGINEERING</p>
        <h2>From first prompt<br>to <em>production-ready.</em></h2>
      </div>
      <p>Build, repair and improve AI applications with one team across the full product lifecycle.</p>
    </div>
    <div class="ai-stop-services-grid">
      <?php foreach ([
          ['01', 'Build With AI', 'Turn an idea into a working AI-powered application using modern AI models, APIs and application architecture.'],
          ['02', 'Fix Broken AI Applications', 'We investigate the code, integrations, APIs and application flow when an existing AI application is not working as expected.'],
          ['03', 'AI Code Review', 'Review applications built using AI coding tools and identify architectural, security, performance and maintainability issues.'],
          ['04', 'AI Maintenance', 'Keep your AI application updated as models, APIs and dependencies evolve, and address issues as they arise.'],
          ['05', 'AI Technical Support', 'Get technical assistance when your AI application needs troubleshooting, improvements or engineering support.'],
      ] as $index => [$number, $title, $description]): ?>
        <article class="ai-stop-service-card<?= $index === 0 ? ' ai-stop-service-featured' : '' ?>">
          <span class="ai-stop-service-number"><?= e($number) ?></span>
          <div>
            <h3><?= e($title) ?></h3>
            <p><?= e($description) ?></p>
          </div>
          <a href="<?= e(url('/lets-discuss')) ?>" aria-label="Discuss <?= e($title) ?>">Discuss</a>
        </article>
      <?php endforeach; ?>
      <article class="ai-stop-service-card ai-stop-service-contact">
        <span class="ai-stop-service-number">06</span>
        <div>
          <h3>Have a different AI problem?</h3>
          <p>Tell us what you’re trying to build, fix or improve.</p>
        </div>
        <a class="ai-stop-service-contact-action" href="<?= e(url('/lets-discuss')) ?>" aria-label="Discuss your AI project">Discuss</a>
      </article>
    </div>
  </section>

  <?php $insightServicePath = '/ai-development'; require BASE_PATH . '/app/Views/partials/service-insights.php'; ?>
  <section class="ai-stop-closing">
    <p class="site-eyebrow">AI STOP</p>
    <h2>Have an AI application<br>to build or fix?<br><em>Let’s talk.</em></h2>
    <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss Your Project</a>
  </section>
</div>
