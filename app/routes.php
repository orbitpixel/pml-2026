<?php
declare(strict_types=1);

use App\Controllers\{AccountController, AuthController, CheckoutController, HomeController, SparkTrialController, SocialAuthController};
use App\Controllers\Admin\{CouponController, CustomerController, DashboardController, OrderController, PlanController, ReportController, SettingsController};

/** @var App\Core\Router $r */

// Public
$r->get('/tools', [HomeController::class, 'tools']);
$r->get('/tools/{slug}', [HomeController::class, 'tool']);
$r->post('/tools/ssl-checker', [HomeController::class, 'toolCertificate']);
$r->get('/', [HomeController::class, 'index']);
$r->get('/robots.txt', [HomeController::class, 'robots']);
$r->get('/sitemap.xml', [HomeController::class, 'sitemap']);
$r->get('/plans', [HomeController::class, 'legacyPlans']);
$r->get('/republic-day-offer', [\App\Controllers\RepublicDayController::class, 'form']);
$r->post('/republic-day-offer', [\App\Controllers\RepublicDayController::class, 'submit']);
$r->get('/web-hosting', [HomeController::class, 'webHosting']);
$r->get('/web-hosting/wordpress-hosting', [HomeController::class, 'wordpressHosting']);
$r->get('/web-hosting/starter-hosting', [HomeController::class, 'starterHosting']);
$r->get('/web-hosting/spark-trial', [SparkTrialController::class, 'form']);
$r->post('/web-hosting/spark-trial', [SparkTrialController::class, 'submit']);
$r->get('/web-hosting/small-business-hosting', [HomeController::class, 'smallBusinessHosting']);
$r->get('/web-hosting/php-hosting', [HomeController::class, 'phpHosting']);
$r->get('/web-hosting/startup-hosting', [HomeController::class, 'startupHosting']);
$r->get('/paas', [HomeController::class, 'paas']);
$r->get('/cloud', [HomeController::class, 'cloud']);
$r->post('/cloud', [HomeController::class, 'submitCloud']);
$r->get('/dedicated-server', [HomeController::class, 'dedicatedServer']);
$r->post('/dedicated-server', [HomeController::class, 'submitDedicatedServer']);
$r->get('/about', [HomeController::class, 'about']);
$r->get('/ai-development', [HomeController::class, 'aiStop']);
$r->get('/website-deployment', [HomeController::class, 'goLive']);
$r->get('/design', [HomeController::class, 'design']);
$r->get('/saas', [HomeController::class, 'saas']);
$r->get('/mobility', [HomeController::class, 'mobility']);
$r->get('/business-communication', [HomeController::class, 'businessCommunication']);
$r->get('/crm', [HomeController::class, 'crm']);
$r->get('/ecommerce', [HomeController::class, 'ecommerce']);
$r->get('/blogs', [HomeController::class, 'blogs']);
$r->get('/partner', [HomeController::class, 'partner']);
$r->post('/partner', [HomeController::class, 'submitPartner']);
$r->get('/website-maintenance-support', [HomeController::class, 'fixSupport']);
$r->get('/clients', [HomeController::class, 'clients']);
$r->get('/works', [HomeController::class, 'legacyWorks']);
$r->get('/work', [HomeController::class, 'work']);
$r->get('/insights', [HomeController::class, 'insights']);
$r->get('/insights/{slug}', [HomeController::class, 'insight']);
$r->post('/insights/{slug}/like', [\App\Controllers\InsightLikesController::class, 'update']);
$r->get('/insight-image/{slug}', [HomeController::class, 'insightImage']);
$r->get('/insight-cover/{slug}', [HomeController::class, 'insightCover']);
$r->get('/ai-stop', [HomeController::class, 'legacyAiStop']);
$r->get('/go-live', [HomeController::class, 'legacyGoLive']);
$r->get('/fix-support', [HomeController::class, 'legacyFixSupport']);
$r->get('/lets-discuss.php', [HomeController::class, 'legacyDiscuss']);
$r->get('/lets-discuss', [HomeController::class, 'discuss']);
$r->post('/lets-discuss', [HomeController::class, 'submitDiscuss']);
$r->post('/lets-discuss.php', [HomeController::class, 'submitDiscuss']);
$r->get('/report-issue', [HomeController::class, 'reportIssue']);
$r->post('/report-issue', [HomeController::class, 'submitIssueReport']);
$r->get('/support', [HomeController::class, 'support']);
$r->get('/terms-and-conditions', [HomeController::class, 'terms']);
$r->get('/refund-policy', [HomeController::class, 'refundPolicy']);
$r->get('/privacy-policy.php', [HomeController::class, 'legacyPrivacyPolicy']);
$r->get('/privacy-policy', [HomeController::class, 'privacyPolicy']);
$r->get('/cookie-policy', [HomeController::class, 'cookiePolicy']);

// Auth
$r->post('/auth/social/{provider}/start', [SocialAuthController::class, 'start'], ['guest']);
$r->get('/auth/social/{provider}/callback', [SocialAuthController::class, 'callback']);
$r->get('/auth/social/complete', [SocialAuthController::class, 'completeForm'], ['guest']);
$r->post('/auth/social/complete', [SocialAuthController::class, 'complete'], ['guest']);
$r->get('/register', [AuthController::class, 'registerForm'], ['guest']);
$r->post('/register', [AuthController::class, 'register'], ['guest']);
$r->get('/login', [AuthController::class, 'loginForm'], ['guest']);
$r->post('/login', [AuthController::class, 'login'], ['guest']);
$r->post('/logout', [AuthController::class, 'logout'], ['auth']);
$r->get('/forgot-password', [AuthController::class, 'forgotForm'], ['guest']);
$r->post('/forgot-password', [AuthController::class, 'forgot'], ['guest']);
$r->get('/reset-password/{token}', [AuthController::class, 'resetForm']);
$r->post('/reset-password/{token}', [AuthController::class, 'reset']);

// Checkout / payment (customers)
$r->get('/checkout/{planId}', [CheckoutController::class, 'show'], ['auth']);
$r->post('/checkout/billing', [CheckoutController::class, 'saveBilling'], ['auth']);
$r->post('/checkout/coupon', [CheckoutController::class, 'applyCoupon'], ['auth']);
$r->post('/checkout/{planId}/pay', [CheckoutController::class, 'pay'], ['auth']);
$r->get('/pay/{orderNo}', [CheckoutController::class, 'payPage'], ['auth']);
$r->get('/payment/result/{orderNo}', [CheckoutController::class, 'result']);
$r->post('/payment/mock/{orderNo}', [CheckoutController::class, 'mock'], ['auth']);
// Gateway -> us (no session, no CSRF; protected by signature verification)
$r->post('/payment/callback/{gateway}', [CheckoutController::class, 'callback'], [], false);
$r->get('/payment/callback/{gateway}', [CheckoutController::class, 'callback'], [], false);
$r->get('/payment/failed', [CheckoutController::class, 'failed']);
$r->post('/webhook/{gateway}', [CheckoutController::class, 'webhook'], [], false);

// Customer area
$r->get('/account', [AccountController::class, 'dashboard'], ['auth']);
$r->get('/account/purchases', [AccountController::class, 'history'], ['auth']);
$r->get('/account/invoices/{id}', [AccountController::class, 'invoice'], ['auth']);
$r->get('/account/renew/{subId}', [CheckoutController::class, 'showRenew'], ['auth']);
$r->post('/account/renew/{subId}/pay', [CheckoutController::class, 'payRenew'], ['auth']);
$r->get('/account/profile', [AccountController::class, 'profile'], ['auth']);
$r->post('/account/profile', [AccountController::class, 'updateProfile'], ['auth']);
$r->get('/account/password', [AccountController::class, 'passwordForm'], ['auth']);
$r->post('/account/password', [AccountController::class, 'updatePassword'], ['auth']);

// Admin
$a = ['admin'];
$r->get('/admin', [DashboardController::class, 'index'], $a);
$r->get('/admin/republic-day-leads', [\App\Controllers\Admin\RepublicDayLeadController::class, 'index'], $a);
$r->get('/admin/plans', [PlanController::class, 'index'], $a);
$r->get('/admin/plans/create', [PlanController::class, 'create'], $a);
$r->post('/admin/plans', [PlanController::class, 'store'], $a);
$r->get('/admin/plans/{id}/edit', [PlanController::class, 'edit'], $a);
$r->post('/admin/plans/{id}', [PlanController::class, 'update'], $a);
$r->post('/admin/plans/{id}/toggle', [PlanController::class, 'toggle'], $a);
$r->post('/admin/plans/{id}/delete', [PlanController::class, 'delete'], $a);
$r->get('/admin/coupons', [CouponController::class, 'index'], $a);
$r->post('/admin/coupons', [CouponController::class, 'store'], $a);
$r->post('/admin/coupons/{id}/toggle', [CouponController::class, 'toggle'], $a);
$r->post('/admin/coupons/{id}/delete', [CouponController::class, 'delete'], $a);
$r->get('/admin/customers', [CustomerController::class, 'index'], $a);
$r->get('/admin/customers/{id}', [CustomerController::class, 'show'], $a);
$r->post('/admin/customers/{id}/status', [CustomerController::class, 'setStatus'], $a);
$r->post('/admin/customers/{id}/password-reset', [CustomerController::class, 'sendPasswordReset'], $a);
$r->post('/admin/subscriptions/{id}/cancel', [CustomerController::class, 'cancelSubscription'], $a);
$r->get('/admin/invoices/{id}', [CustomerController::class, 'invoice'], $a);
$r->get('/admin/orders', [OrderController::class, 'orders'], $a);
$r->get('/admin/orders/{orderNo}', [OrderController::class, 'details'], $a);
$r->post('/admin/orders/{orderNo}/status', [OrderController::class, 'updateStatus'], $a);
$r->get('/admin/payments', [OrderController::class, 'payments'], $a);
$r->get('/admin/reports', [ReportController::class, 'revenue'], $a);
$r->get('/admin/settings', [SettingsController::class, 'index'], $a);
$r->post('/admin/settings', [SettingsController::class, 'update'], $a);
