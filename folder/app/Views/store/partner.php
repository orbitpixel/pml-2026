<div class="discuss-page partner-page">
  <section class="discuss-page-hero">
    <div>
      <p class="site-eyebrow"><span></span> PARTNERSHIP WITH PAPER MUG LAB</p>
      <h1>Build better<br><em>together.</em></h1>
      <p>We welcome partnerships with agencies, technology teams, consultants, marketers, independent professionals and businesses interested in creating long-term value through collaboration.</p>
      <ol class="discuss-intent-list">
        <li><span>01</span>Technology partnerships</li>
        <li><span>02</span>Agency collaboration</li>
        <li><span>03</span>Referral opportunities</li>
        <li><span>04</span>Joint ventures</li>
      </ol>
    </div>
    <aside class="discuss-talk-card" aria-label="Partner with Paper Mug Lab">
      <div class="discuss-talk-core"><span>PML</span><strong>Partner<br>With Us.</strong></div>
      <ul><li>BUILD</li><li>GROW</li><li>SHARE</li><li>COLLABORATE</li></ul>
    </aside>
  </section>

  <section class="discuss-start">
    <div class="discuss-start-copy">
      <p class="site-eyebrow">PARTNERSHIP ENQUIRY</p>
      <h2>Tell us about<br><em>your company.</em></h2>
      <p>Share how you would like to work together, what you offer and the opportunity you have in mind.</p>
      <?php $email = setting('support_email'); if ($email): ?>
        <div class="discuss-direct-contact">
          <span>PARTNERSHIP CONTACT</span>
          <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
        </div>
      <?php endif; ?>
    </div>

    <form class="discuss-form" method="post" action="<?= e(url('/partner')) ?>">
      <?= csrf_field() ?>
      <?php if ($formError = errors('form')): ?><div class="discuss-form-alert" role="alert"><?= e($formError) ?></div><?php endif; ?>
      <div class="discuss-honeypot" aria-hidden="true"><label for="partner-company-address">Leave this field empty</label><input id="partner-company-address" type="text" name="company_address" tabindex="-1" autocomplete="off"></div>
      <div class="discuss-form-grid">
        <div class="discuss-field">
          <label for="partner-name">Your Name <span>*</span></label>
          <input id="partner-name" type="text" name="name" value="<?= e(old('name')) ?>" maxlength="100" autocomplete="name" required aria-invalid="<?= errors('name') ? 'true' : 'false' ?>">
          <?php if ($error = errors('name')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="partner-email">Business Email <span>*</span></label>
          <input id="partner-email" type="email" name="email" value="<?= e(old('email')) ?>" maxlength="150" autocomplete="email" required aria-invalid="<?= errors('email') ? 'true' : 'false' ?>">
          <?php if ($error = errors('email')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="partner-phone">Phone</label>
          <input id="partner-phone" type="tel" name="phone" value="<?= e(old('phone')) ?>" maxlength="25" autocomplete="tel" aria-invalid="<?= errors('phone') ? 'true' : 'false' ?>">
          <?php if ($error = errors('phone')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="partner-company">Company / Organisation <span>*</span></label>
          <input id="partner-company" type="text" name="company" value="<?= e(old('company')) ?>" maxlength="150" autocomplete="organization" required aria-invalid="<?= errors('company') ? 'true' : 'false' ?>">
          <?php if ($error = errors('company')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="partner-website">Company Website</label>
          <input id="partner-website" type="url" name="website" value="<?= e(old('website')) ?>" maxlength="255" placeholder="https://" autocomplete="url" aria-invalid="<?= errors('website') ? 'true' : 'false' ?>">
          <?php if ($error = errors('website')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="partner-type">Partnership Type <span>*</span></label>
          <select id="partner-type" name="partner_type" required aria-invalid="<?= errors('partner_type') ? 'true' : 'false' ?>">
            <option value="">Select partnership type</option>
            <?php foreach ([
                'technology' => 'Technology Partner',
                'agency' => 'Agency or Consulting Partner',
                'marketing' => 'Marketing Partner',
                'referral' => 'Referral Partner',
                'talent' => 'Freelance or Talent Partner',
                'joint-venture' => 'Joint Venture',
                'other' => 'Other Collaboration',
            ] as $value => $label): ?>
              <option value="<?= e($value) ?>" <?= old('partner_type') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if ($error = errors('partner_type')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field discuss-field-wide">
          <label for="partner-size">Company Size</label>
          <select id="partner-size" name="company_size" aria-invalid="<?= errors('company_size') ? 'true' : 'false' ?>">
            <option value="">Select company size</option>
            <?php foreach (['solo' => 'Solo / Individual', '2-10' => '2–10 people', '11-50' => '11–50 people', '51-200' => '51–200 people', '201-plus' => '201+ people'] as $value => $label): ?>
              <option value="<?= e($value) ?>" <?= old('company_size') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if ($error = errors('company_size')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field discuss-field-wide">
          <label for="partner-proposal">How would you like to collaborate? <span>*</span></label>
          <textarea id="partner-proposal" name="proposal" rows="5" maxlength="5000" required aria-invalid="<?= errors('proposal') ? 'true' : 'false' ?>" placeholder="Tell us about your business, capabilities and partnership idea"><?= e(old('proposal')) ?></textarea>
          <?php if ($error = errors('proposal')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
      </div>
      <?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
      <div class="discuss-form-submit">
        <button type="submit" class="btn btn-primary">Submit Partnership Enquiry</button>
        <p>By submitting this form, you are requesting a partnership conversation with our team.</p>
      </div>
    </form>
  </section>

  <section class="discuss-next">
    <div class="discuss-next-heading">
      <p class="site-eyebrow">PARTNERSHIP NEXT STEPS</p>
      <h2>Explore. Align. Collaborate.</h2>
    </div>
    <ol>
      <li><span>01</span><h3>We Review</h3><p>We review your business, expertise and proposed collaboration.</p></li>
      <li><span>02</span><h3>We Connect</h3><p>Our team contacts you to understand opportunities and expectations.</p></li>
      <li><span>03</span><h3>We Collaborate</h3><p>When aligned, we define a practical partnership and move forward together.</p></li>
    </ol>
  </section>
</div>
