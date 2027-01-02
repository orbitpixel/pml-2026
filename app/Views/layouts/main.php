<?php
use App\Core\Auth;
$u = Auth::user();
$biz = setting('business_name', 'Paper Mug Lab');
$nav = $nav ?? '';
$pageTitle = ($title ?? 'Home') . ' | ' . $biz;
// Keep article titles concise; the brand is already declared in og:site_name.
if (($ogType ?? '') === 'article') {
    $pageTitle = (string) ($title ?? 'Insights');
}
$pageDescription = $metaDescription ?? 'Affordable shared hosting, cloud servers, software development and support from Paper Mug Lab.';
$pageUrl = canonical_url($canonicalUrl ?? \App\Core\Request::path());
$hostingLandingPath = \App\Core\Request::path();
$isHostingLanding = in_array($hostingLandingPath, ['/web-hosting', '/cloud', '/dedicated-server'], true)
    || (preg_match('#^/web-hosting/([^/]+)$#D', $hostingLandingPath, $hostingMatch) && isset(\App\Services\HostingLandingPages::PAGES[$hostingMatch[1]]));
$socialImage = $insightImage ?? asset($isHostingLanding ? 'pml-social.png' : 'pml-logo.svg');
$brandLogo = asset('pml-logo.svg');
$ogType = ($ogType ?? 'website') === 'article' ? 'article' : 'website';
$path = \App\Core\Request::path();
$isCustomerDashboard = $u && $u['role'] === 'user' && str_starts_with($path, '/account');
$isPrivatePage = preg_match('#^/(admin|account|checkout|pay|payment|auth)(/|$)#', $path)
    || in_array($path, ['/login', '/register', '/forgot-password'], true)
    || str_starts_with($path, '/reset-password/');
$robots = $robots ?? ($isPrivatePage ? 'noindex, nofollow' : 'index, follow');
$analyticsId = (string) \App\Core\Config::get('app.analytics_id', '');
$analyticsId = preg_match('/^G-[A-Z0-9]+$/i', $analyticsId) ? $analyticsId : '';
$isSparkTrial = $path === '/web-hosting/spark-trial';
// Show only during the server-enforced campaign and while the actual annual Spark plan is available.
$showRepublicBar = false;
if (!$isPrivatePage && http_response_code() < 400 && \App\Controllers\RepublicDayController::campaignPhase() === 'active') {
    try {
        $showRepublicBar = \App\Services\HostingLandingPages::starterOffer(\App\Models\Plan::active()) !== [];
    } catch (\Throwable $e) {
        // An unavailable offer must not prevent normal public pages from rendering.
        $showRepublicBar = false;
    }
}
// Trial uses only the consent-managed direct GA4 tag; GTM and Clarity remain disabled there.
$analyticsId = $isPrivatePage ? '' : $analyticsId;
$gtmId = (string) \App\Core\Config::get('app.gtm_id', '');
$gtmId = !$isPrivatePage && !$isSparkTrial && preg_match('/^GTM-[A-Z0-9]+$/i', $gtmId) ? $gtmId : '';
// Clarity records interactions: permit only anonymous, successful public content pages.
$clarityPages = ['/', '/web-hosting', '/paas', '/about', '/ai-development', '/website-deployment', '/design', '/saas', '/mobility', '/business-communication', '/crm', '/ecommerce', '/blogs', '/website-maintenance-support', '/clients', '/work', '/insights'];
$clarityContentPage = in_array($path, $clarityPages, true)
    || (preg_match('#^/web-hosting/([^/]+)$#D', $path, $clarityMatch) && isset(\App\Services\HostingLandingPages::PAGES[$clarityMatch[1]]))
    || ($ogType === 'article' && preg_match('#^/insights/[a-z0-9-]+$#D', $path));
$isPmlDesign = !$isPrivatePage && !$isSparkTrial && ($clarityContentPage || $isHostingLanding);
$clarityId = (!$u && !$isPrivatePage && !$isSparkTrial && $clarityContentPage && http_response_code() < 400
    && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') ? 'zwfpr5d7j5' : '';
$organizationId = url('/') . '#organization';
$websiteSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => $organizationId,
            'name' => $biz,
            'url' => url('/'),
            'logo' => $brandLogo,
        ],
        [
            '@type' => 'WebSite',
            '@id' => url('/') . '#website',
            'url' => url('/'),
            'name' => $biz,
            'publisher' => ['@id' => $organizationId],
            'inLanguage' => 'en',
        ],
        [
            '@type' => 'WebPage',
            '@id' => $pageUrl . '#webpage',
            'url' => $pageUrl,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => url('/') . '#website'],
            'inLanguage' => 'en',
        ],
    ],
];
if (!empty($serviceSchema) && is_array($serviceSchema)) {
    $websiteSchema['@graph'][] = [
        '@type' => 'Service',
        '@id' => $pageUrl . '#service',
        'name' => (string) ($serviceSchema['name'] ?? $pageTitle),
        'serviceType' => (string) ($serviceSchema['serviceType'] ?? $serviceSchema['name'] ?? $pageTitle),
        'description' => $pageDescription,
        'url' => $pageUrl,
        'provider' => ['@id' => $organizationId],
        'areaServed' => $serviceSchema['areaServed'] ?? ['@type' => 'Country', 'name' => 'India'],
        ...(!empty($serviceSchema['offers']) ? ['offers' => $serviceSchema['offers']] : []),
    ];
}
// Use one breadcrumb trail for both visible navigation and structured data.
$publicLabels = [
    '/tools' => 'Free Tools',
    '/web-hosting' => 'Web Hosting', '/cloud' => 'Cloud Hosting', '/dedicated-server' => 'Dedicated Servers', '/paas' => 'PaaS',
    '/about' => 'About', '/ai-development' => 'AI Development', '/website-deployment' => 'Website Deployment',
    '/design' => 'Design', '/saas' => 'SaaS', '/mobility' => 'Mobility', '/business-communication' => 'Business Communication',
    '/crm' => 'CRM', '/ecommerce' => 'eCommerce', '/blogs' => 'Blogs', '/partner' => 'Partner',
    '/website-maintenance-support' => 'Maintenance and Support', '/clients' => 'Clients', '/work' => 'Products',
    '/insights' => 'Insights', '/lets-discuss' => 'Contact', '/report-issue' => 'Report an Issue', '/support' => 'Support',
    '/terms-and-conditions' => 'Terms and Conditions', '/refund-policy' => 'Refund Policy', '/privacy-policy' => 'Privacy Policy', '/cookie-policy' => 'Cookie Policy',
];
$breadcrumbs = [];
if (!$isPrivatePage && http_response_code() < 400) {
    if (isset($publicLabels[$path])) {
        $breadcrumbs = [['Home', url('/')], [$publicLabels[$path], $pageUrl]];
    } elseif ($isSparkTrial) {
        $breadcrumbs = [['Home', url('/')], ['Web Hosting', canonical_url('/web-hosting')], ['Spark Trial', $pageUrl]];
    } elseif (preg_match('#^/web-hosting/([^/]+)$#D', $path, $match) && isset(\App\Services\HostingLandingPages::PAGES[$match[1]])) {
        $breadcrumbs = [['Home', url('/')], ['Web Hosting', canonical_url('/web-hosting')], [\App\Services\HostingLandingPages::PAGES[$match[1]][0], $pageUrl]];
    } elseif (preg_match('#^/tools/([^/]+)$#D', $path, $match) && isset(\App\Services\FreeTools::PAGES[$match[1]])) {
        $breadcrumbs = [['Home', url('/')], ['Free Tools', canonical_url('/tools')], [\App\Services\FreeTools::PAGES[$match[1]][0], $pageUrl]];
    } elseif ($ogType === 'article' && str_starts_with($path, '/insights/')) {
        $breadcrumbs = [['Home', url('/')], ['Insights', canonical_url('/insights')], [(string) $title, $pageUrl]];
    }
}
if ($breadcrumbs) {
    $items = [];
    foreach ($breadcrumbs as $index => [$label, $href]) {
        $items[] = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $label, 'item' => $href];
    }
    $websiteSchema['@graph'][2]['breadcrumb'] = ['@id' => $pageUrl . '#breadcrumb'];
    $websiteSchema['@graph'][] = ['@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb', 'itemListElement' => $items];
}
if ($ogType === 'article') {
    $websiteSchema['@graph'][] = [
        '@type' => 'Article',
        'headline' => (string) ($title ?? 'Home'),
        'description' => $pageDescription,
        'image' => [$socialImage],
        'mainEntityOfPage' => ['@id' => $pageUrl . '#webpage'],
        'author' => ['@id' => $organizationId],
        'publisher' => ['@id' => $organizationId],
    ];
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<meta name="robots" content="<?= e($robots . (isset($insightImage) ? ", max-image-preview:large" : "")) ?>">
<link rel="canonical" href="<?= e($pageUrl) ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:site_name" content="<?= e($biz) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDescription) ?>">
<meta property="og:url" content="<?= e($pageUrl) ?>">
<meta property="og:image" content="<?= e($socialImage) ?>">
<?php if (isset($insightImage)): ?>
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<?php endif; ?>
<meta property="og:image:alt" content="<?= e(isset($insightImage) ? ($title . " — article cover") : ($biz . " — web hosting, cloud servers and software development")) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDescription) ?>">
<meta name="twitter:image" content="<?= e($socialImage) ?>">
<?php if (isset($insightImage)): ?><meta name="twitter:image:alt" content="<?= e($title . " — article cover") ?>"><?php endif; ?>
<meta name="google-site-verification" content="J9DeDtKvGTC4EEzKLEuVTyAhQK6kxGDS2GVB-6dheMA" />
<script type="application/ld+json"><?= json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<link rel="icon" type="image/svg+xml" href="<?= e($brandLogo) ?>">
<link rel="icon" type="image/png" sizes="96x96" href="<?= e(asset('favicon.png')) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('apple-touch-icon.png')) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php if ($isCustomerDashboard || $isPmlDesign): ?><link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet"><?php endif; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(asset('app.css')) ?>?v=20261210-skip-focus" rel="stylesheet">
<?php if ($isHostingLanding): ?><link href="<?= e(asset('hosting-landing-v2.css')) ?>?v=5-christmas" rel="stylesheet"><?php endif; ?>
<?php if ($isSparkTrial): ?><link href="<?= e(asset('spark-trial.css')) ?>?v=2" rel="stylesheet"><?php endif; ?>
<?php if ($isPmlDesign): ?><link href="<?= e(asset('pml-design-system.css')) ?>?v=2" rel="stylesheet"><?php endif; ?>
<?php if ($showRepublicBar): ?><link href="<?= e(asset('republic-day-offer-bar.css')) ?>?v=2" rel="stylesheet"><?php endif; ?>
<?php if (!$isPrivatePage): ?><link href="<?= e(asset('hero-mobile.css')) ?>?v=1" rel="stylesheet" media="(max-width: 767px)"><?php endif; ?>
</head><body class="<?= $isPmlDesign ? 'pml-design-system ' : '' ?>site-theme d-flex flex-column min-vh-100 <?= $path === '/' ? 'site-home' : '' ?> <?= $isCustomerDashboard ? 'customer-dashboard-theme' : '' ?>">
<a class="pml-skip-link" href="#main-content">Skip to main content</a>
<?php if ($showRepublicBar): require BASE_PATH . '/app/Views/partials/republic-day-offer-bar.php'; endif; ?>
<nav class="navbar navbar-expand-xxl site-navbar" aria-label="Primary navigation">
  <div class="container site-navbar-inner">
    <a class="navbar-brand site-brand" href="<?= e(url('/')) ?>"><img class="site-brand-logo" src="<?= e(asset('pml-logo.svg')) ?>" alt=""><span class="site-brand-copy"><?= e($biz) ?><small>HOST. BUILD. SCALE.</small></span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#site-primary-nav" aria-controls="site-primary-nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="site-primary-nav">
    <ul class="navbar-nav ms-auto site-primary-nav site-header-menu">
      <li class="nav-item dropdown">
        <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Development</button>
        <ul class="dropdown-menu site-header-dropdown">
          <li><a class="dropdown-item <?= $nav === 'ai-development' ? 'active' : '' ?>" href="<?= e(url('/ai-development')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v18M3 12h18M5.6 5.6l12.8 12.8M18.4 5.6 5.6 18.4"/><circle cx="12" cy="12" r="4"/></svg></span><span>AI Development</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'website-deployment' ? 'active' : '' ?>" href="<?= e(url('/website-deployment')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 18h18M5 15l7-7 7 7"/><path d="M12 8V3m0 0L9 6m3-3 3 3"/></svg></span><span>Website Deployment</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'design' ? 'active' : '' ?>" href="<?= e(url('/design')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 9 9c0-1.1-.9-2-2-2h-2.2c-1.1 0-2-.9-2-2V6c0-1.7-1.3-3-3-3Z"/><circle cx="7.5" cy="11.5" r=".8"/><circle cx="10" cy="7.5" r=".8"/><circle cx="15" cy="8.5" r=".8"/></svg></span><span>Design</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'website-maintenance-support' ? 'active' : '' ?>" href="<?= e(url('/website-maintenance-support')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><span>Support</span></a></li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Industries we serve</button>
        <ul class="dropdown-menu site-header-dropdown">
          <li><a class="dropdown-item <?= $nav === 'saas' ? 'active' : '' ?>" href="<?= e(url('/saas')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 18V6l8-3 8 3v12l-8 3-8-3Z"/><path d="m4 6 8 3 8-3M12 9v12"/></svg></span><span>SAAS</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'mobility' ? 'active' : '' ?>" href="<?= e(url('/mobility')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg></span><span>Mobility</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'business-communication' ? 'active' : '' ?>" href="<?= e(url('/business-communication')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h9a4 4 0 0 1 4 4v8Z"/><path d="M8 10h8M8 14h5"/></svg></span><span>Business Communication</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'crm' ? 'active' : '' ?>" href="<?= e(url('/crm')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M17 8h4M19 6v4"/></svg></span><span>CRM</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'ecommerce' ? 'active' : '' ?>" href="<?= e(url('/ecommerce')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 6h2l2 11h10l2-8H7"/><circle cx="9" cy="20" r="1"/><circle cx="17" cy="20" r="1"/></svg></span><span>eCommerce</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'blogs' ? 'active' : '' ?>" href="<?= e(url('/blogs')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 3h14v18H5zM8 7h8M8 11h8M8 15h5"/></svg></span><span>Blogs</span></a></li>
        </ul>
      </li>
      <li class="nav-item"><a class="nav-link <?= $nav === 'clients' ? 'active' : '' ?>" href="<?= e(url('/clients')) ?>">Clients</a></li>
      <li class="nav-item"><a class="nav-link <?= $nav === 'work' ? 'active' : '' ?>" href="<?= e(url('/work')) ?>">Products</a></li>
      <li class="nav-item dropdown">
        <button class="nav-link dropdown-toggle <?= in_array($nav, ['web-hosting', 'cloud', 'dedicated-server', 'paas'], true) ? 'active' : '' ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false">Hosting</button>
        <ul class="dropdown-menu site-header-dropdown">
          <li><a class="dropdown-item <?= $nav === 'web-hosting' ? 'active' : '' ?>" href="<?= e(url('/web-hosting')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><path d="M7 7h.1M7 17h.1"/></svg></span><span>Hosting</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'cloud' ? 'active' : '' ?>" href="<?= e(url('/cloud')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 18h11a4 4 0 0 0 0-8 6 6 0 0 0-11-2 5 5 0 0 0 0 10Z"/></svg></span><span>Cloud</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'dedicated-server' ? 'active' : '' ?>" href="<?= e(url('/dedicated-server')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M5 9h14M5 16h14M9 5h.1M9 12h.1M9 19h.1"/></svg></span><span>Dedicated Server</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'paas' ? 'active' : '' ?>" href="<?= e(url('/paas')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="m9 8-4 4 4 4m6-8 4 4-4 4"/></svg></span><span>PAAS (Platform as a Service)</span></a></li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">About us</button>
        <ul class="dropdown-menu site-header-dropdown">
          <li><a class="dropdown-item <?= $nav === 'about' ? 'active' : '' ?>" href="<?= e(url('/about')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 21V5l8-3 8 3v16M8 21v-6h8v6M8 9h2M14 9h2M8 13h2M14 13h2"/></svg></span><span>Company</span></a></li>
          <li><a class="dropdown-item <?= $nav === 'partner' ? 'active' : '' ?>" href="<?= e(url('/partner')) ?>"><span class="site-submenu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2"/><path d="M2 20a6 6 0 0 1 12 0M14 15a5 5 0 0 1 8 4"/></svg></span><span>Partner</span></a></li>
        </ul>
      </li>
      <li class="nav-item"><a class="btn btn-sm btn-primary site-discuss-link <?= $nav === 'discuss' ? 'active' : '' ?>" href="<?= e(url('/lets-discuss')) ?>">Let's Discuss</a></li>
      <li class="nav-item">
      <?php if ($u): ?>
        <div class="dropdown">
          <button class="nav-link dropdown-toggle site-profile-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Profile">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg>
          </button>
          <ul class="dropdown-menu dropdown-menu-end site-header-dropdown site-profile-dropdown">
            <li><a class="dropdown-item" href="<?= e(url($u['role'] === 'admin' ? '/admin' : '/account')) ?>"><?= $u['role'] === 'admin' ? 'Admin account' : 'My account' ?></a></li>
            <li><form method="post" action="<?= e(url('/logout')) ?>"><?= csrf_field() ?><button type="submit" class="dropdown-item">Log out</button></form></li>
          </ul>
        </div>
      <?php else: ?>
        <a class="nav-link site-header-login" href="<?= e(url('/login')) ?>">Login</a>
      <?php endif; ?>
      </li>
    </ul>
    </div>
  </div>
</nav>
<main id="main-content" tabindex="-1" class="site-main container flex-grow-1">
  <?php if ($breadcrumbs): ?>
    <nav class="pml-breadcrumb" aria-label="Breadcrumb">
      <ol role="list">
        <?php foreach ($breadcrumbs as $index => [$label, $href]): ?>
          <li><?php if ($index > 0): ?><span aria-hidden="true" class="pml-breadcrumb-separator">/</span><?php endif; ?>
          <?php if ($index === count($breadcrumbs) - 1): ?><span aria-current="page"><?= e($label) ?></span><?php else: ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endif; ?></li>
        <?php endforeach; ?>
      </ol>
    </nav>
  <?php endif; ?>
  <?php if ($u && $u['role'] === 'user' && str_starts_with(\App\Core\Request::path(), '/account') && !str_starts_with(\App\Core\Request::path(), '/account/renew')): ?>
    <ul class="nav nav-pills site-account-nav mb-4">
      <?php foreach (['dashboard' => ['/account', 'My subscriptions'], 'history' => ['/account/purchases', 'Purchase history'], 'profile' => ['/account/profile', 'Profile'], 'password' => ['/account/password', 'Password']] as $k => [$href, $label]): ?>
        <li class="nav-item"><a class="nav-link <?= $nav === $k ? 'active' : '' ?>" href="<?= e(url($href)) ?>"><?= e($label) ?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
  <?= $content ?>
</main>
<footer class="site-footer pml-creative-footer mt-auto">
  <div class="container">
    <div class="pml-footer-grid">
      <div class="pml-footer-brand">
        <a class="pml-footer-brand-link" href="<?= e(url('/')) ?>"><img src="<?= e(asset('pml-logo.svg')) ?>" width="44" height="44" alt=""><span><?= e($biz) ?><small>HOST. BUILD. SCALE.</small></span></a>
        <p>Digital infrastructure, thoughtful design and powerful software for ambitious businesses.</p>
      </div>
      <?php foreach ([
        '01 / HOSTING' => ['/web-hosting' => 'Web Hosting', '/cloud' => 'Cloud Hosting', '/dedicated-server' => 'Dedicated Servers', '/paas' => 'PAAS (Platform as a Service)'],
        '02 / DEVELOPMENT' => ['/ai-development' => 'AI Development', '/website-deployment' => 'Website Deployment', '/design' => 'Design & UI/UX', '/website-maintenance-support' => 'Maintenance & Support'],
        '03 / COMPANY' => ['/about' => 'About', '/clients' => 'Our Clients', '/work' => 'Products', '/insights' => 'Insights', '/tools' => 'Free Tools', '/partner' => 'Become a Partner'],
        '04 / SUPPORT' => ['/support' => 'Customer support', '/report-issue' => 'Report an issue', '/lets-discuss' => 'Contact Us', ($u ? '/account' : '/login') => ($u ? 'My Account' : 'Client Login')],
      ] as $group => $links): ?>
        <nav class="pml-footer-nav" aria-label="<?= e(substr($group, 5)) ?>">
          <h3><?= e($group) ?></h3>
          <ul>
            <?php foreach ($links as $href => $label): ?>
              <li><a href="<?= e(url($href)) ?>"><?= e($label) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endforeach; ?>
    </div>
    <div class="pml-footer-social">
      <p>BUILT IN INDIA. MADE FOR THE WORLD.</p>
      <nav class="pml-footer-social-links" aria-label="Social media">
        <a class="pml-footer-social-icon" data-platform="x" href="https://x.com/papermuglab" target="_blank" rel="noopener noreferrer" aria-label="X (opens in a new tab)" title="X"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-5-7.4L5.4 22H2.2l7.3-8.4L1 2h6.5l4.6 6.8L18.9 2ZM17.8 20h1.7L6.5 4H4.7l13.1 16Z"/></svg></a>
        <a class="pml-footer-social-icon" data-platform="linkedin" href="https://www.linkedin.com/in/leo-ashton-443561372/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn (opens in a new tab)" title="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM2.5 9h3V21h-3ZM9 9h3v1.7c.8-1.3 2-2 3.7-2 3.6 0 4.8 2.3 4.8 5.4V21h-3v-6.2c0-2-.6-3.1-2.3-3.1-1.9 0-3.2 1.3-3.2 3.5V21H9Z"/></svg></a>
        <a class="pml-footer-social-icon" data-platform="instagram" href="https://www.instagram.com/papermug.lab/" target="_blank" rel="noopener noreferrer" aria-label="Instagram (opens in a new tab)" title="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
      </nav>
    </div>
    <div class="pml-footer-legal">
      <span>&copy; <?= date('Y') ?> <?= e($biz) ?>.</span>
      <nav class="site-footer-links" aria-label="Legal information">
        <a href="<?= e(url('/terms-and-conditions')) ?>">Terms &amp; Conditions</a>
        <a href="<?= e(url('/refund-policy')) ?>">Refund Policy</a>
        <a href="<?= e(url('/privacy-policy')) ?>">Privacy Policy</a>
        <a href="<?= e(url('/cookie-policy')) ?>">Cookie Policy</a>
        <button class="cookie-settings-trigger" type="button" data-cookie-settings>Cookie settings</button>
      </nav>
    </div>
    <div class="pml-footer-wordmark" aria-hidden="true">PAPER MUG LAB</div>
  </div>
</footer>
<?php require BASE_PATH . '/app/Views/partials/cookie-consent.php'; ?>
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart;
window.addEventListener('load', function(){
Tawk_LoadStart=new Date();
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/68d7eac38155481949a44876/1j65mq3mh';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
}, {once:true});
</script>
<!--End of Tawk.to Script-->
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) return;
  var toggles = document.querySelectorAll('[data-bs-toggle="dropdown"]');
  toggles.forEach(function (toggle) {
    toggle.addEventListener('click', function (event) {
      event.preventDefault();
      var menu = toggle.parentElement ? toggle.parentElement.querySelector('.dropdown-menu') : null;
      if (!menu) return;
      var isOpen = menu.classList.contains('show');
      document.querySelectorAll('.site-header-menu .dropdown-menu.show').forEach(function (openMenu) {
        openMenu.classList.remove('show');
        if (openMenu.parentElement) openMenu.parentElement.querySelector('[data-bs-toggle="dropdown"]')?.setAttribute('aria-expanded', 'false');
      });
      if (!isOpen) {
        menu.classList.add('show');
        toggle.setAttribute('aria-expanded', 'true');
      }
    });
  });
  document.addEventListener('click', function (event) {
    if (!event.target.closest('.site-header-menu .dropdown')) {
      document.querySelectorAll('.site-header-menu .dropdown-menu.show').forEach(function (menu) {
        menu.classList.remove('show');
      });
      document.querySelectorAll('.site-header-menu [data-bs-toggle="dropdown"][aria-expanded="true"]').forEach(function (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
      });
    }
  });
}, {once:true});
</script>

<?php if ($isPmlDesign && $path === '/'): ?>
<script defer src="<?= e(asset('vendor/gsap.min.js')) ?>"></script>
<script defer src="<?= e(asset('vendor/ScrollTrigger.min.js')) ?>"></script>
<script type="module" src="<?= e(asset('pml-motion.mjs')) ?>?v=2"></script>
<?php endif; ?>
</body></html>

