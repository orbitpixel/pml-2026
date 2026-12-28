<?php
declare(strict_types=1);
/**
 * Dependency-free test runner:   php tests/run.php
 * Unit tests (tax + date logic) need no database.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

use App\Controllers\HomeController as H;
use App\Gateways\CashfreeGateway;
use App\Services\{CouponService as C, InsightsRepository as I, SubscriptionService as S, TaxService as T};
use DateTimeImmutable as D;

$pass = 0; $fail = 0;
function check(string $name, mixed $got, mixed $want): void
{
    global $pass, $fail;
    if ($got === $want) { $pass++; echo "  ok   $name\n"; return; }
    $fail++; echo "  FAIL $name\n       got:  " . json_encode($got) . "\n       want: " . json_encode($want) . "\n";
}

$seoController = new H();
ob_start();
$seoController->robots();
$robotsOutput = (string) ob_get_clean();
ob_start();
$seoController->sitemap();
$sitemapOutput = (string) ob_get_clean();
check('robots endpoint permits public crawling, blocks admin, and links sitemap', str_contains($robotsOutput, 'User-agent: *') && str_contains($robotsOutput, 'Disallow: /admin') && str_contains($robotsOutput, 'Sitemap: https://localhost/pml-website/sitemap.xml'), true);
check('sitemap emits clean SEO URLs for public pages and insight articles', str_starts_with($sitemapOutput, '<?xml version="1.0" encoding="UTF-8"?>') && str_contains($sitemapOutput, '<loc>https://localhost/pml-website/</loc>') && str_contains($sitemapOutput, '/web-hosting</loc>') && str_contains($sitemapOutput, '/ai-development</loc>') && str_contains($sitemapOutput, '/about</loc>') && str_contains($sitemapOutput, '/clients</loc>') && !str_contains($sitemapOutput, '/works</loc>') && !str_contains($sitemapOutput, '.php</loc>') && str_contains($sitemapOutput, '/insights/' . I::featured()['slug'] . '</loc>') && str_ends_with(trim($sitemapOutput), '</urlset>'), true);

echo "TaxService\n";
$percentCoupon = ['discount_type' => 'percentage', 'discount_value' => '10.00'];
$fixedCoupon = ['discount_type' => 'fixed', 'discount_value' => '250.00'];
check('10% coupon discounts by 100.00', C::discount('1000.00', $percentCoupon), '100.00');
check('fixed coupon discounts by its amount', C::discount('1000.00', $fixedCoupon), '250.00');
check('coupon discount cannot reduce payable amount below one rupee', C::discount('100.00', ['discount_type' => 'fixed', 'discount_value' => '250.00']), '99.00');
check('coupon-free plans remain payable', C::priceAfterDiscount('1000.00', '999.00'), '1.00');
check('coupon calculation does not increase plans priced below one rupee', C::priceAfterDiscount('0.50', '0.00'), '0.50');
$discountedTax = T::calculate('900.00', 18, 'exclusive', true, '27', '27');
check('GST is calculated after coupon discount', [$discountedTax['subtotal'], $discountedTax['tax_amount'], $discountedTax['amount']], ['900.00', '162.00', '1062.00']);
$r = T::calculate('1000', 18, 'exclusive', true, '27', '27');
check('exclusive same state: tax 180 total 1180', [$r['tax_amount'], $r['amount'], $r['subtotal']], ['180.00', '1180.00', '1000.00']);
check('same state => CGST 9% 90 + SGST 9% 90', [$r['gst_type'], $r['cgst_rate'], $r['cgst_amount'], $r['sgst_rate'], $r['sgst_amount'], $r['igst_amount']], ['cgst_sgst', '9.00', '90.00', '9.00', '90.00', '0.00']);
$r = T::calculate('1000', 18, 'exclusive', true, '27', '29');
check('other state => IGST 18% 180', [$r['gst_type'], $r['igst_rate'], $r['igst_amount'], $r['cgst_amount'], $r['amount']], ['igst', '18.00', '180.00', '0.00', '1180.00']);
$r = T::calculate('1180', 18, 'inclusive', true, '27', '27');
check('inclusive 1180: subtotal 1000 tax 180 total 1180', [$r['subtotal'], $r['tax_amount'], $r['amount']], ['1000.00', '180.00', '1180.00']);
$r = T::calculate('999.99', 18, 'exclusive', true, '27', '27');
check('odd paise: cgst+sgst == tax', bcadd_($r['cgst_amount'], $r['sgst_amount']), $r['tax_amount']);
check('odd paise: total = subtotal + tax', bcadd_($r['subtotal'], $r['tax_amount']), $r['amount']);
$r = T::calculate('0.05', 18, 'exclusive', true, '27', '27');
check('tiny price: parts add up', bcadd_($r['cgst_amount'], $r['sgst_amount']), $r['tax_amount']);
$r = T::calculate('1000', 18, 'inclusive', true, '27', '27'); // 1000/1.18 = 847.457..
check('inclusive rounding: subtotal + tax == price', bcadd_($r['subtotal'], $r['tax_amount']), '1000.00');
check('inclusive rounding: cgst+sgst == tax', bcadd_($r['cgst_amount'], $r['sgst_amount']), $r['tax_amount']);
$r = T::calculate('1000', 18, 'exclusive', false, '27', '27');
check('tax disabled: no tax, total = price', [$r['gst_type'], $r['tax_amount'], $r['amount']], ['none', '0.00', '1000.00']);
check('paise conversion (total x 100)', T::paise('1180.00'), 118000);
check('paise conversion 0.29 (float trap)', T::paise('0.29'), 29);
function bcadd_(string $a, string $b): string { return T::rupees(T::paise($a) + T::paise($b)); }

echo "Cashfree gateway\n";
$cashfreeSecret = 'unit-test-cashfree-secret';
$cashfree = new CashfreeGateway([
    'client_id' => 'unit-test-client',
    'client_secret' => $cashfreeSecret,
    'environment' => 'sandbox',
    'api_version' => '2026-01-01',
    'mock' => false,
]);
$webhookTimestamp = '1794590000';
$webhookBody = json_encode([
    'type' => 'PAYMENT_SUCCESS_WEBHOOK',
    'data' => [
        'order' => ['order_id' => 'ORD260113ABC123'],
        'payment' => ['cf_payment_id' => '123456789', 'payment_status' => 'SUCCESS', 'payment_amount' => 1180.00],
    ],
], JSON_UNESCAPED_SLASHES);
$webhookSignature = base64_encode(hash_hmac('sha256', $webhookTimestamp . $webhookBody, $cashfreeSecret, true));
$webhookResult = $cashfree->handleWebhook($webhookBody, [
    'x-webhook-timestamp' => $webhookTimestamp,
    'x-webhook-signature' => $webhookSignature,
]);
check('Cashfree webhook signature validates raw body plus timestamp', [$webhookResult['valid'], $webhookResult['event']], [true, 'success']);
check('Cashfree webhook extracts order, payment ID, and amount in paise',
    [$webhookResult['gateway_order_id'], $webhookResult['txn_id'], $webhookResult['amount_paise']],
    ['ORD260113ABC123', '123456789', 118000]);
$badWebhook = $cashfree->handleWebhook($webhookBody . ' ', [
    'x-webhook-timestamp' => $webhookTimestamp,
    'x-webhook-signature' => $webhookSignature,
]);
check('Cashfree webhook rejects a changed body', $badWebhook['valid'], false);
check('Cashfree result access token is order-bound',
    $cashfree->verifyResultAccess('ORD260113ABC123', $cashfree->resultAccessToken('ORD260113ABC123'))
        && !$cashfree->verifyResultAccess('ORD260113OTHER', $cashfree->resultAccessToken('ORD260113ABC123')), true);
check('payment page uses Cashfree hosted checkout and not Razorpay', str_contains(file_get_contents(BASE_PATH . '/app/Views/checkout/pay.php'), 'sdk.cashfree.com/js/v3/cashfree.js')
    && !str_contains(file_get_contents(BASE_PATH . '/app/Views/checkout/pay.php'), 'razorpay'), true);
check('system email offers PHP mail and log-only transports with no SMTP controls',
    str_contains(file_get_contents(BASE_PATH . '/app/Views/admin/settings.php'), "'php_mail' => 'PHP mail()'")
        && str_contains(file_get_contents(BASE_PATH . '/app/Views/admin/settings.php'), "'log' => 'Log only (development)'")
        && !str_contains(file_get_contents(BASE_PATH . '/app/Views/admin/settings.php'), 'SMTP host')
        && !is_file(BASE_PATH . '/app/Services/MailSettings.php'), true);
check('PHP mail transport uses admin sender settings and no SMTP config or dependency',
    str_contains(file_get_contents(BASE_PATH . '/app/Services/EmailService.php'), "mail(implode(', ', \$recipients)")
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/EmailService.php'), "SettingsService::get('mail_from'")
        && !str_contains(file_get_contents(BASE_PATH . '/config/gateway.php'), "'mail' =>")
        && !str_contains(file_get_contents(BASE_PATH . '/.env.example'), 'SMTP_PASS')
        && !str_contains(file_get_contents(BASE_PATH . '/config/app.php'), 'APP_ENCRYPTION_KEY')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/EmailService.php'), 'PHP mail() did not accept the message for delivery.')
        && !str_contains(file_get_contents(BASE_PATH . '/composer.json'), 'phpmailer/phpmailer'), true);

echo "SubscriptionService dates\n";
$d = fn(string $s) => new D($s);
check('1 month from 31 Jan 2026 clamps to 28 Feb', S::addDuration($d('2026-01-31'), 1, 'month')->format('Y-m-d'), '2026-02-28');
check('1 month from 31 Jan 2028 clamps to 29 Feb (leap)', S::addDuration($d('2028-01-31'), 1, 'month')->format('Y-m-d'), '2028-02-29');
check('1 year from 29 Feb 2028 => 28 Feb 2029', S::addDuration($d('2028-02-29'), 1, 'year')->format('Y-m-d'), '2029-02-28');
check('3 months from 30 Nov => 28 Feb', S::addDuration($d('2025-11-30'), 3, 'month')->format('Y-m-d'), '2026-02-28');
check('30 days', S::addDuration($d('2026-01-01'), 30, 'day')->format('Y-m-d'), '2026-01-31');

$sub = ['start_date' => '2026-01-01', 'end_date' => '2026-02-01', 'grace_end_date' => '2026-02-16', 'status' => 'active'];
check('new purchase: start today, end +1 month, grace +15', S::computeDates(null, 1, 'month', $d('2026-03-10'), 15), ['start_date' => '2026-03-10', 'end_date' => '2026-04-10', 'grace_end_date' => '2026-04-25']);
check('renew while active: extends from old end date', S::computeDates($sub, 1, 'month', $d('2026-01-20'), 15)['end_date'], '2026-03-01');
check('renew on end date still active', S::effectiveStatus($sub, $d('2026-02-01')), 'active');
check('day after end => grace', S::effectiveStatus($sub, $d('2026-02-02')), 'grace');
check('renew in grace: extends from ORIGINAL end date (no days lost)', S::computeDates($sub, 1, 'month', $d('2026-02-10'), 15), ['start_date' => '2026-01-01', 'end_date' => '2026-03-01', 'grace_end_date' => '2026-03-16']);
check('last grace day is still grace', S::effectiveStatus($sub, $d('2026-02-16')), 'grace');
check('day after grace => expired', S::effectiveStatus($sub, $d('2026-02-17')), 'expired');
check('renew after grace: extends from PAYMENT date', S::computeDates($sub, 1, 'month', $d('2026-03-05'), 15), ['start_date' => '2026-03-05', 'end_date' => '2026-04-05', 'grace_end_date' => '2026-04-20']);
check('cancelled stays cancelled', S::effectiveStatus(['status' => 'cancelled'] + $sub, $d('2026-01-15')), 'cancelled');
check('renewal hidden when > 30 days left', S::renewalState($sub + ['plan_status' => 'active'], $d('2025-12-01'))['allowed'], false);
check('renewal shown at 30 days left', S::renewalState($sub + ['plan_status' => 'active'], $d('2026-01-02'))['allowed'], true);
check('renewal shown in grace', S::renewalState($sub + ['plan_status' => 'active'], $d('2026-02-05'))['allowed'], true);
check('renewal shown when expired', S::renewalState($sub + ['plan_status' => 'active'], $d('2026-06-01'))['allowed'], true);
check('renewal blocked when plan inactive', S::renewalState($sub + ['plan_status' => 'inactive'], $d('2026-02-05'))['allowed'], false);
check('access in grace', S::hasAccess($sub, $d('2026-02-10')), true);
check('no access when expired', S::hasAccess($sub, $d('2026-02-20')), false);

echo "Hosting landing pages\n";
$hostingPages = \App\Services\HostingLandingPages::PAGES;
check('five distinct hosting landing titles', count(array_unique(array_column($hostingPages, 0))), 5);
foreach ($hostingPages as $slug => $page) {
    check('hosting landing sitemap entry: ' . $slug, str_contains($sitemapOutput, '/web-hosting/' . $slug . '</loc>'), true);
}
$starter = ['name' => 'Spark', 'price' => '500.00', 'duration_value' => 1, 'duration_unit' => 'year'];
check('annual starter offer matches exact price and duration', count(\App\Services\HostingLandingPages::starterOffer([$starter])), 1);
check('monthly starter offer is not advertised as annual', \App\Services\HostingLandingPages::starterOffer([array_replace($starter, ['duration_unit' => 'month'])]), []);

$campaignAt = static fn(string $date, ?string $tag = null): ?array => \App\Services\HostingLandingPages::seasonalCampaign($tag, new D($date, new \DateTimeZone('Asia/Kolkata')));
check('Christmas begins on December 5', $campaignAt('2026-12-05')['id'] ?? null, 'spark_christmas_2026');
check('seasonal campaign before Christmas lead-in is hidden', $campaignAt('2026-12-04'), null);
check('Christmas is the default until event day', $campaignAt('2026-12-25')['id'] ?? null, 'spark_christmas_2026');
check('tagged New Year wins during overlapping Christmas window', $campaignAt('2026-12-12', 'spark_newyear_2027')['id'] ?? null, 'spark_newyear_2027');
check('after Christmas New Year takes default priority', $campaignAt('2026-12-26')['id'] ?? null, 'spark_newyear_2027');
check('Christmas tagged link continues through December 28', $campaignAt('2026-12-28', 'spark_christmas_2026')['id'] ?? null, 'spark_christmas_2026');
check('expired Christmas tag falls back to New Year', $campaignAt('2026-12-29', 'spark_christmas_2026')['id'] ?? null, 'spark_newyear_2027');
check('Christmas Instagram tag is allowlisted', \App\Services\HostingLandingPages::campaignTag(['utm_campaign'=>'spark_christmas_2026','utm_source'=>'instagram','utm_medium'=>'organic_social']), 'spark_christmas_2026');
check('Christmas enquiry tag is preserved', \App\Services\HostingLandingPages::campaignQuery('spark_christmas_2026'), '?utm_source=instagram&utm_medium=organic_social&utm_campaign=spark_christmas_2026');
check('seasonal New Year campaign ends after inclusive three-day tail', $campaignAt('2027-01-04')['id'] ?? null, 'spark_newyear_2027');
check('seasonal campaign reverts to standard landing outside windows', $campaignAt('2027-01-05', 'spark_newyear_2027'), null);
check('Republic Day campaign begins on January 6', $campaignAt('2027-01-06')['id'] ?? null, 'spark_republic_day_2027');
check('overlap defaults to nearest upcoming event', $campaignAt('2027-01-25')['id'] ?? null, 'spark_republic_day_2027');
check('valid tagged link selects event within its own window', $campaignAt('2027-01-25', 'spark_valentines_2027')['id'] ?? null, 'spark_valentines_2027');
check('expired tagged campaign does not force outdated creative', $campaignAt('2027-01-30', 'spark_republic_day_2027')['id'] ?? null, 'spark_valentines_2027');
check('next event wins after earlier event when calendars overlap', $campaignAt('2027-02-16')['id'] ?? null, 'spark_womens_day_2027');
check('fiscal year campaign opens on March 12', $campaignAt('2027-03-12')['id'] ?? null, 'spark_financial_year_2027');
check('campaign timezone is IST even if server uses UTC', \App\Services\HostingLandingPages::seasonalCampaign(null, new D('2026-12-04T18:30:00Z'))['id'] ?? null, 'spark_christmas_2026');
check('known tagged Instagram URL is allowlisted', \App\Services\HostingLandingPages::campaignTag(['utm_campaign'=>'spark_newyear_2027','utm_source'=>'instagram','utm_medium'=>'organic_social']), 'spark_newyear_2027');
check('unknown campaign and arbitrary source rejected', \App\Services\HostingLandingPages::campaignTag(['utm_campaign'=>'arbitrary','utm_source'=>'instagram','utm_medium'=>'organic_social']), null);
check('array query input rejected', \App\Services\HostingLandingPages::campaignTag(['utm_campaign'=>['spark_newyear_2027'],'utm_source'=>'instagram','utm_medium'=>'organic_social']), null);
check('unknown redirect tag cannot reach URL', \App\Services\HostingLandingPages::campaignQuery('arbitrary'), '');
check('valid tag preserves enquiry attribution without form details', \App\Services\HostingLandingPages::campaignQuery('spark_newyear_2027'), '?utm_source=instagram&utm_medium=organic_social&utm_campaign=spark_newyear_2027');
echo "InsightsRepository\n";
$performanceSlugs = ['improve-core-web-vitals', 'wordpress-speed-optimization', 'php-mysql-performance-optimization', 'react-website-performance-optimization', 'reduce-server-response-time-ttfb', 'cdn-website-caching-guide'];
$performancePillar = I::findBySlug('website-performance-why-slow');
check('performance pillar links all six guides', array_column(I::related($performancePillar), 'slug'), $performanceSlugs);
foreach ($performanceSlugs as $slug) {
    $guide = I::findBySlug($slug);
    check('performance guide links pillar: ' . $slug, $guide !== null && in_array('website-performance-why-slow', array_column(I::related($guide), 'slug'), true), true);
    check('performance guide sitemap and cover: ' . $slug, str_contains($sitemapOutput, '/insights/' . $slug . '</loc>') && is_file(BASE_PATH . '/content/insight-images/' . $slug . '.svg'), true);
}

$articles = I::all();
$groups = I::grouped();
$featured = I::featured();
check('exactly one insight is featured', count(array_filter($articles, static fn(array $a): bool => $a['featured'])), 1);
check('all non-featured insights appear in category listings', array_sum(array_map(static fn(array $g): int => count($g['articles']), $groups)), count($articles) - 1);
$latest = $articles[count($articles) - 1];
check('latest appended insight is featured automatically', $featured['slug'], $latest['slug']);
check('detail lookup returns CSV article content', I::findBySlug($latest['slug']), $latest);
check('unknown insight slug is not found', I::findBySlug('missing-insight'), null);
$clusterRoutes = file_get_contents(BASE_PATH . '/app/routes.php');
foreach ($articles as $article) {
    $links = I::serviceLinks($article);
    foreach ($links as $path => $label) {
        check('cluster service route exists: ' . $path, str_contains($clusterRoutes, "'" . $path . "'"), true);
    }
    $related = I::related($article);
    $relatedSlugs = array_column($related, 'slug');
    check('related insights exclude self and duplicates: ' . $article['slug'], !in_array($article['slug'], $relatedSlugs, true) && count($relatedSlugs) === count(array_unique($relatedSlugs)) && count($relatedSlugs) <= ($article['slug'] === 'website-performance-why-slow' ? 6 : 2), true);
}
check('hosting cluster includes relevant guides', count(I::forService('/web-hosting')) > 0 && count(I::forService('/web-hosting')) <= 3, true);
check('unknown service has no recommendations', I::forService('/missing-service'), []);

$listHtml = App\Core\View::capture('store/insights', ['featured' => $featured, 'groups' => $groups]);
check('insights list renders every non-featured article', substr_count($listHtml, 'class="insights-article-card"'), count($articles) - 1);
$detailHtml = App\Core\View::capture('store/insight', ['insight' => $latest]);
check('insight detail renders CSV paragraphs and title', str_contains(strip_tags($detailHtml), e($latest['paragraphs'][0])) && str_contains($detailHtml, e($latest['title'])), true);
$discussHtml = App\Core\View::capture('store/discuss', ['email' => 'support@example.com', 'phone' => '+91 99228 63725', 'hours' => 'Weekdays']);
check('discussion page renders enquiry fields, configured reCAPTCHA, and next steps', str_contains($discussHtml, 'name="name"') && str_contains($discussHtml, 'name="service"') && str_contains($discussHtml, 'name="details"') && (!App\Services\Recaptcha::enabled() || str_contains($discussHtml, 'Human verification')) && str_contains($discussHtml, 'We Get to Work'), true);
$loginHtml = App\Core\View::capture('auth/login');
$registerHtml = App\Core\View::capture('auth/register');
check('login and registration offer password authentication with configured reCAPTCHA and no Google sign-in', str_contains($loginHtml, 'name="email"') && (!App\Services\Recaptcha::enabled() || str_contains($loginHtml, 'Human verification')) && str_contains($registerHtml, 'name="password_confirmation"') && (!App\Services\Recaptcha::enabled() || str_contains($registerHtml, 'Human verification')) && str_contains(file_get_contents(BASE_PATH . '/app/Views/partials/recaptcha.php'), 'class="g-recaptcha"') && !str_contains($loginHtml, 'Continue with Google') && !str_contains($registerHtml, 'Sign up with Google'), true);
check('reCAPTCHA is verified on login, registration, and enquiry submissions', str_contains(file_get_contents(BASE_PATH . '/app/Controllers/AuthController.php'), "Recaptcha::verify(\$_POST['g-recaptcha-response'] ?? null)") && substr_count(file_get_contents(BASE_PATH . '/app/Controllers/AuthController.php'), 'Recaptcha::verify(') === 2 && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'Recaptcha::verify($_POST[\'g-recaptcha-response\'] ?? null)') && str_contains(file_get_contents(BASE_PATH . '/config/app.php'), "Env::get('RECAPTCHA_SECRET_KEY', '')") && str_contains(file_get_contents(BASE_PATH . '/app/Services/Recaptcha.php'), 'https://www.google.com/recaptcha/api/siteverify') && str_contains(file_get_contents(BASE_PATH . '/app/Services/Recaptcha.php'), 'hash_equals($expectedHost, $actualHost)'), true);
check('admin can toggle reCAPTCHA while enabled-by-default verification remains server-side', str_contains(file_get_contents(BASE_PATH . '/app/Controllers/Admin/SettingsController.php'), "'recaptcha_enabled' => isset(\$_POST['recaptcha_enabled']) ? '1' : '0'") && str_contains(file_get_contents(BASE_PATH . '/app/Views/admin/settings.php'), 'name="recaptcha_enabled"') && str_contains(file_get_contents(BASE_PATH . '/app/Services/Recaptcha.php'), "SettingsService::bool('recaptcha_enabled', true)") && str_contains(file_get_contents(BASE_PATH . '/app/Services/Recaptcha.php'), 'if (!self::enabled())'), true);
check('admin customer password action sends a one-time email reset link without exposing passwords', str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/admin/customers/{id}/password-reset'") && str_contains(file_get_contents(BASE_PATH . '/app/Views/admin/customers/show.php'), 'Send password reset link') && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/Admin/CustomerController.php'), "hash('sha256', \$token)") && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/Admin/CustomerController.php'), 'expires_at') && str_contains(file_get_contents(BASE_PATH . '/app/Services/NotificationService.php'), 'This link is valid for 1 hour and can only be used once.'), true);
check('admin customer password reset uses PHP mail regardless of the general email transport setting',
    str_contains(file_get_contents(BASE_PATH . '/app/Controllers/Admin/CustomerController.php'), "NotificationService::passwordReset(\$u, url('/reset-password/' . \$token), 'php_mail')")
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/NotificationService.php'), 'public static function passwordReset(array $user, string $link, ?string $driver = null)')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/EmailService.php'), '$driver ??= SettingsService::get(\'mail_driver\', \'log\')')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/EmailService.php'), "if (\$driver !== 'php_mail')"), true);
check('environment configuration supports local and production profiles with safe live defaults', str_contains(file_get_contents(BASE_PATH . '/app/Core/Env.php'), "\$key . '_' . strtoupper(\$profile)") && str_contains(file_get_contents(BASE_PATH . '/app/Core/Env.php'), "['local', 'production']") && str_contains(file_get_contents(BASE_PATH . '/.env.example'), 'APP_PROFILE=local') && str_contains(file_get_contents(BASE_PATH . '/.env.example'), 'APP_DEBUG_PRODUCTION=false') && str_contains(file_get_contents(BASE_PATH . '/.env.example'), 'FORCE_HTTPS_PRODUCTION=true') && str_contains(file_get_contents(BASE_PATH . '/.env.example'), 'CASHFREE_MOCK_PRODUCTION=false'), true);
check('Google OAuth login routes are removed while session cookie settings remain', !str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), '/auth/google') && !str_contains(file_get_contents(BASE_PATH . '/app/Controllers/AuthController.php'), 'googleCallback') && str_contains(file_get_contents(BASE_PATH . '/config/app.php'), "Env::get('SESSION_COOKIE_DOMAIN', '')") && str_contains(file_get_contents(BASE_PATH . '/app/Core/Session.php'), 'validatedCookieDomain'), true);
check('reCAPTCHA invalid tokens are rejected without an external request when enabled', !App\Services\Recaptcha::enabled() || App\Services\Recaptcha::verify('') === false, true);
$authControllerSource = file_get_contents(BASE_PATH . '/app/Controllers/AuthController.php');
$notificationServiceSource = file_get_contents(BASE_PATH . '/app/Services/NotificationService.php');
check('password registrations send a deduplicated welcome email', substr_count($authControllerSource, 'NotificationService::welcome($user)') === 1 && str_contains($notificationServiceSource, "'welcome:user' . \$user['id']") && str_contains($notificationServiceSource, "EmailService::compose('Welcome, ' . e(\$user['name'])"), true);
check('admin receives registration, order, payment, refund, and status event emails',
    str_contains($notificationServiceSource, "ADMIN_EVENT_RECIPIENT = 'no-reply@papermuglab.com'")
        && str_contains($notificationServiceSource, "driver: 'php_mail'")
        && str_contains($notificationServiceSource, 'public static function orderCreated')
        && str_contains($notificationServiceSource, 'notifyAdminPaymentSuccess($orderId)')
        && str_contains($notificationServiceSource, 'admin:payment-failed:order')
        && str_contains($notificationServiceSource, 'admin:refund:order')
        && str_contains($notificationServiceSource, 'admin:order-status:')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), 'NotificationService::orderCreated($id)')
        && str_contains($authControllerSource, 'NotificationService::welcome($user)'), true);
check('purchase confirmation attaches a temporary HTML invoice and removes it after the send attempt',
    str_contains(file_get_contents(BASE_PATH . '/app/Services/NotificationService.php'), 'InvoiceService::createTemporaryHtmlAttachment($inv)')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/NotificationService.php'), 'Your HTML invoice is attached.')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/NotificationService.php'), 'InvoiceService::removeTemporaryHtmlAttachment($invoiceAttachment)')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/InvoiceService.php'), "header('Content-Type: text/html; charset=UTF-8')")
        && !str_contains(file_get_contents(BASE_PATH . '/app/Services/InvoiceService.php'), 'Dompdf')
        && !str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), 'InvoiceService::generateFile(')
        && !str_contains(file_get_contents(BASE_PATH . '/composer.json'), 'dompdf/dompdf'), true);
$temporaryInvoiceDirectory = BASE_PATH . '/storage/tmp/invoices';
if (!is_dir($temporaryInvoiceDirectory)) { @mkdir($temporaryInvoiceDirectory, 0700, true); }
$temporaryInvoicePath = $temporaryInvoiceDirectory . '/test-cleanup-' . bin2hex(random_bytes(6)) . '.html';
$temporaryInvoiceWritten = file_put_contents($temporaryInvoicePath, '<html></html>');
if ($temporaryInvoiceWritten !== false) {
    \App\Services\InvoiceService::removeTemporaryHtmlAttachment($temporaryInvoicePath);
    check('temporary HTML invoice cleanup deletes the attachment', is_file($temporaryInvoicePath), false);
} else {
    check('temporary HTML invoice cleanup deletes the attachment', false, true);
}
@rmdir($temporaryInvoiceDirectory);
$homeHtml = App\Core\View::capture('store/marketing-home', [
    'plans' => [[
        'id' => 42, 'name' => 'Starter', 'description' => 'A sample subscription.',
        'price' => '999.00', 'duration_value' => 1, 'duration_unit' => 'month',
        'feature_list' => ['Monthly updates', 'Email support'],
    ]],
    'taxNote' => 'Prices include GST.',
]);
check('homepage targets web application engineering and links hosting separately', str_contains($homeHtml, 'Web application') && str_contains($homeHtml, 'development for') && str_contains($homeHtml, 'Paper Mug Lab is a web application development company') && str_contains($homeHtml, '/lets-discuss') && !str_contains($homeHtml, 'web-hosting-plans') && !str_contains($homeHtml, '₹999.00'), true);
$goLivePlansHtml = App\Core\View::capture('store/go-live', [
    'plans' => [[
        'id' => 42, 'name' => 'Starter', 'description' => 'A sample subscription.',
        'price' => '999.00', 'duration_value' => 1, 'duration_unit' => 'month',
        'feature_list' => ['Monthly updates', 'Email support'],
    ]],
    'taxNote' => 'Prices include GST.',
]);
check('website deployment service page is separated from hosting subscriptions', str_contains($goLivePlansHtml, 'INFRASTRUCTURE &amp; DEPLOYMENT') && str_contains($goLivePlansHtml, 'Application Deployment') && !str_contains($goLivePlansHtml, 'web-hosting-plans') && str_contains($goLivePlansHtml, '/lets-discuss'), true);
$webHostingHtml = App\Core\View::capture('store/web-hosting', [
    'plans' => [[
        'id' => 42, 'name' => 'Starter', 'description' => 'A sample hosting subscription.',
        'price' => '999.00', 'duration_value' => 1, 'duration_unit' => 'year',
        'feature_list' => ['Monthly backups', 'Email support'],
    ]],
    'taxNote' => 'Prices include GST.',
]);
check('hosting plans have a dedicated search-focused page with current price and checkout link', str_contains($webHostingHtml, 'Affordable web hosting plans in India.') && str_contains($webHostingHtml, 'Starter') && str_contains($webHostingHtml, '₹999.00') && str_contains($webHostingHtml, 'Monthly backups') && str_contains($webHostingHtml, '/checkout/42'), true);
$aboutHtml = App\Core\View::capture('store/about', ['aboutDetails' => ['businessName' => 'Paper Mug Lab', 'businessAddress' => 'Pune, Maharashtra', 'supportEmail' => 'info@example.com', 'supportPhone' => '+91 1234567890']]);
check('about page shows verifiable product, business contact, and configured address', str_contains($aboutHtml, 'ABOUT PAPER MUG LAB') && str_contains($aboutHtml, 'SupSub') && str_contains($aboutHtml, 'Pune, Maharashtra') && str_contains($aboutHtml, 'info@example.com'), true);
check('descriptive service URLs replace old labels and discuss.php redirects cleanly',
    str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/ai-development', [HomeController::class, 'aiStop']")
        && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/website-deployment', [HomeController::class, 'goLive']")
        && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/website-maintenance-support', [HomeController::class, 'fixSupport']")
        && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/lets-discuss.php', [HomeController::class, 'legacyDiscuss']")
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'http_response_code(301)')
        && str_contains(file_get_contents(BASE_PATH . '/.htaccess'), 'https://papermuglab.com%{REQUEST_URI}'), true);
$aiStopHtml = App\Core\View::capture('store/ai-stop');
check('AI Stop what-we-do section uses the refreshed feature-led service layout', str_contains($aiStopHtml, 'WHAT WE DO / AI ENGINEERING') && str_contains($aiStopHtml, 'From first prompt') && str_contains($aiStopHtml, 'ai-stop-service-featured') && str_contains($aiStopHtml, 'Fix Broken AI Applications') && str_contains($aiStopHtml, 'AI Technical Support') && str_contains($aiStopHtml, 'Have a different AI problem?') && str_contains($aiStopHtml, 'ai-stop-service-contact-action'), true);
check('AI Stop service layout stacks cleanly at mobile breakpoints', str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.ai-stop-service-featured { grid-row: auto; grid-template-columns: 1fr;') && str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.ai-stop-service-contact { grid-column: auto; }'), true);
$fixSupportHtml = App\Core\View::capture('store/fix-support');
check('Fix Support approach renders its process steps', str_contains($fixSupportHtml, 'aria-labelledby="fix-support-approach-title"') && str_contains($fixSupportHtml, 'Find the problem.') && str_contains($fixSupportHtml, 'Diagnose') && str_contains($fixSupportHtml, 'Validate') && str_contains($fixSupportHtml, 'Support'), true);
$designHtml = App\Core\View::capture('store/design');
check('design capabilities use new layout, retain requested disciplines, and omit arrow icons', substr_count($designHtml, 'class="design-capability"') === 7 && str_contains($designHtml, 'design-capabilities-heading') && str_contains($designHtml, 'Graphics Design') && str_contains($designHtml, 'Web &amp; Application Design') && str_contains($designHtml, 'CAD &amp; CATIA') && str_contains($designHtml, 'Mechanical Design') && str_contains($designHtml, 'Civil &amp; Structural Design') && str_contains($designHtml, 'Automotive Design') && str_contains($designHtml, 'Industrial &amp; Manufacturing Design') && str_contains($designHtml, '/lets-discuss') && !str_contains($designHtml, '&nearr;') && !str_contains($designHtml, 'design-capability-arrow'), true);
$homeHeroHtml = App\Core\View::capture('store/marketing-home', ['plans' => [], 'taxNote' => null]);
$homeHeroMarkup = strstr($homeHeroHtml, '</section>', true);
$renderStarterHero = static fn (array $activePlans): string => App\Core\View::capture('store/marketing-home', [
    'hasStarterOffer' => \App\Services\HostingLandingPages::starterOffer($activePlans) !== [],
]);
$starterHeroPrice = static fn (string $markup): bool =>
    str_contains($markup, '₹500/year.') && str_contains($markup, '>₹500</text>') && str_contains($markup, '>PER YEAR</text>');
$yearlyStarterHero = $renderStarterHero([$starter]);
$twelveMonthStarterHero = $renderStarterHero([array_replace($starter, ['duration_unit' => 'month', 'duration_value' => 12])]);
check('homepage advertises the ₹500 starter offer for both annual billing formats', $starterHeroPrice($yearlyStarterHero) && $starterHeroPrice($twelveMonthStarterHero), true);
$unavailableStarterHero = $renderStarterHero([array_replace($starter, ['price' => '599.00'])]);
check('homepage hides the starter price in the heading and art when the offer is unavailable',
    !str_contains($unavailableStarterHero, '₹500') && !str_contains($unavailableStarterHero, '>PER YEAR</text>')
        && str_contains($unavailableStarterHero, 'Start small.') && !str_contains($homeHeroHtml, '₹500'), true);
$starterLink = 'href="' . e(url('/web-hosting/starter-hosting')) . '">View Starter Hosting</a>';
check('homepage starter CTA links to its offer page without changing the general hosting CTA',
    str_contains($yearlyStarterHero, $starterLink) && str_contains($unavailableStarterHero, $starterLink)
        && str_contains($yearlyStarterHero, 'href="' . e(url('/web-hosting')) . '">Explore Hosting</a>'), true);
check('homepage hero fills the viewport with creative boxed content and no horizontal overflow', $homeHeroMarkup !== false && !str_contains($homeHeroMarkup, '&nearr;') && str_contains($homeHeroMarkup, 'Let’s Talk') && str_contains($homeHeroMarkup, 'marketing-hero-box') && str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.marketing-hero-box::before') && str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.site-theme.site-home { overflow-x: hidden; overflow-x: clip; }'), true);
$viewFiles = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(BASE_PATH . '/app/Views', FilesystemIterator::SKIP_DOTS));
$diagonalArrowFound = false;
foreach ($viewFiles as $viewFile) {
    if (!$viewFile->isFile()) { continue; }
    $viewSource = file_get_contents($viewFile->getPathname());
    if (str_contains($viewSource, '↗') || str_contains($viewSource, '&nearr;') || str_contains($viewSource, '&#8599;') || str_contains($viewSource, '&#x2197;')) {
        $diagonalArrowFound = true;
        break;
    }
}
check('all page templates omit the up-right arrow icon', !$diagonalArrowFound, true);
$workHtml = App\Core\View::capture('store/work');
$laundryPosition = strpos($workHtml, 'work-project-laundrypro');
$supsubPosition = strpos($workHtml, 'work-project-supsub');
$parkingPosition = strpos($workHtml, 'work-project-parking');
check('work page highlights LaundryPro first and preserves SupSub', $laundryPosition !== false && $supsubPosition !== false && $parkingPosition !== false && $laundryPosition < $supsubPosition && $supsubPosition < $parkingPosition && substr_count($workHtml, 'Latest product built') === 1 && str_contains($workHtml, '01 / 05') && str_contains($workHtml, '05 / 05') && str_contains($workHtml, 'manual UPI payment verification') && str_contains($workHtml, 'Plans &amp; customers') && str_contains($workHtml, 'Invoices &amp; renewals'), true);
ob_start();
(new H())->clients();
$worksHtml = (string) ob_get_clean();
$clientLogoAssets = glob(BASE_PATH . '/public/assets/logos/*') ?: [];
$allClientLogosRendered = count($clientLogoAssets) > 0;
foreach ($clientLogoAssets as $clientLogoAsset) {
    $allClientLogosRendered = $allClientLogosRendered && str_contains($worksHtml, 'src="https://localhost/pml-website/assets/logos/' . basename($clientLogoAsset) . '"');
}
check('clients page renders each client logo and links to selected work', $allClientLogosRendered && str_contains($worksHtml, 'CLIENTS WE\'VE WORKED WITH') && str_contains($worksHtml, 'alt="Greenwave Food Ingredients"') && str_contains($worksHtml, 'href="https://localhost/pml-website/work"'), true);
check('digital partner section lists the three supplied companies as safe external links', str_contains($worksHtml, '<h2 id="digital-partners-title">Digital Parther</h2>') && str_contains($worksHtml, 'href="https://skephicdesigns.com" target="_blank" rel="noopener noreferrer"') && str_contains($worksHtml, 'skephicdesigns.com') && str_contains($worksHtml, 'raydhara.in') && str_contains($worksHtml, 'zearchdigital.com'), true);
$saasHtml = App\Core\View::capture('store/saas');
check('SAAS page presents SaaS product development services', str_contains($saasHtml, 'saas-hero') && str_contains($saasHtml, 'SaaS MVP Development') && str_contains($saasHtml, 'Billing &amp; Subscriptions') && str_contains($saasHtml, '/lets-discuss'), true);
$mobilityHtml = App\Core\View::capture('store/mobility');
check('Mobility page presents transportation development services', str_contains($mobilityHtml, 'mobility-hero') && str_contains($mobilityHtml, 'Ride Booking Apps') && str_contains($mobilityHtml, 'Fleet Management') && str_contains($mobilityHtml, '/lets-discuss'), true);
$communicationHtml = App\Core\View::capture('store/business-communication');
check('Business communication page presents collaboration development services', str_contains($communicationHtml, 'communication-hero') && str_contains($communicationHtml, 'Team Messaging') && str_contains($communicationHtml, 'Video Meetings') && str_contains($communicationHtml, '/lets-discuss'), true);
$crmHtml = App\Core\View::capture('store/crm');
check('CRM page presents customer relationship development services', str_contains($crmHtml, 'crm-hero') && str_contains($crmHtml, 'Lead Management') && str_contains($crmHtml, 'Sales Pipeline') && str_contains($crmHtml, '/lets-discuss'), true);
$ecommerceHtml = App\Core\View::capture('store/ecommerce');
check('eCommerce page presents store development services', str_contains($ecommerceHtml, 'ecommerce-hero') && str_contains($ecommerceHtml, 'Custom Storefronts') && str_contains($ecommerceHtml, 'Payment Integration') && str_contains($ecommerceHtml, '/lets-discuss'), true);
$blogsHtml = App\Core\View::capture('store/blogs');
check('Blogs page presents publishing platform development services', str_contains($blogsHtml, 'blogs-hero') && str_contains($blogsHtml, 'Custom Publishing Platform') && str_contains($blogsHtml, 'Editorial Workflow') && str_contains($blogsHtml, '/lets-discuss'), true);
$partnerHtml = App\Core\View::capture('store/partner');
check('Partner page renders a partnership enquiry form', str_contains($partnerHtml, 'partner-form') === false && str_contains($partnerHtml, 'Submit Partnership Enquiry') && str_contains($partnerHtml, 'name="partner_type"') && str_contains($partnerHtml, 'name="proposal"') && str_contains($partnerHtml, 'action="https://localhost/pml-website/partner"'), true);
$mainLayoutHtml = App\Core\View::capture('layouts/main', ['title' => 'Test', 'content' => '']);
$primaryNavStart = strpos($mainLayoutHtml, '<ul class="navbar-nav ms-auto site-primary-nav site-header-menu">');
$primaryNavHtml = $primaryNavStart === false ? '' : substr($mainLayoutHtml, $primaryNavStart);
check('main navigation uses the supplied logo and requested dropdown labels', str_contains($mainLayoutHtml, 'pml-logo.svg') && str_contains($primaryNavHtml, 'What we do') && str_contains($primaryNavHtml, 'Industries we serve') && str_contains($primaryNavHtml, 'About us') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/design"') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/saas"') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/mobility"') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/business-communication"') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/crm"') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/ecommerce"') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/blogs"') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/partner"') && str_contains($primaryNavHtml, '>SAAS</span>') && str_contains($primaryNavHtml, '>Mobility</span>') && str_contains($primaryNavHtml, '>Business Communication</span>') && str_contains($primaryNavHtml, '>CRM</span>') && str_contains($primaryNavHtml, '>eCommerce</span>') && str_contains($primaryNavHtml, '>Blogs</span>') && str_contains($primaryNavHtml, '>Partner</span>') && str_contains($primaryNavHtml, '>Design</span>') && str_contains($primaryNavHtml, '>Support</span>') && str_contains($primaryNavHtml, 'site-submenu-icon') && str_contains($mainLayoutHtml, 'site-home'), true);
check('header links Clients and Products to their respective pages', str_contains($primaryNavHtml, 'href="https://localhost/pml-website/clients">Clients</a>') && str_contains($primaryNavHtml, 'href="https://localhost/pml-website/work">Products</a>') && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/clients', [HomeController::class, 'clients']") && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/works', [HomeController::class, 'legacyWorks']"), true);
check('header Packages link opens the web hosting plans page', str_contains($primaryNavHtml, 'href="https://localhost/pml-website/web-hosting">Packages</a>'), true);
check('main navigation is collapsed behind a mobile toggle until opened', str_contains($mainLayoutHtml, 'data-bs-target="#site-primary-nav"') && str_contains($mainLayoutHtml, 'class="collapse navbar-collapse" id="site-primary-nav"') && str_contains($mainLayoutHtml, 'aria-expanded="false" aria-label="Toggle navigation"'), true);
$mainLayoutSource = file_get_contents(BASE_PATH . '/app/Views/layouts/main.php');
check('signed-in header uses a profile dropdown with account and CSRF-protected logout', str_contains($mainLayoutSource, 'site-profile-toggle') && str_contains($mainLayoutSource, 'My account') && str_contains($mainLayoutSource, "url('/logout')") && str_contains($mainLayoutSource, 'csrf_field()'), true);
check('main layout includes PNG Open Graph and large-image Twitter metadata', str_contains($mainLayoutHtml, '<meta property="og:type" content="website">') && str_contains($mainLayoutHtml, '<meta property="og:title" content="Test | Paper Mug Lab">') && str_contains($mainLayoutHtml, '<meta property="og:url" content="https://localhost/pml-website/">') && str_contains($mainLayoutHtml, '<meta property="og:image" content="https://localhost/pml-website/assets/pml-social.png">') && str_contains($mainLayoutHtml, '<meta property="og:image:width" content="1200">') && str_contains($mainLayoutHtml, '<meta name="twitter:card" content="summary_large_image">'), true);
$socialImageInfo = getimagesize(BASE_PATH . '/public/assets/pml-social.png');
check('social preview is a 1200 by 630 PNG', is_array($socialImageInfo) && $socialImageInfo[0] === 1200 && $socialImageInfo[1] === 630 && $socialImageInfo['mime'] === 'image/png', true);
check('public page layout emits canonical, crawl directives, and organization website schema', str_contains($mainLayoutHtml, '<link rel="canonical" href="https://localhost/pml-website/">') && str_contains($mainLayoutHtml, '<meta name="robots" content="index, follow">') && str_contains($mainLayoutHtml, '"@type":"Organization"') && str_contains($mainLayoutHtml, '"@type":"WebSite"') && str_contains($mainLayoutHtml, '"@type":"WebPage"'), true);
$hostingLayoutHtml = App\Core\View::capture('layouts/main', ['title' => 'Affordable Web Hosting Plans in India', 'content' => '', 'serviceSchema' => ['name' => 'Web hosting in India', 'serviceType' => 'Web hosting', 'offers' => [['@type' => 'Offer', 'name' => 'Starter', 'price' => '199.00', 'priceCurrency' => 'INR']] ]]);
$hostingSchema = [];
if (preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $hostingLayoutHtml, $schemaMatch)) {
    $hostingSchema = json_decode($schemaMatch[1], true) ?: [];
}
$hostingSchemaTypes = array_column($hostingSchema['@graph'] ?? [], '@type');
$hostingServices = array_values(array_filter($hostingSchema['@graph'] ?? [], static fn(array $node): bool => ($node['@type'] ?? '') === 'Service'));
$hostingService = $hostingServices[0] ?? [];
$hostingOffer = $hostingService['offers'][0] ?? [];
check('service and hosting offer structured data are valid and priced in INR', in_array('Service', $hostingSchemaTypes, true) && ($hostingOffer['@type'] ?? '') === 'Offer' && ($hostingOffer['priceCurrency'] ?? '') === 'INR' && ($hostingOffer['price'] ?? '') === '199.00', true);
$originalRequestUri = $_SERVER['REQUEST_URI'] ?? null;
$_SERVER['REQUEST_URI'] = '/pml-website/account/profile';
$privateLayoutHtml = App\Core\View::capture('layouts/main', ['title' => 'Profile', 'content' => '']);
if ($originalRequestUri === null) { unset($_SERVER['REQUEST_URI']); } else { $_SERVER['REQUEST_URI'] = $originalRequestUri; }
check('account pages are marked noindex and nofollow', str_contains($privateLayoutHtml, '<meta name="robots" content="noindex, nofollow">'), true);
$_SERVER['REQUEST_URI'] = '/pml-website/insights/example-article';
$articleLayoutHtml = App\Core\View::capture('layouts/main', ['title' => 'Example', 'content' => '', 'ogType' => 'article']);
if ($originalRequestUri === null) { unset($_SERVER['REQUEST_URI']); } else { $_SERVER['REQUEST_URI'] = $originalRequestUri; }
check('insight pages can use article Open Graph and structured metadata', str_contains($articleLayoutHtml, '<meta property="og:type" content="article">') && str_contains($articleLayoutHtml, '<link rel="canonical" href="https://localhost/pml-website/insights/example-article">') && str_contains($articleLayoutHtml, '"@type":"Article"'), true);
check('crawler endpoints are registered and sitemap includes dynamic insight URLs', str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/robots.txt'") && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/sitemap.xml'") && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), "'/insights/' . rawurlencode(\$article['slug'])"), true);
$cookieConsentPartial = App\Core\View::capture('partials/cookie-consent');
$adminLayoutHtml = App\Core\View::capture('layouts/admin', ['title' => 'Admin test', 'content' => '']);
check('cookie consent is present across public and admin layouts and links to the policy', str_contains($mainLayoutHtml, 'data-cookie-consent') && str_contains($adminLayoutHtml, 'data-cookie-consent') && str_contains($mainLayoutHtml, '/cookie-policy') && str_contains($adminLayoutHtml, '/cookie-policy') && str_contains($cookieConsentPartial, 'Accept all') && str_contains($cookieConsentPartial, '>Cancel</button>'), true);
$publicStyles = file_get_contents(BASE_PATH . '/public/assets/app.css');
check('cookie policy banner link color overrides theme links and stylesheet cache is refreshed', str_contains($publicStyles, '.site-theme .cookie-consent a:not(.btn):not(.nav-link):not(.navbar-brand)') && str_contains($mainLayoutHtml, 'app.css?v=20261209-shared-faq') && str_contains($adminLayoutHtml, 'app.css?v=20261114-issue-report'), true);
check('mobile header dropdowns use plus and minus indicators based on expanded state', str_contains($publicStyles, '@media (max-width: 767.98px)') && str_contains($publicStyles, '.site-header-menu .dropdown-toggle::after') && str_contains($publicStyles, 'content: "+";') && str_contains($publicStyles, '.dropdown-toggle[aria-expanded="true"]::after') && str_contains($publicStyles, 'content: "−";'), true);
check('Bricolage Grotesque is loaded for customer and admin dashboards only',
    str_contains(file_get_contents(BASE_PATH . '/app/Views/layouts/main.php'), "family=Bricolage+Grotesque")
        && str_contains(file_get_contents(BASE_PATH . '/app/Views/layouts/main.php'), 'customer-dashboard-theme')
        && str_contains(file_get_contents(BASE_PATH . '/app/Views/layouts/admin.php'), "family=Bricolage+Grotesque")
        && str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.admin-theme,.admin-theme h1')
        && str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.customer-dashboard-theme'), true);
check('cookie policy explains consent, essential cookies, reCAPTCHA, and analytics retention', str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'sms_session') && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'Google reCAPTCHA v2') && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), '24 hours') && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), '_ga_*') && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'withdraw') && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/cookie-policy'"), true);
check('analytics uses tab-scoped consent and a 24-hour deadline', str_contains(file_get_contents(BASE_PATH . '/public/assets/cookie-consent.js'), '24 * 60 * 60 * 1000') && str_contains(file_get_contents(BASE_PATH . '/public/assets/cookie-consent.js'), 'sessionStorage.getItem(key)') && str_contains(file_get_contents(BASE_PATH . '/public/assets/cookie-consent.js'), 'cookie_expires:0') && str_contains(file_get_contents(BASE_PATH . '/public/assets/cookie-consent.js'), 'location.origin+location.pathname') && !str_contains($mainLayoutHtml, 'googletagmanager.com/gtag/js'), true);
check('Google Analytics loads only after acceptance with a valid configured measurement ID', str_contains(file_get_contents(BASE_PATH . '/app/Views/layouts/main.php'), "preg_match('/^G-[A-Z0-9]+$/i'") && str_contains(file_get_contents(BASE_PATH . '/config/app.php'), "Env::get('GA_MEASUREMENT_ID', '')") && str_contains(file_get_contents(BASE_PATH . '/.env.example'), 'GA_MEASUREMENT_ID_PRODUCTION=') && str_contains($cookieConsentPartial, 'data-ga-id=') && !str_contains($mainLayoutHtml, 'googletagmanager.com/gtag/js'), true);
$originalAnalyticsConsent = $_COOKIE['pml_cookie_consent'] ?? null;
$_COOKIE['pml_cookie_consent'] = 'accepted-v1';
$acceptedAnalyticsHtml = App\Core\View::capture('layouts/main', ['title' => 'Analytics accepted', 'content' => '']);
if ($originalAnalyticsConsent === null) { unset($_COOKIE['pml_cookie_consent']); } else { $_COOKIE['pml_cookie_consent'] = $originalAnalyticsConsent; }
$analyticsScriptPosition = strpos($acceptedAnalyticsHtml, 'googletagmanager.com/gtag/js?id=G-1L6296CN7E');
$analyticsHeadEndPosition = strpos($acceptedAnalyticsHtml, '</head>');
check('legacy cookie cannot authorize server-side GA4 or GTM loading', $analyticsScriptPosition === false && !str_contains($acceptedAnalyticsHtml, 'googletagmanager.com/gtm.js') && str_contains($cookieConsentPartial, 'data-gtm-id='), true);
check('admin layout does not load analytics without consent', !str_contains($adminLayoutHtml, 'googletagmanager.com/gtag/js'), true);
$homeCtaHtml = App\Core\View::capture('store/marketing-home', ['plans' => [], 'taxNote' => null]);
$pageCtaHtml = App\Core\View::capture('store/page', ['page' => ['title' => 'Test', 'eyebrow' => 'Test', 'heading' => 'Build', 'highlight' => 'better.', 'intro' => 'Test intro', 'sections' => [], 'cards' => [], 'note' => null]]);
$aiCtaHtml = App\Core\View::capture('store/ai-stop');
$goLiveCtaHtml = App\Core\View::capture('store/go-live', ['plans' => [], 'taxNote' => null]);
$fixCtaHtml = App\Core\View::capture('store/fix-support');
$insightsCtaHtml = App\Core\View::capture('store/insights', ['featured' => $featured, 'groups' => []]);
check('public page calls to action share the unified closing-section design hooks', str_contains($homeCtaHtml, 'class="marketing-closing"') && str_contains($pageCtaHtml, 'public-page-closing') && str_contains($aiCtaHtml, 'ai-stop-closing') && str_contains($goLiveCtaHtml, 'go-live-closing') && str_contains($fixCtaHtml, 'fix-support-closing') && str_contains($workHtml, 'work-closing') && str_contains($insightsCtaHtml, 'insights-closing') && str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), ':is(.marketing-closing,.ai-stop-closing,.go-live-closing,.fix-support-closing,.work-closing,.insights-closing)'), true);
$legalHtml = App\Core\View::capture('store/legal', [
    'policy' => [
        'title' => 'Privacy Policy',
        'intro' => 'How information is handled.',
        'sections' => [['title' => 'Information', 'body' => 'Information details.']],
    ],
    'legalDetails' => [
        'businessName' => 'Paper Mug & Lab',
        'businessAddress' => 'Pune, Maharashtra',
        'supportEmail' => 'support@example.com',
        'supportPhone' => '',
        'supportHours' => '',
        'grievanceOfficer' => 'Atul Bhalerao',
        'grievanceEmail' => 'atul@papermuglab.com',
        'updatedAt' => '14 November 2026',
    ],
]);
check('legal policy template renders its title, sections, and support link', str_contains($legalHtml, 'Privacy Policy') && str_contains($legalHtml, 'Information details.') && str_contains($legalHtml, '/support'), true);
check('legal policy contact card shows configured business and grievance details safely', str_contains($legalHtml, 'legal-contact-card') && str_contains($legalHtml, 'legal-grievance-panel') && str_contains($legalHtml, 'Paper Mug &amp; Lab') && str_contains($legalHtml, 'Pune, Maharashtra') && str_contains($legalHtml, 'Atul Bhalerao') && str_contains($legalHtml, 'mailto:atul@papermuglab.com') && str_contains($legalHtml, 'Last updated: 14 November 2026'), true);
check('legal contact links override global theme colors for readable business and grievance links',
    str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.site-theme .legal-contact-details a:not(.btn):not(.nav-link):not(.navbar-brand)')
        && str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.site-theme .legal-grievance-panel a:not(.btn):not(.nav-link):not(.navbar-brand) { color: var(--brand-sun)')
        && str_contains(file_get_contents(BASE_PATH . '/public/assets/app.css'), '.site-theme .legal-grievance-panel a:not(.btn):not(.nav-link):not(.navbar-brand):hover'), true);
check('legal policy copy reflects cancellation, refunds, Indian law, data handling, and cookie consent',
    str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'within five working days after approval')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'access generally continues through the period already paid for')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'courts at Pune, Maharashtra')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'Cashfree processes payments')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'Google Analytics loads only after you select Accept all'), true);
$footerHtml = App\Core\View::capture('layouts/main', ['title' => 'Test', 'content' => '']);
$reportIssueHtml = App\Core\View::capture('store/report-issue');
check('issue report page renders required contact, description, and multi-image upload fields', str_contains($reportIssueHtml, 'name="name"') && str_contains($reportIssueHtml, 'name="email"') && str_contains($reportIssueHtml, 'name="phone"') && str_contains($reportIssueHtml, 'name="details"') && str_contains($reportIssueHtml, 'name="images[]"') && str_contains($reportIssueHtml, 'multiple required') && str_contains($reportIssueHtml, '1–5 JPEG, PNG, GIF, or WebP images'), true);
check('issue report route, footer link, sitemap entry, mail recipient, and temporary image handling are wired',
    str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/report-issue', [HomeController::class, 'reportIssue']")
        && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/report-issue', [HomeController::class, 'submitIssueReport']")
        && str_contains($footerHtml, 'href="https://localhost/pml-website/report-issue">Report an issue</a>')
        && str_contains($sitemapOutput, '/report-issue</loc>')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), "'info@papermuglab.com'")
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), "'php_mail'")
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'plainTextBody: $plainTextBody')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), "'Email: ' . \$data['email']")
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), '"Issue description:\\n"')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'replyTo: $data[\'email\']')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'move_uploaded_file')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'removeIssueReportAttachments($attachments)'), true);
check('privacy policy discloses report contact details and temporary image handling', str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'issue-report details you submit') && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/HomeController.php'), 'removed from temporary storage after the send attempt'), true);
check('creative footer preserves company, support and legal links and adds hosting navigation',
    str_contains($footerHtml, 'href="https://localhost/pml-website/about">About</a>')
        && str_contains($footerHtml, 'href="https://localhost/pml-website/insights">Insights</a>')
        && str_contains($footerHtml, '>Web Hosting</a>')
        && !str_contains($footerHtml, 'class="pml-footer-cta"')
        && !str_contains($footerHtml, 'Your next big idea')
        && str_contains($footerHtml, 'https://www.instagram.com/papermug.lab/')
        && str_contains($footerHtml, 'https://x.com/papermuglab')
        && str_contains($footerHtml, 'https://www.linkedin.com/in/leo-ashton-443561372/')
        && str_contains($footerHtml, 'pml-footer-wordmark')
        && str_contains($footerHtml, 'data-cookie-settings')
        && str_contains($footerHtml, 'href="https://localhost/pml-website/lets-discuss"')
        && str_contains($footerHtml, '/cookie-policy')
        && str_contains($footerHtml, '/report-issue')
        && str_contains($footerHtml, '/terms-and-conditions')
        && str_contains($footerHtml, '/refund-policy')
        && str_contains($footerHtml, '/privacy-policy'), true);
$checkoutData = [
    'plan' => ['name' => 'Hosting', 'description' => '', 'price' => '1000.00', 'duration_value' => 1, 'duration_unit' => 'month', 'id' => 1],
    'sub' => null,
    'user' => ['id' => 4, 'name' => 'Test User', 'email' => 'user@example.com', 'phone' => '9876543210', 'address' => '', 'state_code' => null, 'gst_no' => null],
    'checkoutBilling' => [],
    'tax' => null,
    'states' => [],
    'gateways' => [],
    'problem' => null,
    'placeState' => null,
    'payUrl' => '/checkout/1/pay',
    'returnTo' => '/checkout/1',
    'newEnd' => null,
];
$checkoutHtml = App\Core\View::capture('checkout/summary', $checkoutData);
check('checkout form asks for domain, address, contact number, and email', preg_match('/name="domain_name"[^>]*required/', $checkoutHtml) === 1 && preg_match('/name="address"[^>]*required/', $checkoutHtml) === 1 && preg_match('/name="contact_no"[^>]*required/', $checkoutHtml) === 1 && preg_match('/name="email"[^>]*required/', $checkoutHtml) === 1, true);
$couponCheckoutHtml = App\Core\View::capture('checkout/summary', array_merge($checkoutData, [
    'coupon' => ['code' => 'WELCOME10'],
    'discount' => '100.00',
    'couponProblem' => null,
    'tax' => T::calculate('900.00', 18, 'exclusive', true, '27', '27'),
    'placeState' => ['name' => 'Maharashtra'],
]));
check('checkout displays applied coupon and discounted total', str_contains($couponCheckoutHtml, 'WELCOME10') && str_contains($couponCheckoutHtml, '₹100.00') && str_contains($couponCheckoutHtml, '₹1,062.00'), true);
$paymentFailedHtml = App\Core\View::capture('checkout/failed');
check('payment callback failures reach a result page even without the cross-site session cookie', str_contains($paymentFailedHtml, 'Payment not completed') && str_contains($paymentFailedHtml, 'We could not confirm this payment') && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/CheckoutController.php'), "\$this->clientRedirect('/payment/failed')") && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/CheckoutController.php'), "'&failed=1'") && str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/payment/failed'"), true);
$couponAdminHtml = App\Core\View::capture('admin/coupons', ['coupons' => [['id' => 1, 'code' => 'WELCOME10', 'discount_type' => 'percentage', 'discount_value' => '10.00', 'status' => 'active']]]);
check('admin coupon page shows create, status, and delete controls', str_contains($couponAdminHtml, 'Create coupon') && str_contains($couponAdminHtml, 'WELCOME10') && str_contains($couponAdminHtml, 'Deactivate') && str_contains($couponAdminHtml, '/admin/coupons/1/delete') && str_contains($couponAdminHtml, 'Delete this coupon permanently'), true);
$orderDetailsData = [
    'order' => [
        'order_no' => 'ORD-TEST-1', 'status' => 'paid', 'created_at' => '2026-11-11 10:00:00',
        'invoice_id' => 7, 'invoice_no' => 'INV-TEST-1', 'plan_name' => 'Hosting Plan', 'type' => 'purchase',
        'gateway' => 'cashfree', 'gateway_order_id' => 'gateway-1', 'subscription_id' => 8,
        'user_name' => 'Example Customer', 'user_email' => 'account@example.com', 'user_phone' => '9876543210',
        'coupon_code' => 'WELCOME10', 'discount_amount' => '100.00', 'place_of_supply' => '27',
        'subtotal' => '900.00', 'cgst_rate' => '9.00', 'cgst_amount' => '81.00',
        'sgst_rate' => '9.00', 'sgst_amount' => '81.00', 'igst_rate' => '0.00', 'igst_amount' => '0.00',
        'gst_type' => 'cgst_sgst', 'tax_amount' => '162.00', 'amount' => '1062.00',
    ],
    'snapshot' => ['original_price' => '1000.00'],
    'customer' => ['domain_name' => 'example.com', 'email' => 'billing@example.com', 'phone' => '+919876543210', 'address' => '1 Example Road', 'state_name' => 'Maharashtra', 'gst_no' => null],
    'payments' => [['created_at' => '2026-11-11 10:00:00', 'gateway' => 'cashfree', 'gateway_txn_id' => 'payment-1', 'amount' => '1180.00', 'status' => 'success']],
];
$orderDetailsHtml = App\Core\View::capture('admin/order-details', $orderDetailsData);
check('admin order details show customer, coupon, invoice, and payment', str_contains($orderDetailsHtml, 'ORD-TEST-1') && str_contains($orderDetailsHtml, 'example.com') && str_contains($orderDetailsHtml, 'WELCOME10') && str_contains($orderDetailsHtml, 'INV-TEST-1') && str_contains($orderDetailsHtml, 'payment-1'), true);
$pendingOrderData = $orderDetailsData;
$pendingOrderData['order']['status'] = 'pending';
$pendingOrderHtml = App\Core\View::capture('admin/order-details', $pendingOrderData);
check('order details show all admin status changes and clarify transition side effects', str_contains($pendingOrderHtml, 'value="pending"') && str_contains($pendingOrderHtml, 'value="on_hold"') && str_contains($pendingOrderHtml, 'value="cancelled"') && str_contains($pendingOrderHtml, 'value="paid"') && str_contains($pendingOrderHtml, 'value="refunded"') && str_contains($pendingOrderHtml, 'recollected'), true);
check('admin order status changes are audited and available from any current state', str_contains(file_get_contents(BASE_PATH . '/app/routes.php'), "'/admin/orders/{orderNo}/status'") && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/Admin/OrderController.php'), "\$status === 'refunded'") && str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), 'function setAdminOrderStatus') && str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), "'admin_manual_confirmation'") && str_contains(file_get_contents(BASE_PATH . '/database/migrations/20261113_add_manual_payment_gateway.sql'), "'manual'"), true);
$paidOrderHtml = App\Core\View::capture('admin/order-details', $orderDetailsData);
check('paid order exposes refund status with provider reference and prior-processing warning', str_contains($paidOrderHtml, 'value="refunded"') && str_contains($paidOrderHtml, 'name="refund_reference"') && str_contains($paidOrderHtml, 'Issue refunds in the payment provider before recording Refunded'), true);
check('refunds email the customer, cancel subscription access immediately, and retain payment history',
    str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), 'NotificationService::refundRecorded($orderId)')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/NotificationService.php'), "'refund:order' . \$orderId")
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), "status='refunded'")
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), "status='cancelled'")
        && str_contains(file_get_contents(BASE_PATH . '/database/migrations/20261113_add_refund_status.sql'), "'refunded'"), true);
check('refunded orders are canceled only after 12 hours by the scheduled cron job',
    str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), 'function cancelMaturedRefundOrders')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), 'INTERVAL 12 HOUR')
        && str_contains(file_get_contents(BASE_PATH . '/cron/cancel_refunded_orders.php'), 'cancelMaturedRefundOrders')
        && str_contains(file_get_contents(BASE_PATH . '/README.md'), 'cancel_refunded_orders.php')
        && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/CheckoutController.php'), '$hasRefund'), true);
check('order status transitions without a specialized notice email the customer',
    str_contains(file_get_contents(BASE_PATH . '/app/Services/NotificationService.php'), 'function orderStatusChanged')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/PaymentService.php'), 'NotificationService::orderStatusChanged($orderId')
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/SubscriptionService.php'), "NotificationService::orderStatusChanged((int) \$order['id']")
        && str_contains(file_get_contents(BASE_PATH . '/app/Services/NotificationService.php'), "'order_status'"), true);
check('admin dashboard counts refunds recorded in the current calendar month', str_contains(file_get_contents(BASE_PATH . '/app/Controllers/Admin/DashboardController.php'), "'refundsThisMonth' => \$refundsThisMonth") && str_contains(file_get_contents(BASE_PATH . '/app/Controllers/Admin/DashboardController.php'), "refunded_at >= ? AND refunded_at < ?") && str_contains(file_get_contents(BASE_PATH . '/app/Views/admin/dashboard.php'), 'Refunds this month'), true);
$invoiceHtml = App\Core\View::capture('invoice/document', [
    'inv' => [
        'gst_type' => 'cgst_sgst', 'invoice_no' => 'INV-TEST-1', 'issued_at' => '2026-11-11',
        'payment_ref' => 'payment-1', 'business_name' => 'Example Ltd', 'business_address' => '1 Example Road',
        'business_gst_no' => null, 'customer_name' => 'Example Customer', 'customer_address' => '1 Example Road',
        'customer_gst_no' => null, 'place_of_supply' => '27', 'sac_code' => '998431', 'plan_name' => 'Hosting',
        'subtotal' => '900.00', 'cgst_rate' => '9.00', 'cgst_amount' => '81.00', 'sgst_rate' => '9.00',
        'sgst_amount' => '81.00', 'igst_rate' => '0.00', 'igst_amount' => '0.00', 'tax_amount' => '162.00', 'total' => '1062.00',
    ],
    'placeName' => 'Maharashtra', 'sgstLabel' => 'SGST', 'logo' => null, 'bizStateName' => null,
    'customerDetails' => [], 'coupon' => ['code' => 'WELCOME10', 'discount_amount' => '100.00'], 'originalPrice' => '1000.00',
]);
check('invoice shows original plan price and coupon deduction', str_contains($invoiceHtml, 'Coupon (WELCOME10)') && str_contains($invoiceHtml, '-Rs. 100.00'), true);
$ordersHtml = App\Core\View::capture('admin/orders', [
    'f' => ['status' => '', 'plan_id' => '', 'from' => '', 'to' => ''],
    'plans' => [],
    'orders' => [[
        'order_no' => 'ORD-TEST-1', 'snapshot' => '{"customer":{"domain_name":"example.com"}}',
        'created_at' => '2026-11-11 10:00:00', 'user_name' => 'Example Customer', 'user_email' => 'account@example.com',
        'plan_name' => 'Hosting Plan', 'type' => 'purchase', 'subtotal' => '1000.00', 'tax_amount' => '180.00',
        'amount' => '1180.00', 'status' => 'paid',
    ]],
    'pg' => new App\Core\Paginator(1, 1, 20),
]);
check('admin orders link to the order-details page', str_contains($ordersHtml, '/admin/orders/ORD-TEST-1') && str_contains($ordersHtml, 'View details'), true);

echo "\n$pass passed, $fail failed\n";
exit($fail ? 1 : 0);
