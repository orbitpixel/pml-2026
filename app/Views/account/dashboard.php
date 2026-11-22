<h1 class="h4 mb-3">My subscriptions</h1>
<?php if (!$subs): ?>
  <div class="alert alert-info">You do not have any subscriptions yet. <a href="<?= e(url('/')) ?>" class="alert-link">Browse plans</a></div>
<?php endif; ?>
<div class="row g-3">
<?php foreach ($subs as $s): ?>
  <div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body">
    <div class="d-flex justify-content-between align-items-start">
      <h2 class="h5 mb-1"><?= e($s['plan_name']) ?></h2><?= status_badge($s['eff_status']) ?>
    </div>
    <p class="text-muted small mb-2">Valid <?= e(fdate($s['start_date'])) ?> to <strong><?= e(fdate($s['end_date'])) ?></strong></p>
    <?php if ($s['eff_status'] === 'active'): ?>
      <p class="mb-2"><?= $s['days_left'] >= 0 ? (int) $s['days_left'] . ' day(s) left' : '' ?></p>
    <?php elseif ($s['eff_status'] === 'grace'): ?>
      <div class="alert alert-warning py-2 small">Your subscription has ended but you still have access until <strong><?= e(fdate($s['grace_end_date'])) ?></strong>. Renew now and you will not lose any days.</div>
    <?php elseif ($s['eff_status'] === 'expired'): ?>
      <div class="alert alert-danger py-2 small">This subscription expired on <?= e(fdate($s['grace_end_date'])) ?>. Access has been removed. Renew to start a new term.</div>
    <?php elseif ($s['eff_status'] === 'cancelled'): ?>
      <div class="alert alert-secondary py-2 small">This subscription was cancelled. Contact support if you have questions.</div>
    <?php endif; ?>
    <p class="small mb-2">Access: <strong><?= $s['has_access'] ? 'Yes' : 'No' ?></strong></p>
    <?php if ($s['renew']['allowed']): ?>
      <a class="btn btn-primary btn-sm" href="<?= e(url('/account/renew/' . $s['id'])) ?>">Renew</a>
    <?php elseif ($s['renew']['reason']): ?>
      <p class="small text-danger mb-0"><?= e($s['renew']['reason']) ?></p>
    <?php endif; ?>
  </div></div></div>
<?php endforeach; ?>
</div>
