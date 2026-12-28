<div class="work-page">
  <section class="work-page-hero">
    <p class="site-eyebrow"><span></span> SELECTED WORK</p>
    <h1>We build things<br><em>that actually work.</em></h1>
    <p>Explore LaundryPro, our latest product built, SupSub subscription management software and selected digital product concepts across mobile and web.</p>
  </section>

  <section class="work-projects" aria-label="Built products and representative concepts">
    <?php foreach ([
        [
            'number' => '01 / 05',
            'category' => 'BUSINESS / LAUNDRY MANAGEMENT',
            'title' => 'LaundryPro',
            'description' => 'A mobile-first laundry management application with customer pickup bookings, garment and service pricing, order tracking, cash and manual UPI payment verification, invoices, receipts, notifications and owner analytics.',
            'tags' => ['PHP', 'MySQL', 'Bootstrap', 'PWA', 'Order Management'],
            'type' => 'laundrypro',
            'latest' => true,
        ],
        [
            'number' => '02 / 05',
            'category' => 'SAAS / SUBSCRIPTIONS',
            'title' => 'SupSub',
            'description' => 'A subscription management system for handling plans, customers, billing, payments, invoices and renewals.',
            'tags' => ['PHP', 'Subscriptions', 'Billing', 'Admin'],
            'type' => 'supsub',
        ],
        [
            'number' => '03 / 05',
            'category' => 'MOBILITY / PARKING',
            'title' => 'Parking Operations Platform',
            'description' => 'A parking and valet management concept designed around operational workflows across mobile and web.',
            'tags' => ['React Native', 'Mobile', 'Web', 'API'],
            'type' => 'parking',
        ],
        [
            'number' => '04 / 05',
            'category' => 'BUSINESS COMMUNICATION',
            'title' => 'Internal Email System',
            'description' => 'An internal communication concept for organized business messaging, team workflows and controlled access.',
            'tags' => ['React Native', 'Web', 'API', 'Authentication'],
            'type' => 'mail',
        ],
        [
            'number' => '05 / 05',
            'category' => 'BUSINESS / CRM',
            'title' => 'CRM Platform',
            'description' => 'A customer relationship management concept for leads, customer information, business workflows and operational data.',
            'tags' => ['React Native', 'Web', 'CRM', 'API'],
            'type' => 'crm',
        ],
    ] as $project): ?>
      <article class="work-project work-project-<?= e($project['type']) ?>">
        <div class="work-project-preview work-preview-<?= e($project['type']) ?>" aria-hidden="true">
          <?php if ($project['type'] === 'laundrypro'): ?>
            <div class="work-supsub-window">
              <aside class="work-supsub-sidebar">
                <strong><i>LP</i> LaundryPro</strong>
                <span class="active">Overview</span><span>Pickup requests</span><span>Catalogue</span><span>Customers</span><span>Reports</span>
                <small>LAUNDRY / OPS</small>
              </aside>
              <div class="work-supsub-main">
                <div class="work-supsub-heading"><div><small>LAUNDRY MANAGEMENT</small><strong>Owner dashboard</strong></div><i>LP</i></div>
                <div class="work-supsub-stats"><div><small>PICKUPS</small><strong>—</strong></div><div><small>ORDERS</small><strong>—</strong></div><div><small>PAYMENTS</small><strong>—</strong></div></div>
                <div class="work-supsub-list"><span>BOOKING TO DELIVERY</span><div><i>01</i><b>Pickup &amp; processing</b></div><div><i>02</i><b>Invoices &amp; delivery</b></div></div>
              </div>
            </div>
          <?php elseif ($project['type'] === 'parking'): ?>
            <div class="work-dashboard">
              <div class="work-dashboard-sidebar"><strong>VP</strong><span>Overview</span><span>Bookings</span><span>Vehicles</span><span>Reports</span><small>PARKING / OPS</small></div>
              <div class="work-dashboard-main">
                <div class="work-dashboard-heading"><span>Dashboard</span><small>Today <i></i></small></div>
                <div class="work-dashboard-metrics"><div><small>BOOKINGS</small><strong>—</strong><i></i></div><div><small>VEHICLES</small><strong>—</strong><i></i></div><div><small>STATUS</small><strong>Live</strong><i></i></div></div>
                <div class="work-dashboard-chart"><span>ACTIVITY OVERVIEW</span><div><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></div>
              </div>
            </div>
          <?php elseif ($project['type'] === 'mail'): ?>
            <div class="work-mail-window">
              <aside><strong>MAIL</strong><span class="active">Inbox <i>—</i></span><span>Sent</span><span>Drafts</span><span>Archive</span><small>WORKSPACE</small></aside>
              <div class="work-mail-main"><div class="work-mail-search">⌕ &nbsp; Search messages...</div><span class="work-mail-label">RECENT MESSAGES</span>
                <div><i>JD</i><p><strong>Project Update</strong><small>Internal project communication</small></p><time>—</time></div>
                <div><i>PM</i><p><strong>Weekly Report</strong><small>Operations update</small></p><time>—</time></div>
                <div><i>AK</i><p><strong>New Request</strong><small>Please review</small></p><time>—</time></div>
              </div>
            </div>
          <?php elseif ($project['type'] === 'supsub'): ?>
            <div class="work-supsub-window">
              <aside class="work-supsub-sidebar">
                <strong><i> S </i> SupSub</strong>
                <span class="active">Overview</span><span>Subscriptions</span><span>Customers</span><span>Payments</span><span>Plans</span>
                <small>MANAGE / GROW</small>
              </aside>
              <div class="work-supsub-main">
                <div class="work-supsub-heading"><div><small>SUBSCRIPTION MANAGEMENT</small><strong>Good morning.</strong></div><i>SS</i></div>
                <div class="work-supsub-stats"><div><small>ACTIVE PLANS</small><strong>Plans</strong><i></i></div><div><small>RECURRING BILLING</small><strong>Payments</strong><i></i></div><div><small>CUSTOMER ACCESS</small><strong>Subscriptions</strong><i></i></div></div>
                <div class="work-supsub-list"><span>ONE PLACE FOR THE DETAILS</span><div><i>01</i><b>Plans &amp; customers</b><small>Organized</small></div><div><i>02</i><b>Invoices &amp; renewals</b><small>Connected</small></div></div>
              </div>
            </div>
          <?php else: ?>
            <div class="work-crm-window">
              <div class="work-crm-top"><strong>CRM</strong><span>Dashboard</span><i></i></div>
              <div class="work-crm-metrics"><div><small>LEADS</small><strong>—</strong></div><div><small>ACTIVE</small><strong>—</strong></div><div><small>CLOSED</small><strong>—</strong></div></div>
              <div class="work-crm-bottom"><div><span>SALES ACTIVITY</span><div class="work-crm-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></div><div><span>RECENT LEADS</span><p><i></i> New Lead</p><p><i></i> Follow Up</p><p><i></i> Qualified</p></div></div>
            </div>
          <?php endif; ?>
          <span class="work-preview-caption"><?= $project['type'] === 'laundrypro' ? 'LAUNDRY MANAGEMENT / PRODUCT PREVIEW' : ($project['type'] === 'supsub' ? 'SUBSCRIPTION MANAGEMENT / PRODUCT' : 'REPRESENTATIVE CONCEPT / ' . e($project['number'])) ?></span>
        </div>
        <div class="work-project-details">
          <div class="work-project-meta"><span><?= e($project['number']) ?></span><span><?= e($project['category']) ?></span></div>
          <?php if (!empty($project['latest'])): ?>
            <span class="badge text-bg-warning align-self-start mt-3">Latest product built</span>
          <?php endif; ?>
          <h2><?= e($project['title']) ?></h2>
          <p><?= e($project['description']) ?></p>
          <div class="work-project-tags"><?php foreach ($project['tags'] as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <p class="work-page-note">The parking, email and CRM interfaces are representative product concepts, not client case studies or endorsements. LaundryPro and SupSub are built software products. The interface previews are illustrative; metrics shown as dashes are placeholders, not live customer data.</p>

  <section class="work-capabilities">
    <div>
      <p class="site-eyebrow"><span></span> WHAT WE BUILD</p>
      <h2>Different products.<br><em>Same engineering mindset.</em></h2>
      <p>We work across product interfaces, business systems, mobile applications and the technology connecting them together.</p>
    </div>
    <ol>
      <?php foreach (['Web Applications', 'Mobile Applications', 'Business Systems', 'API Platforms', 'AI Applications', 'CRM Systems', 'Internal Tools', 'Product Interfaces'] as $index => $capability): ?>
        <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><?= e($capability) ?></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="work-closing">
    <div>
      <p class="site-eyebrow">HAVE A PRODUCT IN MIND?</p>
      <h2>Your product could<br>be <em>the next one.</em></h2>
    </div>
    <div>
      <p>Tell us what you’re building, fixing or improving.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
