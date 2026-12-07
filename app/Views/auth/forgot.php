<div class="row justify-content-center"><div class="col-md-6 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
  <h1 class="h4 mb-3">Forgot password</h1>
  <p class="text-muted small">Enter your email and we will send you a link to reset your password.</p>
  <form method="post" action="<?= e(url('/forgot-password')) ?>" novalidate><?= csrf_field() ?>
    <?= input_field('email', 'Email', ['type' => 'email', 'required' => true]) ?>
    <button class="btn btn-primary w-100">Send reset link</button>
  </form>
  <p class="mt-3 mb-0 small"><a href="<?= e(url('/login')) ?>">Back to log in</a></p>
</div></div></div></div>
