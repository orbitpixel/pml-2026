<?php
$analyticsId = (string) \App\Core\Config::get('app.analytics_id', '');
$analyticsId = preg_match('/^G-[A-Z0-9]+$/D', $analyticsId) ? $analyticsId : '';
// Use the existing privacy-restricted trial analytics, never GTM/Clarity or chat on this form.
$isSparkTrial = true;
$gtmId = $clarityId = '';
?>
<!doctype html><html lang="en-IN"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | Paper Mug Lab</title>
<meta name="description" content="<?= e($metaDescription) ?>">
<meta name="robots" content="<?= $phase === 'ended' ? 'noindex, follow' : 'index, follow' ?>">
<link rel="canonical" href="<?= e(canonical_url('/republic-day-offer')) ?>">
<meta property="og:title" content="<?= e($title) ?> | Paper Mug Lab">
<meta property="og:description" content="<?= e($metaDescription) ?>"><meta property="og:type" content="website">
<meta property="og:url" content="<?= e(canonical_url('/republic-day-offer')) ?>">
<meta property="og:image" content="<?= e(asset('pml-social.png')) ?>">
<link rel="icon" href="<?= e(asset('favicon.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap">
<link rel="stylesheet" href="<?= e(asset('app.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('republic-day.css')) ?>?v=2-fonts-motion">
<?php if ($available): ?><link rel="stylesheet" href="<?= e(asset('republic-day-offer-bar.css')) ?>?v=2"><?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('hero-mobile.css')) ?>?v=1" media="(max-width: 767px)">
</head><body class="rd-body">
<a class="rd-skip" href="#main-content">Skip to main content</a>
<?php if ($available): $republicBarHref = '#claim'; require BASE_PATH . '/app/Views/partials/republic-day-offer-bar.php'; endif; ?>
<header class="rd-header"><div class="rd-wrap rd-header-inner">
<a href="<?= e(url('/')) ?>" class="rd-brand"><img src="<?= e(asset('pml-logo.svg')) ?>" alt="" width="38" height="38">Paper Mug Lab</a>
<nav aria-label="Campaign navigation"><a href="#benefits">Benefits</a><a href="#faq">FAQs</a><a class="rd-button rd-nav-cta" href="#claim"><?= $available ? 'Claim offer' : 'Offer details' ?></a></nav>
</div></header>
<main id="main-content" tabindex="-1"><?= $content ?></main>
<footer class="rd-footer"><div class="rd-wrap"><a href="<?= e(url('/')) ?>" class="rd-brand">Paper Mug Lab</a><nav aria-label="Legal information"><a href="<?= e(url('/support')) ?>">Support</a><a href="<?= e(url('/privacy-policy')) ?>">Privacy</a><a href="<?= e(url('/terms-and-conditions')) ?>">Terms</a><button class="rd-link-button" type="button" data-cookie-settings>Cookie settings</button></nav><small>© <?= date('Y') ?> Paper Mug Lab.</small></div></footer>
<?php require BASE_PATH . '/app/Views/partials/cookie-consent.php'; ?>
<script defer src="<?= e(asset('republic-day.js')) ?>?v=2-fonts-motion"></script>
</body></html>