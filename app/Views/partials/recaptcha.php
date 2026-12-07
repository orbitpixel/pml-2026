<?php
$recaptchaEnabled = \App\Services\Recaptcha::enabled();
$recaptchaSiteKey = trim((string) \App\Core\Config::get('app.recaptcha_site_key', ''));
?>
<?php if ($recaptchaEnabled): ?>
<div class="mb-3">
  <span class="form-label d-block">Human verification</span>
  <?php if ($recaptchaSiteKey !== ''): ?>
    <div class="g-recaptcha" data-sitekey="<?= e($recaptchaSiteKey) ?>"></div>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <?php else: ?>
    <p class="small text-warning mb-0" role="status">Human verification is temporarily unavailable.</p>
  <?php endif; ?>
  <?php if ($captchaError = errors('captcha')): ?><small class="text-danger d-block mt-2" role="alert"><?= e($captchaError) ?></small><?php endif; ?>
</div>
<?php endif; ?>
