<article class="about-page">
  <header class="about-hero">
    <p class="site-eyebrow"><span></span> ABOUT PAPER MUG LAB</p>
    <h1>Digital products, built with engineering at the center.</h1>
    <p>Paper Mug Lab is a digital product engineering studio working across web applications, AI, product design, deployment, and technical support.</p>
  </header>

  <section class="about-practice">
    <div>
      <p class="site-eyebrow">WHAT WE DO</p>
      <h2>Build, improve, and support digital products.</h2>
    </div>
    <p>We work on new software and existing products: understanding the need, shaping the experience, building and testing the application, preparing it for launch, and helping with ongoing technical needs. Our services include web application development, AI application engineering, design, website deployment, maintenance, and hosting.</p>
  </section>

  <section class="about-product">
    <div>
      <p class="site-eyebrow">OUR PRODUCT</p>
      <h2>SupSub</h2>
      <p>SupSub is Paper Mug Lab’s subscription management system for plans, customers, billing, payments, invoices, and renewals.</p>
      <a class="marketing-inline-link" href="<?= e(url('/work')) ?>">See our work</a>
    </div>
    <div class="about-contact">
      <h2>Contact</h2>
      <?php if (!empty($aboutDetails['businessAddress'])): ?>
        <p><strong>Business address</strong><br><?= nl2br(e($aboutDetails['businessAddress']), false) ?></p>
      <?php endif; ?>
      <?php if (!empty($aboutDetails['supportEmail'])): ?>
        <p><strong>Email</strong><br><a href="mailto:<?= e($aboutDetails['supportEmail']) ?>"><?= e($aboutDetails['supportEmail']) ?></a></p>
      <?php endif; ?>
      <?php if (!empty($aboutDetails['supportPhone'])): ?>
        <p><strong>Phone</strong><br><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $aboutDetails['supportPhone'])) ?>"><?= e($aboutDetails['supportPhone']) ?></a></p>
      <?php endif; ?>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss a project</a>
    </div>
  </section>
</article>
