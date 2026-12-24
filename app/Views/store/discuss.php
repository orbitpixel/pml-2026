<div class="discuss-page">
  <section class="discuss-page-hero">
    <div>
      <h1>Have something<br><em>to build?</em></h1>
      <p>Tell us what you’re trying to build, fix, improve or take live. You don’t need to have everything figured out before starting the conversation.</p>
      <ol class="discuss-intent-list">
        <li><span>01</span>Build something new</li>
        <li><span>02</span>Fix something broken</li>
        <li><span>03</span>Improve an existing product</li>
        <li><span>04</span>Get technical support</li>
      </ol>
    </div>
    <aside class="discuss-talk-card" aria-label="Build, fix, support and launch">
      <div class="discuss-talk-core"><span>PML</span><strong>Let’s<br>Talk.</strong></div>
      <ul><li>BUILD</li><li>FIX</li><li>SUPPORT</li><li>LIVE</li></ul>
    </aside>
  </section>

  <section class="discuss-start">
    <div class="discuss-start-copy">
      <p class="site-eyebrow">START HERE</p>
      <h2>Tell us what’s<br><em>happening.</em></h2>
      <p>Give us enough information to understand your requirement. We’ll take it from there.</p>
      <?php if ($phone): ?>
        <div class="discuss-direct-contact">
          <span>DIRECT CONTACT</span>
          <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a>
          <?php if ($hours): ?><small><?= e($hours) ?></small><?php endif; ?>
        </div>
      <?php elseif ($email): ?>
        <div class="discuss-direct-contact">
          <span>DIRECT CONTACT</span>
          <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
        </div>
      <?php endif; ?>
    </div>

    <form class="discuss-form" method="post" action="<?= e(url('/lets-discuss')) ?>">
      <?= csrf_field() ?>
      <?php $discussCampaign = \App\Services\HostingLandingPages::campaignTag($_GET); ?>
      <?php if ($discussCampaign !== null): ?><input type="hidden" name="pml_campaign" value="<?= e($discussCampaign) ?>"><?php endif; ?>
      <?php if ($formError = errors('form')): ?><div class="discuss-form-alert" role="alert"><?= e($formError) ?></div><?php endif; ?>
      <div class="discuss-honeypot" aria-hidden="true"><label for="discuss-website">Leave this field empty</label><input id="discuss-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
      <div class="discuss-form-grid">
        <div class="discuss-field">
          <label for="discuss-name">Your Name <span>*</span></label>
          <input id="discuss-name" type="text" name="name" value="<?= e(old('name')) ?>" placeholder="Your name" maxlength="100" autocomplete="name" required aria-invalid="<?= errors('name') ? 'true' : 'false' ?>">
          <?php if ($error = errors('name')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="discuss-email">Email <span>*</span></label>
          <input id="discuss-email" type="email" name="email" value="<?= e(old('email')) ?>" placeholder="you@company.com" maxlength="150" autocomplete="email" required aria-invalid="<?= errors('email') ? 'true' : 'false' ?>">
          <?php if ($error = errors('email')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="discuss-phone">Phone</label>
          <input id="discuss-phone" type="tel" name="phone" value="<?= e(old('phone')) ?>" placeholder="+91" maxlength="25" autocomplete="tel" aria-invalid="<?= errors('phone') ? 'true' : 'false' ?>">
          <?php if ($error = errors('phone')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="discuss-company">Company</label>
          <input id="discuss-company" type="text" name="company" value="<?= e(old('company')) ?>" placeholder="Company name" maxlength="150" autocomplete="organization" aria-invalid="<?= errors('company') ? 'true' : 'false' ?>">
          <?php if ($error = errors('company')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="discuss-service">What do you need? <span>*</span></label>
          <select id="discuss-service" name="service" required aria-invalid="<?= errors('service') ? 'true' : 'false' ?>">
            <option value="">Select a service</option>
            <?php foreach ([
                'ai-stop' => 'AI Stop',
                'go-live' => 'Go Live',
                'fix-support' => 'Fix Support',
                'website-development' => 'Website Development',
                'application-development' => 'Application Development',
                'ui-ux' => 'UI / UX',
                'technical-support' => 'Technical Support',
                'something-else' => 'Something Else',
            ] as $value => $label): ?>
              <option value="<?= e($value) ?>" <?= old('service') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if ($error = errors('service')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field">
          <label for="discuss-budget">Approx. Budget</label>
          <select id="discuss-budget" name="budget" aria-invalid="<?= errors('budget') ? 'true' : 'false' ?>">
            <option value="">Select budget</option>
            <?php foreach ([
                'under-25000' => 'Under ₹25,000',
                '25000-50000' => '₹25,000 - ₹50,000',
                '50000-100000' => '₹50,000 - ₹1,00,000',
                '100000-plus' => '₹1,00,000+',
                'not-sure' => 'Not sure yet',
            ] as $value => $label): ?>
              <option value="<?= e($value) ?>" <?= old('budget') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if ($error = errors('budget')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="discuss-field discuss-field-wide">
          <label for="discuss-details">Tell us about it <span>*</span></label>
          <textarea id="discuss-details" name="details" rows="5" maxlength="5000" placeholder="What are you building, fixing or trying to achieve?" required aria-invalid="<?= errors('details') ? 'true' : 'false' ?>"><?= e(old('details')) ?></textarea>
          <?php if ($error = errors('details')): ?><small class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
      </div>
      <?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
      <div class="discuss-form-submit">
        <button type="submit" class="btn btn-primary">Send Enquiry</button>
        <p>By submitting this form, you are requesting a conversation about your requirement.</p>
      </div>
    </form>
  </section>

  <section class="discuss-next">
    <div class="discuss-next-heading">
      <p class="site-eyebrow">WHAT HAPPENS NEXT</p>
      <h2>Simple from here.</h2>
    </div>
    <ol>
      <li><span>01</span><h3>We Review</h3><p>We look at your requirement and understand what you’re trying to achieve.</p></li>
      <li><span>02</span><h3>We Discuss</h3><p>We ask the relevant questions and determine the best way forward.</p></li>
      <li><span>03</span><h3>We Get to Work</h3><p>Once the scope is clear, we move towards building, fixing or supporting your product.</p></li>
    </ol>
  </section>

  <p class="discuss-footnote">For billing, account or subscription questions, visit <a href="<?= e(url('/support')) ?>">customer support</a>.</p>
</div>
