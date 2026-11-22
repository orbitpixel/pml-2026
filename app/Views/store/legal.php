<article class="legal-policy">
  <header class="legal-policy-hero">
    <p class="site-eyebrow"><span></span> CUSTOMER INFORMATION / <?= e($policy['title']) ?></p>
    <h1><?= e($policy['title']) ?></h1>
    <p><?= e($policy['intro']) ?></p>
    <p class="small mb-0">Last updated: <?= e($legalDetails['updatedAt'] ?? '14 November 2026') ?></p>
  </header>
  <aside class="legal-contact-card" aria-label="Business and grievance contact details">
    <div class="legal-contact-heading">
      <span class="legal-contact-kicker">HERE TO HELP</span>
      <h2>Business &amp; grievance contact</h2>
    </div>
    <div class="legal-contact-grid">
      <dl class="legal-contact-details">
        <div>
          <dt>Business</dt>
          <dd><?= e($legalDetails['businessName'] ?? 'Paper Mug Lab') ?></dd>
        </div>
        <?php if (!empty($legalDetails['businessAddress'])): ?>
          <div>
            <dt>Business address</dt>
            <dd><?= e($legalDetails['businessAddress']) ?></dd>
          </div>
        <?php endif; ?>
        <?php if (!empty($legalDetails['supportEmail'])): ?>
          <div>
            <dt>Customer support</dt>
            <dd><a href="mailto:<?= e($legalDetails['supportEmail']) ?>"><?= e($legalDetails['supportEmail']) ?></a></dd>
          </div>
        <?php endif; ?>
        <?php if (!empty($legalDetails['supportPhone'])): ?>
          <div>
            <dt>Phone</dt>
            <dd><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $legalDetails['supportPhone'])) ?>"><?= e($legalDetails['supportPhone']) ?></a></dd>
          </div>
        <?php endif; ?>
        <?php if (!empty($legalDetails['supportHours'])): ?>
          <div>
            <dt>Support hours</dt>
            <dd><?= e($legalDetails['supportHours']) ?></dd>
          </div>
        <?php endif; ?>
      </dl>
      <section class="legal-grievance-panel" aria-labelledby="legal-grievance-title">
        <span class="legal-grievance-label">GRIEVANCE OFFICER</span>
        <h3 id="legal-grievance-title"><?= e($legalDetails['grievanceOfficer'] ?? 'Atul Bhalerao') ?></h3>
        <a class="legal-grievance-email" href="mailto:<?= e($legalDetails['grievanceEmail'] ?? 'atul@papermuglab.com') ?>"><?= e($legalDetails['grievanceEmail'] ?? 'atul@papermuglab.com') ?></a>
        <p>Consumer grievances will be acknowledged within 48 hours and redressed within one month, subject to any shorter period required by law.</p>
      </section>
    </div>
  </aside>
  <div class="legal-policy-content">
    <?php foreach ($policy['sections'] as $index => $section): ?>
      <section class="legal-policy-section">
        <span class="legal-policy-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <div>
          <h2><?= e($section['title']) ?></h2>
          <p><?= e($section['body']) ?></p>
        </div>
      </section>
    <?php endforeach; ?>
    <p class="legal-policy-contact">Questions? <a href="<?= e(url('/support')) ?>">Contact customer support</a>.</p>
  </div>
</article>
