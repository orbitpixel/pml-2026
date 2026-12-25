<article class="discuss-page spark-trial-page">
  <section class="discuss-page-hero spark-trial-hero">
    <div>
      <p class="site-eyebrow">SPARK &nbsp; / &nbsp; INDIA</p>
      <h1>New beginnings.<br><em>15 days free.</em><span class="spark-trial-seo-label">Web hosting trial in India</span></h1>
      <p>Start your portfolio, freelance business or small website with a manually reviewed 15-day web hosting trial. No payment upfront and no automatic charges.</p>
      <?php if ($available): ?>
      <a class="btn btn-primary" href="#trial-application">Apply for free hosting</a>
      <a class="btn btn-outline-secondary ms-sm-2" href="<?= e(url('/web-hosting/starter-hosting')) ?>">Explore Spark</a>
      <?php else: ?>
      <p role="status">The ₹500 annual Spark offer is not currently available. Trial applications are temporarily closed.</p>
      <a class="btn btn-primary" href="<?= e(url('/web-hosting')) ?>">Explore current plans</a>
      <?php endif; ?>
    </div>
    <aside class="spark-trial-price-card" aria-label="Spark trial and annual hosting pricing">
      <p class="spark-trial-kicker">START SMALL. BUILD SOMETHING.</p>
      <?php if ($available): ?>
      <div class="spark-trial-price"><strong>₹0</strong><span>first 15 days<br>from approved activation</span></div>
      <div class="spark-trial-price spark-trial-price-next"><strong>₹500</strong><span>per year<br>if you choose to continue</span></div>
      <p><?= e($taxNote ?? '') ?> Hosting only. Domain and website creation/setup are separate.</p>
      <?php else: ?><strong>Check availability</strong><p>See active hosting plans for current pricing.</p><?php endif; ?>
    </aside>
  </section>

  <section class="discuss-start" id="trial-application">
    <div class="discuss-start-copy">
      <p class="site-eyebrow">APPLY FOR THE TRIAL</p>
      <h2>Your idea.<br><em>Your first step.</em></h2>
      <p>Tell us who you are and what you intend to host. We’ll review your application, verify your contact details and discuss suitable resources before approving a trial.</p>
      <ul class="spark-trial-checklist">
        <li>One trial per verified adult customer or business, subject to approval and capacity.</li>
        <li>Business registration may be checked separately where applicable; do not send identity documents or registration numbers in this form.</li>
        <li>Hosting only, with resource limits and no bulk email. Unlawful or abusive use is prohibited.</li>
        <li>15 days starts on confirmed activation. No automatic billing; if you do not continue, hosting may be suspended at expiry. Export your content before the trial ends.</li>
      </ul>
    </div>
    <?php if ($available): ?>
    <form data-pml-trial-form class="discuss-form spark-trial-form" method="post" action="<?= e(url($trialAction ?? '/web-hosting/spark-trial')) ?>">
      <?= csrf_field() ?>
      <h3>Trial application</h3>
      <p class="small">No card, password, Aadhaar or PAN required. Fields marked * are required.</p>
      <?php if ($formError = errors('form')): ?><div class="discuss-form-alert" role="alert"><?= e($formError) ?></div><?php endif; ?>
      <div class="discuss-honeypot" aria-hidden="true"><label for="trial-website">Leave this field empty</label><input id="trial-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
      <div class="discuss-form-grid">
        <?php foreach ([
          'name' => ['Full name', 'text', 100, 'name', true],
          'email' => ['Email address', 'email', 150, 'email', true],
          'phone' => ['Mobile number', 'tel', 25, 'tel', true],
          'city' => ['City', 'text', 100, 'address-level2', true],
          'state' => ['State', 'text', 100, 'address-level1', true],
          'company' => ['Business name (if applicable)', 'text', 150, 'organization', false],
        ] as $field => [$label, $inputType, $max, $autocomplete, $required]): ?>
          <div class="discuss-field">
            <label for="trial-<?= e($field) ?>"><?= e($label) ?><?= $required ? ' *' : '' ?></label>
            <input data-pml-trial-field id="trial-<?= e($field) ?>" name="<?= e($field) ?>" type="<?= e($inputType) ?>" maxlength="<?= $max ?>" autocomplete="<?= e($autocomplete) ?>" value="<?= e(old($field)) ?>" <?= $required ? 'required' : '' ?> aria-invalid="<?= errors($field) ? 'true' : 'false' ?>"<?= errors($field) ? ' aria-describedby="trial-error-' . e($field) . '"' : '' ?>>
            <?php if ($error = errors($field)): ?><small id="trial-error-<?= e($field) ?>" class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
          </div>
        <?php endforeach; ?>
        <?php foreach ([
          'type' => ['Applicant type', $types],
          'purpose' => ['Website purpose', $purposes],
          'registration_type' => ['Business registration type (if applicable)', $registrationTypes],
        ] as $field => [$label, $choices]): ?>
          <div class="discuss-field<?= $field === 'registration_type' ? ' discuss-field-wide' : '' ?>">
            <label for="trial-<?= e($field) ?>"><?= e($label) ?><?= $field === 'registration_type' ? '' : ' *' ?></label>
            <select data-pml-trial-field id="trial-<?= e($field) ?>" name="<?= e($field) ?>" <?= $field !== 'registration_type' ? 'required' : '' ?> aria-invalid="<?= errors($field) ? 'true' : 'false' ?>"<?= errors($field) ? ' aria-describedby="trial-error-' . e($field) . '"' : '' ?>>
              <?php if ($field !== 'registration_type'): ?><option value="">Select an option</option><?php endif; ?>
              <?php foreach ($choices as $value => $label): ?><option value="<?= e($value) ?>" <?= old($field) === $value ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
            </select>
            <?php if ($error = errors($field)): ?><small id="trial-error-<?= e($field) ?>" class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
          </div>
        <?php endforeach; ?>
        <div class="discuss-field discuss-field-wide">
          <label for="trial-source">How did you hear about us? (optional)</label>
          <select data-pml-trial-field id="trial-source" name="source" aria-invalid="<?= errors('source') ? 'true' : 'false' ?>"<?= errors('source') ? ' aria-describedby="trial-error-source"' : '' ?>>
            <?php foreach ($sources as $value => $sourceLabel): ?><option value="<?= e($value) ?>" <?= ($suggestedSource ?? '') === $value ? 'selected' : '' ?>><?= e($sourceLabel) ?></option><?php endforeach; ?>
          </select>
          <small>Helps us understand how people find our offer. You may change or leave this as Prefer not to say.</small>
          <?php if ($error = errors('source')): ?><small id="trial-error-source" class="discuss-field-error"><?= e($error) ?></small><?php endif; ?>
        </div>
      </div>
      <div class="spark-trial-consent">
        <input data-pml-trial-field class="form-check-input" id="trial-agreement" name="agreement" type="checkbox" value="1" required <?= errors('agreement') ? 'aria-invalid="true" aria-describedby="trial-agreement-error"' : '' ?>>
        <label for="trial-agreement">I confirm that I am 18 or older and authorized to apply. I agree to the trial conditions above and the <a href="<?= e(url('/terms-and-conditions')) ?>">Terms &amp; Conditions</a>, and have read the <a href="<?= e(url('/privacy-policy')) ?>">Privacy Policy</a>. Paper Mug Lab may contact me about this application.</label>
      </div>
      <?php if ($error = errors('agreement')): ?><small class="discuss-field-error" id="trial-agreement-error"><?= e($error) ?></small><?php endif; ?>
      <?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
      <div class="discuss-form-submit">
        <button class="btn btn-primary" type="submit">Request my free trial</button>
        <p>Submitting is an application, not account registration or activation. No payment is taken.</p>
      </div>
    </form>
    <?php else: ?>
    <div class="discuss-form"><h3>Applications temporarily closed</h3><p>Check back when the Spark annual plan is available.</p><a href="<?= e(url('/support')) ?>">Contact support</a></div>
    <?php endif; ?>
  </section>

  <section class="discuss-next">
    <div class="discuss-next-heading"><p class="site-eyebrow">WHAT HAPPENS NEXT</p><h2>From idea to live.</h2></div>
    <ol>
      <li><span>01</span><h3>Apply</h3><p>Share basic contact and website purpose. No document uploads.</p></li>
      <li><span>02</span><h3>We verify</h3><p>We contact you and check eligibility before activation.</p></li>
      <li><span>03</span><h3>Try for 15 days</h3><p>Start after approval. Continue on Spark only if you choose to purchase the current annual plan.</p></li>
    </ol>
  </section>
  <p class="discuss-footnote">Questions? <a href="<?= e(url('/support')) ?>">Contact Paper Mug Lab support</a>.</p>
</article>
