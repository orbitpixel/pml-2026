<div class="client-works-page">
  <section class="client-works-hero">
    <p class="site-eyebrow"><span></span> CLIENTS / OUR NETWORK</p>
    <h1>Good work starts<br><em>with good people.</em></h1>
    <p>We work with ambitious teams to design, build and support digital products. This space is ready to showcase the clients and collaborators we work with.</p>
  </section>

  <section class="client-works-showcase" aria-labelledby="client-works-title">
    <div class="client-works-showcase-heading">
      <div>
        <p class="site-eyebrow"><span></span> CLIENTS WE'VE WORKED WITH</p>
        <h2 id="client-works-title">Built together.</h2>
      </div>
      <span class="client-works-status"><?= count($clientLogos) ?> CLIENTS</span>
    </div>
    <div class="client-logo-grid" role="list">
      <?php foreach ($clientLogos as $logo): ?>
        <figure class="client-logo-card" role="listitem">
          <img src="<?= e(asset('logos/' . $logo['file'])) ?>" alt="<?= e($logo['name']) ?>" loading="lazy" decoding="async">
        </figure>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="digital-partners" aria-labelledby="digital-partners-title">
    <div class="digital-partners-heading">
      <div>
        <p class="site-eyebrow"><span></span> OUR PARTNER NETWORK</p>
        <h2 id="digital-partners-title">Digital Parther</h2>
      </div>
      <p>Good digital work grows through strong partnerships.</p>
    </div>
    <div class="digital-partner-grid">
      <?php foreach ($digitalPartners as $index => $partner): ?>
        <a class="digital-partner-card" href="<?= e($partner['url']) ?>" target="_blank" rel="noopener noreferrer">
          <span class="digital-partner-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="digital-partner-name"><?= e($partner['name']) ?></span>
          <span class="digital-partner-visit">Visit website</span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="client-works-links" aria-label="Explore more work">
    <div>
      <p class="site-eyebrow"><span></span> SELECTED PRODUCT WORK</p>
      <h2>See what we build.</h2>
      <p>Explore product concepts and digital platforms created by Paper Mug Lab.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/work')) ?>">Explore selected work</a>
  </section>
</div>
