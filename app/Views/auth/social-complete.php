<div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
  <h1 class="h4 mb-3">Complete your registration</h1>
  <p class="small">Signed in with <?= e($providerLabel) ?>. Confirm your details to create your Paper Mug Lab account.</p>
  <p class="small text-break"><strong>Verified email:</strong> <?= e($identity['email']) ?></p>
  <form method="post" action="<?= e(url('/auth/social/complete')) ?>" novalidate><?= csrf_field() ?>
    <?= input_field('name','Full name',['required'=>true,'maxlength'=>100,'autocomplete'=>'name','value'=>$identity['name']]) ?>
    <?= input_field('phone','Phone',['type'=>'tel','required'=>true,'inputmode'=>'numeric','maxlength'=>15,'autocomplete'=>'tel','help'=>'Digits only, 10 to 15 characters.']) ?>
    <?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
    <button class="btn btn-primary w-100" type="submit">Create account</button>
  </form>
  <p class="mt-3 mb-0 small"><a href="<?= e(url('/login')) ?>">Return to login</a></p>
</div></div></div></div>
