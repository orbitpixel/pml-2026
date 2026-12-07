<div class="communication-page">
  <section class="communication-hero">
    <div class="communication-hero-copy">
      <p class="site-eyebrow"><span></span> BUSINESS COMMUNICATION SOFTWARE</p>
      <h1>Connect teams.<br><em>Keep work moving.</em></h1>
      <p class="communication-hero-description">We develop secure communication platforms that bring conversations, calls, meetings, notifications and collaboration into reliable business workflows.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss a communication platform</a>
        <a class="store-text-link" href="#communication-services">Explore communication services <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="communication-system" aria-label="Business communication platform">
      <div class="communication-system-header"><span>TEAM NETWORK</span><small><i></i> CONNECTED</small></div>
      <div class="communication-message-list" aria-hidden="true">
        <div><strong>Operations</strong><span>New update ready</span></div>
        <div><strong>Support</strong><span>Customer issue resolved</span></div>
        <div><strong>Leadership</strong><span>Meeting starts at 11:30</span></div>
      </div>
      <div class="communication-system-status"><span>CHANNELS</span><strong>24 ACTIVE</strong></div>
    </aside>
  </section>

  <section class="communication-intro">
    <p class="site-eyebrow">CONNECTED WORKPLACES</p>
    <h2>Better conversations.<br><em>Clearer operations.</em></h2>
    <p>Build communication tools around the way your people, customers and systems actually interact.</p>
  </section>

  <section class="communication-services" id="communication-services">
    <div class="communication-services-heading">
      <div>
        <p class="site-eyebrow"><span></span> COMMUNICATION DEVELOPMENT</p>
        <h2>One platform for<br>every conversation.</h2>
      </div>
      <p>Secure, scalable software for internal collaboration and direct customer communication.</p>
    </div>
    <div class="communication-services-grid">
      <?php foreach ([
          ['01', 'CHAT', 'Team Messaging', 'Channels, direct messages, threads, file sharing, search and role-based access for effective team communication.'],
          ['02', 'VOICE', 'VoIP & Calling', 'Browser and mobile calling experiences with call routing, history, recording support and telephony integrations.'],
          ['03', 'VIDEO', 'Video Meetings', 'Secure rooms, scheduling, participant controls, screen sharing and recording workflows for virtual meetings.'],
          ['04', 'NOTIFY', 'Notifications & Alerts', 'Reliable in-app, email and push notifications for important activity, updates and operational events.'],
          ['05', 'CUSTOMER', 'Customer Messaging', 'Centralize service conversations across web, mobile and support channels without losing context.'],
          ['06', 'WORKFLOW', 'Collaboration Tools', 'Connect conversations with tasks, approvals, announcements and shared documents.'],
          ['07', 'INTEGRATE', 'Communication Integrations', 'Connect telephony, CRM, helpdesk, calendar, email and automation platforms through APIs and webhooks.'],
          ['08', 'ADMIN', 'Administration & Security', 'Manage users, roles, permissions, policies, audit activity and platform-wide communication settings.'],
      ] as [$number, $label, $title, $description]): ?>
        <article class="communication-service-card">
          <div class="communication-service-meta"><span><?= e($number) ?></span><span><?= e($label) ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($description) ?></p>
          <a href="<?= e(url('/lets-discuss')) ?>">Discuss this service</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="communication-channels">
    <div class="communication-channels-heading">
      <p class="site-eyebrow">UNIFIED CHANNELS</p>
      <h2>Every conversation.<br><em>One clear view.</em></h2>
    </div>
    <div class="communication-channel-grid">
      <?php foreach ([
          ['01', 'Internal Chat', 'Keep teams, departments and projects organized.'],
          ['02', 'Voice & Video', 'Move from a message to a call or meeting without losing context.'],
          ['03', 'Customer Service', 'Support customers across connected communication channels.'],
          ['04', 'Automation', 'Trigger the right notification, action or escalation automatically.'],
      ] as [$number, $title, $description]): ?>
        <article><span><?= e($number) ?></span><h3><?= e($title) ?></h3><p><?= e($description) ?></p></article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="communication-closing">
    <div>
      <p class="site-eyebrow">BUILD YOUR COMMUNICATION PLATFORM</p>
      <h2>Bring every team<br><em>into one conversation.</em></h2>
    </div>
    <div>
      <p>Tell us who needs to communicate, through which channels and what should happen next.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
