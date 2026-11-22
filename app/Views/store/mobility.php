<div class="mobility-page">
  <section class="mobility-hero">
    <div class="mobility-hero-copy">
      <p class="site-eyebrow"><span></span> MOBILITY PLATFORM DEVELOPMENT</p>
      <h1>Software for<br><em>moving people.</em></h1>
      <p class="mobility-hero-description">We develop mobility and transportation platforms that connect customers, drivers, vehicles, fleets and operations in reliable digital experiences.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss a mobility project</a>
        <a class="store-text-link" href="#mobility-services">Explore mobility services <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="mobility-system" aria-label="Mobility platform system">
      <div class="mobility-route">
        <span class="mobility-route-point mobility-route-start"></span>
        <span class="mobility-route-line"></span>
        <span class="mobility-route-point mobility-route-end"></span>
      </div>
      <div class="mobility-system-status"><span>CURRENT JOURNEY</span><strong>IN SERVICE</strong></div>
      <div class="mobility-system-metrics">
        <div><strong>LIVE</strong><span>Tracking</span></div>
        <div><strong>FAST</strong><span>Dispatch</span></div>
        <div><strong>24/7</strong><span>Operations</span></div>
      </div>
    </aside>
  </section>

  <section class="mobility-intro">
    <p class="site-eyebrow">CONNECTED MOBILITY</p>
    <h2>From request<br><em>to arrival.</em></h2>
    <p>Build the technology behind ride booking, vehicle management, driver workflows, real-time location, payments and fleet operations.</p>
  </section>

  <section class="mobility-services" id="mobility-services">
    <div class="mobility-services-heading">
      <div>
        <p class="site-eyebrow"><span></span> MOBILITY DEVELOPMENT</p>
        <h2>One platform.<br>Every moving part.</h2>
      </div>
      <p>Customer, driver and operations software designed around live data and practical transport workflows.</p>
    </div>
    <div class="mobility-services-grid">
      <?php foreach ([
          ['01', 'RIDE', 'Ride Booking Apps', 'Create a complete passenger journey from trip search and booking through matching, payment and completion.'],
          ['02', 'FLEET', 'Fleet Management', 'Track vehicles, drivers, schedules, utilization, maintenance and operational performance in one workspace.'],
          ['03', 'DRIVER', 'Driver Applications', 'Give drivers clear trip details, navigation support, status updates, earnings and work assignment tools.'],
          ['04', 'TRACK', 'Real-Time Tracking', 'Display live vehicle positions and accurate trip or delivery status using location-enabled application workflows.'],
          ['05', 'ROUTES', 'Dispatch & Routing', 'Assign jobs, plan routes, optimize assignments and keep dispatch teams informed as conditions change.'],
          ['06', 'PAY', 'Payments & Billing', 'Support fares, invoices, wallets, refunds, payment gateways and role-based financial reporting.'],
          ['07', 'LOGISTICS', 'Transport & Delivery', 'Build booking, dispatch, proof-of-service and customer notification systems for transport operations.'],
          ['08', 'DATA', 'Mobility Analytics', 'Measure trips, capacity, service quality, vehicle activity, revenue and operational bottlenecks.'],
      ] as [$number, $label, $title, $description]): ?>
        <article class="mobility-service-card">
          <div class="mobility-service-meta"><span><?= e($number) ?></span><span><?= e($label) ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($description) ?></p>
          <a href="<?= e(url('/lets-discuss')) ?>">Discuss this service</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="mobility-journey">
    <div class="mobility-journey-heading">
      <p class="site-eyebrow">THE PLATFORM JOURNEY</p>
      <h2>Keep every role<br><em>moving together.</em></h2>
    </div>
    <ol>
      <?php foreach ([
          ['Customer', 'Search, book, track and pay'],
          ['Driver', 'Receive, navigate and complete'],
          ['Operations', 'Dispatch, monitor and support'],
          ['Management', 'Analyze, report and improve'],
      ] as $index => [$title, $description]): ?>
        <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="mobility-closing">
    <div>
      <p class="site-eyebrow">BUILD A MOBILITY PLATFORM</p>
      <h2>Make movement<br><em>work digitally.</em></h2>
    </div>
    <div>
      <p>Tell us what you move, who uses the service and which operations you need to connect.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
