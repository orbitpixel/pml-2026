<?php $socialProviders = \App\Services\SocialOAuth::enabled(); ?>
<?php if ($socialProviders): ?>
  <div class="d-grid gap-2 mb-3">
    <?php foreach ($socialProviders as $provider => $label): ?>
      <form method="post" action="<?= e(url('/auth/social/' . $provider . '/start')) ?>">
        <?= csrf_field() ?>
        <button class="btn btn-outline-secondary w-100" type="submit">Continue with <?= e($label) ?></button>
      </form>
    <?php endforeach; ?>
  </div>
  <div class="d-flex align-items-center gap-3 mb-3 text-muted small"><hr class="flex-grow-1">or use email<hr class="flex-grow-1"></div>
<?php endif; ?>
