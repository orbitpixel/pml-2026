<?php
declare(strict_types=1);
use App\Core\Env;
return [
    'env'      => Env::get('APP_ENV', 'production'),
    'debug'    => Env::bool('APP_DEBUG', false),
    'url'      => rtrim((string) Env::get('APP_URL', 'https://papermuglab.com'), '/'),
    'session_cookie_domain' => trim((string) Env::get('SESSION_COOKIE_DOMAIN', '')),
    'timezone' => Env::get('APP_TIMEZONE', 'Asia/Kolkata'),
    'force_https' => Env::bool('FORCE_HTTPS', false),
    'analytics_id' => Env::get('GA_MEASUREMENT_ID', ''),
    'gtm_id' => Env::get('GTM_CONTAINER_ID', ''),
    'recaptcha_site_key' => trim((string) Env::get('RECAPTCHA_SITE_KEY', '')),
    'recaptcha_secret_key' => trim((string) Env::get('RECAPTCHA_SECRET_KEY', '')),
    'name'     => 'Subscription Store',
];
