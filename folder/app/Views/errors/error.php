<div class="text-center py-5">
  <h1 class="display-4 text-muted"><?= (int) $code ?></h1>
  <h2><?= e($title) ?></h2>
  <p class="text-muted"><?= e($message) ?></p>
  <a href="<?= e(url('/')) ?>" class="btn btn-primary">Go to home page</a>
</div>
