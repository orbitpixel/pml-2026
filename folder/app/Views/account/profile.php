<div class="row"><div class="col-lg-8"><div class="card shadow-sm"><div class="card-body p-4">
  <h1 class="h4 mb-3">My profile</h1>
  <form method="post" action="<?= e(url('/account/profile')) ?>" novalidate><?= csrf_field() ?>
    <div class="row">
      <div class="col-md-6"><?= input_field('name', 'Full name', ['value' => $user['name'], 'required' => true, 'maxlength' => 100]) ?></div>
      <div class="col-md-6"><?= input_field('email_display', 'Email', ['value' => $user['email'], 'readonly' => true, 'help' => 'Email cannot be changed.']) ?></div>
      <div class="col-md-6"><?= input_field('phone', 'Phone', ['value' => $user['phone'], 'required' => true, 'inputmode' => 'numeric', 'maxlength' => 15]) ?></div>
      <div class="col-md-6"><?= input_field('postal_code', 'PIN code', ['value' => $user['postal_code'], 'maxlength' => 6, 'inputmode' => 'numeric']) ?></div>
    </div>
    <?= input_field('address', 'Address', ['value' => $user['address'], 'maxlength' => 255]) ?>
    <div class="row">
      <div class="col-md-6"><?= input_field('city', 'City', ['value' => $user['city'], 'maxlength' => 100]) ?></div>
      <div class="col-md-6"><?= select_field('state_code', 'State (billing)', state_options($states), ['value' => $user['state_code'], 'required' => true, 'placeholder' => 'Select state', 'help' => 'Used to work out CGST/SGST or IGST on your invoice.']) ?></div>
      <div class="col-md-6"><?= input_field('country_display', 'Country', ['value' => 'India', 'readonly' => true]) ?></div>
      <div class="col-md-6"><?= input_field('gst_no', 'GSTIN (optional)', ['value' => $user['gst_no'], 'maxlength' => 15, 'help' => 'If given, it appears on your invoice. The first two digits must match your state.']) ?></div>
    </div>
    <button class="btn btn-primary">Save changes</button>
  </form>
</div></div></div></div>
