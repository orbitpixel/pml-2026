<?php $nav = $nav ?? ''; $biz = setting('business_name', 'Subscription Store');
$items = ['dashboard' => ['/admin', 'Dashboard'], 'plans' => ['/admin/plans', 'Plans'], 'coupons' => ['/admin/coupons', 'Coupons'], 'customers' => ['/admin/customers', 'Customers'], 'orders' => ['/admin/orders', 'Orders'], 'payments' => ['/admin/payments', 'Payments'], 'reports' => ['/admin/reports', 'Reports'], 'settings' => ['/admin/settings', 'Settings']]; ?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title ?? 'Admin') ?> | Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(asset('app.css')) ?>?v=20261114-issue-report" rel="stylesheet">

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-1L6296CN7E"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-1L6296CN7E');
</script>

</head><body class="admin-theme">
<nav class="navbar navbar-dark admin-mobile-nav d-md-none">
  <div class="container-fluid">
    <span class="navbar-brand"><?= e($biz) ?> Admin</span>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#side" aria-label="Toggle menu"><span class="navbar-toggler-icon"></span></button>
  </div>
</nav>
<div class="admin-frame">
  <aside class="admin-side collapse d-md-flex" id="side">
    <div class="admin-sidebar-inner">
    <a class="admin-brand d-none d-md-block" href="<?= e(url('/admin')) ?>"><?= e($biz) ?><span>Admin workspace</span></a>
    <ul class="nav flex-column admin-nav">
      <?php foreach ($items as $k => [$href, $label]): ?>
        <li class="nav-item"><a class="nav-link <?= $nav === $k ? 'active' : '' ?>" href="<?= e(url($href)) ?>"><?= e($label) ?></a></li>
      <?php endforeach; ?>
      <li class="nav-item admin-nav-secondary"><a class="nav-link" href="<?= e(url('/')) ?>">View store</a></li>
      <li class="nav-item"><form method="post" action="<?= e(url('/logout')) ?>"><?= csrf_field() ?><button class="btn btn-link nav-link text-start">Log out</button></form></li>
    </ul>
    <div class="admin-sidebar-note"><span>Subscription management</span><strong><?= e($biz) ?></strong><small>Admin console</small></div>
    </div>
  </aside>
  <main class="admin-content">
    <?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
    <?= $content ?>
  </main>
</div>
<footer class="admin-cookie-footer"><a href="<?= e(url('/cookie-policy')) ?>">Cookie Policy</a><button class="cookie-settings-trigger" type="button" data-cookie-settings>Cookie settings</button></footer>
<?php require BASE_PATH . '/app/Views/partials/cookie-consent.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
