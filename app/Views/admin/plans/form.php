<?php $p = $plan; $edit = $p !== null; ?>
<h1 class="h4 mb-3"><?= $edit ? 'Edit plan' : 'Add plan' ?></h1>
<div class="row"><div class="col-lg-8"><div class="card shadow-sm"><div class="card-body p-4">
<form method="post" action="<?= e(url($edit ? '/admin/plans/' . $p['id'] : '/admin/plans')) ?>" novalidate><?= csrf_field() ?>
  <?= input_field('name', 'Plan name', ['value' => $p['name'] ?? '', 'required' => true, 'maxlength' => 100]) ?>
  <?= input_field('description', 'Short description', ['value' => $p['description'] ?? '', 'maxlength' => 255]) ?>
  <?= input_field('features', 'Features', ['type' => 'textarea', 'rows' => 5, 'value' => $p['features'] ?? '', 'help' => 'One feature per line.']) ?>
  <div class="row">
    <div class="col-md-4"><?= input_field('price', 'Price (INR)', ['value' => $p['price'] ?? '', 'required' => true, 'inputmode' => 'decimal', 'help' => setting('tax_mode') === 'inclusive' ? 'Tax-inclusive price.' : 'Tax-exclusive price; GST is added at checkout.']) ?></div>
    <div class="col-md-4"><?= input_field('duration_value', 'Duration', ['value' => $p['duration_value'] ?? '1', 'required' => true, 'inputmode' => 'numeric']) ?></div>
    <div class="col-md-4"><?= select_field('duration_unit', 'Unit', ['day' => 'Days', 'month' => 'Months', 'year' => 'Years'], ['value' => $p['duration_unit'] ?? 'month', 'required' => true]) ?></div>
  </div>
  <?= select_field('status', 'Status', ['active' => 'Active (visible on store)', 'inactive' => 'Inactive'], ['value' => $p['status'] ?? 'active']) ?>
  <?php if ($edit): ?><p class="small text-muted">Price changes apply only to future purchases and renewals. Existing invoices are unchanged.</p><?php endif; ?>
  <button class="btn btn-primary">Save plan</button> <a class="btn btn-link" href="<?= e(url('/admin/plans')) ?>">Cancel</a>
</form></div></div></div></div>
