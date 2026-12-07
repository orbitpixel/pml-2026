<div class="issue-report-page">
  <header class="issue-report-hero">
    <p class="site-eyebrow"><span></span> PAPER MUG LAB / CUSTOMER SUPPORT</p>
    <h1>Report an issue.</h1>
    <p>Tell us what went wrong and attach up to five screenshots or photos. Your report will be emailed directly to our support team.</p>
  </header>

  <section class="issue-report-panel" aria-label="Issue report form">
    <div class="issue-report-intro">
      <span>WE’RE LISTENING</span>
      <h2>Show us what’s<br><em>happening.</em></h2>
      <p>Include the page or service affected and what you expected to happen. Please avoid attaching passwords, payment-card details, or other sensitive information.</p>
      <a href="mailto:info@papermuglab.com">info@papermuglab.com</a>
    </div>

    <form class="issue-report-form" method="post" action="<?= e(url('/report-issue')) ?>" enctype="multipart/form-data" novalidate>
      <?= csrf_field() ?>
      <?php if ($formError = errors('form')): ?><div class="issue-report-alert" role="alert"><?= e($formError) ?></div><?php endif; ?>
      <div class="issue-report-honeypot" aria-hidden="true">
        <label for="issue-website">Leave this field empty</label>
        <input id="issue-website" type="text" name="website" tabindex="-1" autocomplete="off">
      </div>

      <div class="issue-report-fields">
        <div class="issue-report-field">
          <label for="issue-name">Your name <span>*</span></label>
          <input id="issue-name" type="text" name="name" value="<?= e(old('name')) ?>" maxlength="100" autocomplete="name" required aria-invalid="<?= errors('name') ? 'true' : 'false' ?>">
          <?php if ($error = errors('name')): ?><small role="alert"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="issue-report-field">
          <label for="issue-email">Email address <span>*</span></label>
          <input id="issue-email" type="email" name="email" value="<?= e(old('email')) ?>" maxlength="150" autocomplete="email" required aria-invalid="<?= errors('email') ? 'true' : 'false' ?>">
          <?php if ($error = errors('email')): ?><small role="alert"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="issue-report-field issue-report-field-wide">
          <label for="issue-phone">Phone number <span>*</span></label>
          <input id="issue-phone" type="tel" name="phone" value="<?= e(old('phone')) ?>" maxlength="25" autocomplete="tel" required aria-invalid="<?= errors('phone') ? 'true' : 'false' ?>">
          <?php if ($error = errors('phone')): ?><small role="alert"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="issue-report-field issue-report-field-wide">
          <label for="issue-details">Describe the issue <span>*</span></label>
          <textarea id="issue-details" name="details" rows="5" minlength="10" maxlength="5000" required aria-invalid="<?= errors('details') ? 'true' : 'false' ?>"><?= e(old('details')) ?></textarea>
          <?php if ($error = errors('details')): ?><small role="alert"><?= e($error) ?></small><?php endif; ?>
        </div>
        <div class="issue-report-field issue-report-field-wide">
          <label for="issue-images">Screenshots or photos <span>*</span></label>
          <input id="issue-images" type="file" name="images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple required aria-describedby="issue-images-help" aria-invalid="<?= errors('images') ? 'true' : 'false' ?>">
          <small id="issue-images-help" class="issue-report-help">Attach 1–5 JPEG, PNG, GIF, or WebP images. Maximum 1.5 MB per image and 6 MB combined.</small>
          <?php if ($error = errors('images')): ?><small role="alert"><?= e($error) ?></small><?php endif; ?>
        </div>
      </div>

      <?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
      <div class="issue-report-submit">
        <button type="submit" class="btn btn-primary">Send issue report</button>
        <p>We’ll use your contact details only to review and respond to this report.</p>
      </div>
    </form>
  </section>
</div>
