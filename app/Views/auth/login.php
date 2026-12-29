<div class="row justify-content-center"><div class="col-md-6 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
  <h1 class="h4 mb-3">Log in</h1>
  <?php require BASE_PATH . '/app/Views/partials/social-auth.php'; ?>
  <form method="post" action="<?= e(url('/login')) ?>" novalidate><?= csrf_field() ?>
    <?= input_field('email', 'Email', ['type' => 'email', 'required' => true, 'autocomplete' => 'email']) ?>
    <?= input_field('password', 'Password', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
    <?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
    <button class="btn btn-primary w-100">Log in</button>
  </form>
  <div class="d-flex justify-content-between mt-3 small"><a href="<?= e(url('/forgot-password')) ?>">Forgot password?</a><a href="<?= e(url('/register')) ?>">Create an account</a></div>
</div></div></div></div>
