<div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
  <h1 class="h4 mb-3">Create your account</h1>
  <?php require BASE_PATH . '/app/Views/partials/social-auth.php'; ?>
  <form method="post" action="<?= e(url('/register')) ?>" novalidate><?= csrf_field() ?>
    <?= input_field('name', 'Full name', ['required' => true, 'maxlength' => 100, 'autocomplete' => 'name']) ?>
    <?= input_field('email', 'Email', ['type' => 'email', 'required' => true, 'autocomplete' => 'email']) ?>
    <?= input_field('phone', 'Phone', ['type' => 'tel', 'required' => true, 'inputmode' => 'numeric', 'maxlength' => 15, 'help' => 'Digits only, 10 to 15 characters.', 'autocomplete' => 'tel']) ?>
    <?= input_field('password', 'Password', ['type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'help' => 'At least 8 characters with letters and numbers.']) ?>
    <?= input_field('password_confirmation', 'Confirm password', ['type' => 'password', 'required' => true, 'autocomplete' => 'new-password']) ?>
    <?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
    <button class="btn btn-primary w-100">Create account</button>
  </form>
  <p class="mt-3 mb-0 small">Already registered? <a href="<?= e(url('/login')) ?>">Log in</a></p>
</div></div></div></div>
