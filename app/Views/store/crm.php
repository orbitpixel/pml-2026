<div class="crm-page">
  <section class="crm-hero">
    <div class="crm-hero-copy">
      <p class="site-eyebrow"><span></span> CRM SOFTWARE DEVELOPMENT</p>
      <h1>Turn customer data<br><em>into better action.</em></h1>
      <p class="crm-hero-description">We design and build custom CRM platforms that help sales, marketing and support teams manage relationships, automate work and make better decisions.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss a CRM project</a>
        <a class="store-text-link" href="#crm-services">Explore CRM services <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="crm-system" aria-label="CRM pipeline overview">
      <div class="crm-system-header"><span>SALES PIPELINE</span><small><i></i> LIVE</small></div>
      <div class="crm-pipeline" aria-hidden="true">
        <div><strong>LEAD</strong><span>48</span></div>
        <div><strong>QUALIFY</strong><span>31</span></div>
        <div><strong>PROPOSAL</strong><span>19</span></div>
        <div><strong>WON</strong><span>12</span></div>
      </div>
      <div class="crm-system-footer"><span>CONVERSION</span><strong>25.0%</strong></div>
    </aside>
  </section>

  <section class="crm-intro">
    <p class="site-eyebrow">YOUR CUSTOMER WORKSPACE</p>
    <h2>Know the customer.<br><em>Improve the process.</em></h2>
    <p>Bring leads, conversations, opportunities, service history and team tasks into one reliable system built around your workflow.</p>
  </section>

  <section class="crm-services" id="crm-services">
    <div class="crm-services-heading">
      <div>
        <p class="site-eyebrow"><span></span> CUSTOM CRM DEVELOPMENT</p>
        <h2>Built around the way<br>your team sells.</h2>
      </div>
      <p>CRM software tailored to your process, customer journey, data and day-to-day operations.</p>
    </div>
    <div class="crm-services-grid">
      <?php foreach ([
          ['01', 'LEADS', 'Lead Management', 'Capture, qualify, assign and nurture leads from forms, websites, campaigns and sales activities.'],
          ['02', 'SALES', 'Sales Pipeline', 'Visualize opportunities, stages, tasks, forecasts and the next actions needed to move deals forward.'],
          ['03', 'CUSTOMERS', 'Customer Profiles', 'Create complete customer records with contacts, conversations, activities, documents and service history.'],
          ['04', 'AUTOMATE', 'Workflow Automation', 'Automate assignments, follow-ups, notifications, approvals and repetitive CRM processes.'],
          ['05', 'REPORT', 'Analytics & Reports', 'Measure pipeline value, conversion, team performance, revenue activity and customer trends.'],
          ['06', 'SUPPORT', 'Customer Service', 'Track enquiries, tickets, ownership, response status and resolutions across service teams.'],
          ['07', 'INTEGRATE', 'CRM Integrations', 'Connect email, accounting, telephony, marketing, ERP, support and third-party business systems.'],
          ['08', 'MOBILE', 'Mobile CRM', 'Give field and sales teams access to customer information, tasks and updates wherever work happens.'],
      ] as [$number, $label, $title, $description]): ?>
        <article class="crm-service-card">
          <div class="crm-service-meta"><span><?= e($number) ?></span><span><?= e($label) ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($description) ?></p>
          <a href="<?= e(url('/lets-discuss')) ?>">Discuss this service</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="crm-workflows">
    <div class="crm-workflows-heading">
      <p class="site-eyebrow">CONNECTED WORKFLOWS</p>
      <h2>Move work forward.<br><em>Keep context close.</em></h2>
    </div>
    <div class="crm-workflow-grid">
      <?php foreach ([
          ['01', 'Capture', 'Collect leads and enquiries from every connected source.'],
          ['02', 'Organize', 'Structure accounts, contacts, opportunities and follow-ups.'],
          ['03', 'Collaborate', 'Give teams the notes, tasks and visibility they need.'],
          ['04', 'Improve', 'Review performance and refine the process using real data.'],
      ] as [$number, $title, $description]): ?>
        <article><span><?= e($number) ?></span><h3><?= e($title) ?></h3><p><?= e($description) ?></p></article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="crm-closing">
    <div>
      <p class="site-eyebrow">BUILD YOUR CRM</p>
      <h2>Make every customer<br><em>relationship visible.</em></h2>
    </div>
    <div>
      <p>Tell us how your team captures, manages and follows up with customers today.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
