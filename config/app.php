<?php
declare(strict_types=1);
use App\Core\Env;

$appEnv = Env::get('APP_ENV', 'production');
$appUrl = rtrim((string) Env::get('APP_URL', 'https://papermuglab.com'), '/');
$analyticsId = trim((string) Env::get('GA_MEASUREMENT_ID', ''));
$productionHost = in_array(strtolower((string) parse_url($appUrl, PHP_URL_HOST)), ['papermuglab.com', 'www.papermuglab.com'], true);
// Production installs with no configured ID (including blank legacy .env values) use the site's GA4 property.
// Other environments remain opt-in; an explicit ID overrides the default, and "off" disables the direct tag.
if ($analyticsId === '' && $appEnv === 'production' && Env::get('APP_PROFILE', '') !== 'local' && $productionHost) {
    $analyticsId = 'G-1L6296CN7E';
}

// The approved container is opt-in until its unpublished workspace has been reviewed.
$gtmId = trim((string) Env::get('GTM_CONTAINER_ID', ''));
if ($gtmId === '' && $appEnv === 'production' && Env::get('APP_PROFILE', '') !== 'local' && $productionHost) {
    $gtmId = 'GTM-WTGDZMPV';
}
if (!Env::bool('GTM_ENABLED', false) || !preg_match('/^GTM-[A-Z0-9]+$/D', $gtmId)
    || !preg_match('/^G-[A-Z0-9]+$/D', $analyticsId)) {
    $gtmId = '';
}

return [
    'env'      => $appEnv,
    'debug'    => Env::bool('APP_DEBUG', false),
    'url'      => $appUrl,
    'session_cookie_domain' => trim((string) Env::get('SESSION_COOKIE_DOMAIN', '')),
    'timezone' => Env::get('APP_TIMEZONE', 'Asia/Kolkata'),
    'force_https' => Env::bool('FORCE_HTTPS', false),
    'analytics_id' => $analyticsId,
    'gtm_id' => $gtmId,
    'recaptcha_site_key' => trim((string) Env::get('RECAPTCHA_SITE_KEY', '')),
    'recaptcha_secret_key' => trim((string) Env::get('RECAPTCHA_SECRET_KEY', '')),
    'name'     => 'Subscription Store',
];

