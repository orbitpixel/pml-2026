<div class="design-services-page">
  <section class="public-page-hero">
    <p class="site-eyebrow"><span></span> DESIGN SERVICES</p>
    <h1>Design for what<br><em>you’re building.</em></h1>
    <p>From visual identity and digital experiences to detailed engineering models, we help turn ideas into clear, considered designs that are ready for what comes next.</p>
    <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss a design project</a>
  </section>

  <section class="design-capabilities" aria-labelledby="design-services-title">
    <div class="design-capabilities-heading">
      <div>
        <p class="site-eyebrow"><span></span> OUR CAPABILITIES</p>
        <h2 id="design-services-title">Ideas take<br><em>many forms.</em></h2>
      </div>
      <p>One design partner for the visual, digital and engineered parts of your next project.</p>
    </div>
    <div class="design-capabilities-grid">
      <?php foreach ([
          ['01', 'VISUAL COMMUNICATION', 'Graphics Design', 'Visual assets and communication design for brands, campaigns, products and presentations.'],
          ['02', 'DIGITAL PRODUCTS', 'Web & Application Design', 'Thoughtful websites and application interfaces shaped around real user needs, clear journeys and your product goals.'],
          ['03', 'DIGITAL ENGINEERING', 'CAD & CATIA', 'Computer-aided design and CATIA modelling support for parts, assemblies and engineering concepts.'],
          ['04', 'PRODUCT ENGINEERING', 'Mechanical Design', 'Mechanical components and assemblies designed with function, fit, materials and manufacturing requirements in mind.'],
          ['05', 'BUILT ENVIRONMENT', 'Civil & Structural Design', 'Civil and structural design support for spaces and structures, with attention to practical requirements and coordination.'],
          ['06', 'MOBILITY', 'Automotive Design', 'Automotive concepts and design development for vehicle components, interiors, exteriors and related systems.'],
          ['07', 'PRODUCTION SYSTEMS', 'Industrial & Manufacturing Design', 'Product and production-focused design that considers processes, usability, components and how things are made.'],
      ] as [$number, $category, $title, $description]): ?>
        <article class="design-capability">
          <span class="design-capability-number"><?= e($number) ?></span>
          <div class="design-capability-copy">
            <span class="design-capability-category"><?= e($category) ?></span>
            <h3><?= e($title) ?></h3>
            <p><?= e($description) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="public-page-closing marketing-closing">
    <p class="site-eyebrow">HAVE A DESIGN PROJECT?</p>
    <h2>Let’s shape your idea.</h2>
    <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
  </section>
</div>
