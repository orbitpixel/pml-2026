<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, Controller, Database as DB, Logger, Validator};
use App\Gateways\{CashfreeGateway, GatewayFactory};
use App\Models\{Coupon, Order, Plan, Subscription, User};
use App\Services\{CouponService, PaymentService, SettingsService, SubscriptionService, TaxService};

final class CheckoutController extends Controller
{
    // ---------- Checkout / renewal summary ----------

    public function show(string $planId): void
    {
        $plan = Plan::find((int) $planId);
        if (!$plan || $plan['status'] !== 'active') { abort(404, 'This plan is not available.'); }
        $this->summary($plan, null);
    }

    public function showRenew(string $subId): void
    {
        $sub = Subscription::findForUser((int) $subId, Auth::id());
        if (!$sub) { abort(404); }
        $state = SubscriptionService::renewalState($sub);
        if (!$state['allowed']) {
            flash($state['reason'] ? 'warning' : 'info', $state['reason'] ?? 'This subscription cannot be renewed right now.');
            redirect('/account');
        }
        $this->summary(Plan::find((int) $sub['plan_id']), $sub);   // renewal always uses the plan's CURRENT price (FR-REN-05)
    }

    private function summary(array $plan, ?array $sub): void
    {
        $user = Auth::user();
        $checkoutBilling = $_SESSION['_checkout_billing'][(string) $user['id']] ?? [];
        $problem = $this->configProblem();
        $couponProblem = null;
        $coupon = null;
        $discount = '0.00';
        $couponKey = (string) $user['id'];
        $couponCode = (string) ($_SESSION['_checkout_coupon'][$couponKey] ?? '');
        if ($couponCode !== '') {
            $coupon = Coupon::findActive($couponCode);
            if (!$coupon) {
                unset($_SESSION['_checkout_coupon'][$couponKey]);
                $couponProblem = 'This coupon is no longer active and has been removed. The regular price is shown.';
            } else {
                $discount = CouponService::discount($plan['price'], $coupon);
            }
        }
        $discountedPrice = CouponService::priceAfterDiscount($plan['price'], $discount);
        $tax = $user['state_code'] ? TaxService::calculate($discountedPrice, SettingsService::taxRate(), SettingsService::taxMode(),
            SettingsService::taxEnabled(), SettingsService::get('business_state_code'), $user['state_code']) : null;
        $this->view('checkout/summary', [
            'title' => $sub ? 'Renew subscription' : 'Checkout', 'plan' => $plan, 'sub' => $sub, 'user' => $user, 'tax' => $tax,
            'coupon' => $coupon, 'discount' => $discount, 'couponProblem' => $couponProblem,
            'checkoutBilling' => $checkoutBilling,
            'states' => User::states(), 'gateways' => SettingsService::enabledGateways(), 'problem' => $problem,
            'placeState' => User::state($user['state_code']),
            'payUrl' => $sub ? '/account/renew/' . $sub['id'] . '/pay' : '/checkout/' . $plan['id'] . '/pay',
            'returnTo' => $sub ? '/account/renew/' . $sub['id'] : '/checkout/' . $plan['id'],
            'newEnd' => $sub ? SubscriptionService::computeDates($sub, (int) $plan['duration_value'], $plan['duration_unit'], new \DateTimeImmutable('today'), SettingsService::graceDays())['end_date'] : null,
        ]);
    }

    public function applyCoupon(): void
    {
        $userId = (string) Auth::id();
        $back = safe_path($this->post('return'), '/account');
        if (!preg_match('#^/(checkout/[1-9][0-9]*|account/renew/[1-9][0-9]*)$#', $back)) { $back = '/account'; }
        $code = strtoupper($this->post('coupon_code'));
        if ($code === '') {
            unset($_SESSION['_checkout_coupon'][$userId]);
            flash('success', 'Coupon removed.');
            redirect($back);
        }
        if (!preg_match('/\A[A-Z0-9][A-Z0-9_-]{2,31}\z/', $code) || !Coupon::findActive($code)) {
            flash('danger', 'That coupon code is invalid or inactive.');
            redirect($back);
        }
        $_SESSION['_checkout_coupon'][$userId] = $code;
        flash('success', 'Coupon applied.');
        redirect($back);
    }

    private function configProblem(): ?string
    {
        if (!SettingsService::enabledGateways()) { return 'No payment method is enabled right now. Please contact support.'; }
        if (SettingsService::taxEnabled() && !SettingsService::get('business_state_code')) { return 'The store is not fully set up yet. Please contact support.'; }
        return null;
    }

    public function saveBilling(): void
    {
        $state = $this->post('state_code'); $gst = strtoupper($this->post('gst_no'));
        $domain = strtolower(rtrim($this->post('domain_name'), '.'));
        $address = $this->post('address');
        $phone = preg_replace('/[\s().-]/', '', $this->post('contact_no')) ?? '';
        $email = strtolower($this->post('email'));
        $back = safe_path($this->post('return'), '/account');
        $err = [];
        if ($state === '' || !User::state($state)) { $err['state_code'] = 'Select your billing state.'; }
        if (strlen($domain) > 253 || !preg_match('/\A(?=.{1,253}\z)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\z/i', $domain)) {
            $err['domain_name'] = 'Enter a valid domain name, such as example.com.';
        }
        if ($address === '' || mb_strlen($address) > 300) { $err['address'] = 'Enter your address (max 300 characters).'; }
        if (!preg_match('/\A\+?[0-9]{10,15}\z/', $phone)) { $err['contact_no'] = 'Enter a valid contact number with 10 to 15 digits.'; }
        if (!Validator::email($email)) { $err['email'] = 'Enter a valid email address.'; }
        if ($gst !== '' && !$err && ($e = Validator::gstin($gst, $state))) { $err['gst_no'] = $e; }
        if ($err) { set_errors($err); $this->remember(); redirect($back); }
        User::updateBilling(Auth::id(), $state, $gst);
        $_SESSION['_checkout_billing'][(string) Auth::id()] = [
            'domain_name' => $domain,
            'address' => $address,
            'contact_no' => $phone,
            'email' => $email,
        ];
        flash('success', 'Billing details saved.');
        redirect($back);
    }

    // ---------- Order creation ----------

    public function pay(string $planId): void
    {
        $plan = Plan::find((int) $planId);
        if (!$plan || $plan['status'] !== 'active') { abort(404, 'This plan is not available.'); }
        $this->startPayment($plan, null, '/checkout/' . $plan['id']);
    }

    public function payRenew(string $subId): void
    {
        $sub = Subscription::findForUser((int) $subId, Auth::id());
        if (!$sub) { abort(404); }
        if (!SubscriptionService::renewalState($sub)['allowed']) { flash('warning', 'This subscription cannot be renewed right now.'); redirect('/account'); }
        $this->startPayment(Plan::find((int) $sub['plan_id']), $sub, '/account/renew/' . $sub['id']);
    }

    private function startPayment(array $plan, ?array $sub, string $back): void
    {
        $user = Auth::user();
        if ($p = $this->configProblem()) { flash('danger', $p); redirect($back); }
        if (empty($user['state_code'])) { flash('danger', 'Please select your billing state before paying.'); redirect($back); }   // FR-PAY-15
        $billing = $_SESSION['_checkout_billing'][(string) $user['id']] ?? null;
        if (!is_array($billing) || empty($billing['domain_name']) || empty($billing['address']) || empty($billing['contact_no']) || empty($billing['email'])) {
            flash('warning', 'Enter and save your domain and contact details before paying.');
            redirect($back);
        }
        $enabled = SettingsService::enabledGateways();
        $gateway = $this->post('gateway', $enabled[0]);
        if (!in_array($gateway, $enabled, true)) { $gateway = $enabled[0]; }
        try {
            $couponCode = (string) ($_SESSION['_checkout_coupon'][(string) $user['id']] ?? '');
            $order = PaymentService::createOrder($user, $plan, $sub, $gateway, $billing, $couponCode ?: null);
            unset($_SESSION['_checkout_coupon'][(string) $user['id']]);
        } catch (\Throwable $e) {
            Logger::error('createOrder failed: ' . $e->getMessage());
            flash('danger', 'We could not start the payment. Please try again in a moment.');
            redirect($back);
        }
        redirect('/pay/' . $order['order_no']);
    }

    public function payPage(string $orderNo): void
    {
        $order = Order::findByNoForUser($orderNo, Auth::id());
        if (!$order) { abort(404); }
        if ($order['status'] !== 'pending' && $order['status'] !== 'failed' || empty($order['gateway_order_id'])) { redirect('/payment/result/' . $order['order_no']); }
        $gw = GatewayFactory::make($order['gateway']);
        $this->view('checkout/pay', ['title' => 'Complete payment', 'order' => $order, 'co' => $gw->checkoutData($order, Auth::user())]);
    }

    // ---------- Gateway return (browser) ----------

    /** Cashfree returns the browser here; payment state is independently verified with Cashfree's API. */
    public function callback(string $gateway): void
    {
        $gw = $this->gateway($gateway);
        $input = $_GET + $_POST;
        $requestedOrderId = is_string($input['order_id'] ?? null) ? $input['order_id'] : '';
        $orderNo = $requestedOrderId !== '' ? DB::value('SELECT order_no FROM orders WHERE gateway_order_id = ? AND gateway = ?', [$requestedOrderId, $gateway]) : null;
        if (!$orderNo) {
            Logger::error('callback for unknown order', ['gateway' => $gateway]);
            $this->clientRedirect('/payment/failed');
        }

        try {
            $res = $gw->verifyPayment($input);
        } catch (\Throwable $e) {
            Logger::error('Cashfree return verification failed', ['order' => $orderNo, 'error' => $e->getMessage()]);
            $this->clientRedirect('/payment/failed');
        }
        if (!$res['valid']) {
            Logger::error('Cashfree return rejected', ['order' => $orderNo, 'reason' => $res['message']]);
            $this->clientRedirect('/payment/failed');
        }

        $access = '?access=' . rawurlencode($gw->resultAccessToken($orderNo));
        if ($res['event'] === 'success' && $res['txn_id'] !== null && $res['txn_id'] !== '') {
            $result = PaymentService::finalizeSuccess($res['gateway_order_id'], $res['txn_id'], $res['amount_paise'], $res['raw'], $gateway);
            if ($result['status'] === 'paid') {
                $this->clientRedirect('/payment/result/' . rawurlencode($orderNo) . $access);
            }
            Logger::error('verified Cashfree payment was not finalized', ['order' => $orderNo, 'result' => $result['status']]);
            $this->clientRedirect('/payment/result/' . rawurlencode($orderNo) . $access . '&pending=1');
        }
        if ($res['event'] === 'failed') {
            PaymentService::recordFailure($res['gateway_order_id'], $res['txn_id'], $res['raw'], $gateway);
            $this->clientRedirect('/payment/result/' . rawurlencode($orderNo) . $access . '&failed=1');
        }
        $this->clientRedirect('/payment/result/' . rawurlencode($orderNo) . $access . '&pending=1');
    }

    public function failed(): void
    {
        $this->view('checkout/failed', ['title' => 'Payment not completed']);
    }

    public function result(string $orderNo): void
    {
        $authenticatedUserId = Auth::id();
        $gw = new CashfreeGateway();
        $hasResultAccess = $gw->verifyResultAccess($orderNo, (string) ($_GET['access'] ?? ''));
        $order = $hasResultAccess ? Order::findByNo($orderNo) : ($authenticatedUserId ? Order::findByNoForUser($orderNo, $authenticatedUserId) : null);
        if (!$order) {
            if ($authenticatedUserId === null && !$hasResultAccess) {
                \App\Middleware\AuthMiddleware::handle();
            }
            abort(404);
        }
        $userId = (int) $order['user_id'];
        $invoice = $order['status'] === 'paid' && $authenticatedUserId === $userId
            ? DB::one('SELECT id, invoice_no FROM invoices WHERE order_id = ?', [$order['id']]) : null;
        $sub = $order['subscription_id'] ? DB::one('SELECT * FROM subscriptions WHERE id = ? AND user_id = ?', [$order['subscription_id'], $userId]) : null;
        $retry = $order['type'] === 'renewal' && $order['subscription_id'] ? '/account/renew/' . $order['subscription_id'] : '/checkout/' . $order['plan_id'];
        $hasRefund = (bool) DB::value("SELECT 1 FROM payments WHERE order_id=? AND status='refunded' LIMIT 1", [$order['id']]);
        $state = $order['status'] === 'paid' ? 'success' : (($order['status'] === 'refunded' || $hasRefund) ? 'refunded' : (($order['status'] === 'failed' || isset($_GET['failed']) || $order['status'] === 'cancelled') ? 'failed' : 'pending'));
        $this->view('checkout/result', ['title' => 'Payment result', 'order' => $order, 'invoice' => $invoice, 'sub' => $sub, 'retry' => $retry, 'state' => $state]);
    }

    /** Local demo only (CASHFREE_MOCK=true and APP_ENV != production). */
    public function mock(string $orderNo): void
    {
        $gw = new CashfreeGateway();
        if (!$gw->isMock()) { abort(404); }
        $order = Order::findByNoForUser($orderNo, Auth::id());
        if (!$order || !$order['gateway_order_id']) { abort(404); }
        if ($this->post('outcome') === 'success') {
            $pid = 'pay_mock_' . bin2hex(random_bytes(6));
            PaymentService::finalizeSuccess($order['gateway_order_id'], $pid, TaxService::paise($order['amount']), ['mock' => true], 'cashfree');
            redirect('/payment/result/' . $orderNo);
        }
        PaymentService::recordFailure($order['gateway_order_id'], 'pay_mock_fail_' . bin2hex(random_bytes(6)), ['mock' => true], 'cashfree');
        redirect('/payment/result/' . $orderNo . '?failed=1');
    }

    // ---------- Webhook (server to server): source of truth ----------

    public function webhook(string $gateway): void
    {
        header('Content-Type: application/json');
        try {
            $gw = $this->gateway($gateway);
            $raw = (string) file_get_contents('php://input');
            $headers = [];
            foreach ($_SERVER as $k => $v) { if (str_starts_with($k, 'HTTP_')) { $headers[strtolower(str_replace('_', '-', substr($k, 5)))] = $v; } }
            $res = $gw->handleWebhook($raw, $headers);
            if (!$res['valid']) { Logger::error('webhook rejected: ' . $res['message']); http_response_code(400); echo json_encode(['ok' => false]); return; }

            if ($res['event'] === 'success' && $res['gateway_order_id'] && $res['txn_id']) {
                $r = PaymentService::finalizeSuccess($res['gateway_order_id'], $res['txn_id'], $res['amount_paise'], $res['raw'], $gateway);
                Logger::info('webhook success', ['order' => $res['gateway_order_id'], 'result' => $r['status']]);
            } elseif ($res['event'] === 'failed' && $res['gateway_order_id']) {
                PaymentService::recordFailure($res['gateway_order_id'], $res['txn_id'], $res['raw'], $gateway);
            }
            echo json_encode(['ok' => true]);
        } catch (\Throwable $e) {
            Logger::error('webhook error: ' . $e->getMessage());
            http_response_code(500);   // non-2xx makes Cashfree retry
            echo json_encode(['ok' => false]);
        }
    }

    private function gateway(string $name): \App\Gateways\PaymentGatewayInterface
    {
        if (!in_array($name, ['cashfree'], true)) { abort(404); }
        return GatewayFactory::make($name);
    }
}
