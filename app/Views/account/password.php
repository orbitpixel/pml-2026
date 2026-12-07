<div class="row"><div class="col-md-7 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
  <h1 class="h4 mb-3">Change password</h1>
  <form method="post" action="<?= e(url('/account/password')) ?>" novalidate><?= csrf_field() ?>
    <?= input_field('current_password', 'Current password', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
    <?= input_field('password', 'New password', ['type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'help' => 'At least 8 characters with letters and numbers.']) ?>
    <?= input_field('password_confirmation', 'Confirm new password', ['type' => 'password', 'required' => true, 'autocomplete' => 'new-password']) ?>
    <button class="btn btn-primary">Change password</button>
  </form>
</div></div></div></div>
