<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\{Database as DB, Logger};
use App\Gateways\GatewayFactory;
use App\Models\{Coupon, Plan, Subscription, User};
use DateTimeImmutable as D;

final class PaymentService
{
    /**
     * Create a local `pending` order with a frozen tax/business snapshot, then create the gateway order.
     * $sub is the subscription being renewed (null for a new purchase).
     */
    public static function createOrder(array $user, array $plan, ?array $sub, string $gateway, array $billing, ?string $couponCode = null): array
    {
        if (!in_array($gateway, SettingsService::enabledGateways(), true)) { throw new \RuntimeException('This payment method is not available.'); }
        if (empty($user['state_code'])) { throw new \RuntimeException('Billing state is required before payment.'); }   // FR-PAY-15

        $coupon = $couponCode !== null ? Coupon::findActive($couponCode) : null;
        if ($couponCode !== null && !$coupon) { throw new \RuntimeException('The coupon is no longer active.'); }
        $discount = $coupon ? CouponService::discount($plan['price'], $coupon) : '0.00';
        $discountedPrice = CouponService::priceAfterDiscount($plan['price'], $discount);
        $tax = TaxService::calculate($discountedPrice, SettingsService::taxRate(), SettingsService::taxMode(),
            SettingsService::taxEnabled(), SettingsService::get('business_state_code'), $user['state_code']);
        $state = User::state($user['state_code']);
        $snapshot = [
            'business_name' => SettingsService::get('business_name', ''), 'business_address' => SettingsService::get('business_address'),
            'business_gst_no' => SettingsService::get('business_gst_no'), 'business_state_code' => SettingsService::get('business_state_code'),
            'sac_code' => SettingsService::get('sac_code'), 'plan_name' => $plan['name'], 'original_price' => $plan['price'],
            'coupon' => $coupon ? ['code' => $coupon['code'], 'discount_type' => $coupon['discount_type'],
                'discount_value' => $coupon['discount_value'], 'discount_amount' => $discount] : null,
            'tax' => ['enabled' => SettingsService::taxEnabled(), 'rate' => SettingsService::taxRate(), 'mode' => SettingsService::taxMode()],
            'customer' => ['name' => $user['name'], 'address' => $billing['address'], 'city' => null, 'state_code' => $user['state_code'],
                           'state_name' => $state['name'] ?? null, 'postal_code' => null, 'gst_no' => $user['gst_no'],
                           'domain_name' => $billing['domain_name'], 'phone' => $billing['contact_no'], 'email' => $billing['email']],
        ];
        $orderNo = 'ORD' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
        $id = DB::insert(
            'INSERT INTO orders (order_no, user_id, plan_id, subscription_id, type, gateway, currency, subtotal, coupon_code, discount_amount, place_of_supply, gst_type,
               cgst_rate, cgst_amount, sgst_rate, sgst_amount, igst_rate, igst_amount, tax_amount, amount, snapshot, status)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [$orderNo, $user['id'], $plan['id'], $sub['id'] ?? null, $sub ? 'renewal' : 'purchase', $gateway, 'INR', $tax['subtotal'],
             $coupon['code'] ?? null, $discount, $tax['place_of_supply'], $tax['gst_type'],
             $tax['cgst_rate'], $tax['cgst_amount'], $tax['sgst_rate'], $tax['sgst_amount'], $tax['igst_rate'], $tax['igst_amount'], $tax['tax_amount'], $tax['amount'],
             json_encode($snapshot, JSON_UNESCAPED_UNICODE), 'pending']
        );
        $order = DB::one('SELECT * FROM orders WHERE id = ?', [$id]);
        try {
            $res = GatewayFactory::make($gateway)->createOrder($order, $user);
            DB::run('UPDATE orders SET gateway_order_id = ?, gateway_session_id = ? WHERE id = ?', [$res['gateway_order_id'], $res['gateway_session_id'] ?? null, $id]);
        } catch (\Throwable $e) {
            DB::run("UPDATE orders SET status='cancelled' WHERE id = ?", [$id]);
            NotificationService::orderStatusChanged($id, 'pending', 'cancelled');
            throw $e;
        }
        NotificationService::orderCreated($id);
        ActivityLog::log((int) $user['id'], "order {$orderNo} created ({$order['type']}) for plan #{$plan['id']}");
        return DB::one('SELECT * FROM orders WHERE id = ?', [$id]);
    }

    /**
     * Mark an order paid. Safe to call many times (browser callback + webhook): the second call is a no-op.
     * @return array{status:string,order_id:?int,already:bool,message:string}
     */
    public static function finalizeSuccess(string $gatewayOrderId, string $txnId, ?int $amountPaise, array $raw, string $gateway = 'cashfree'): array
    {
        $result = DB::transaction(function () use ($gatewayOrderId, $txnId, $amountPaise, $raw, $gateway) {
            $order = DB::one('SELECT * FROM orders WHERE gateway_order_id = ? AND gateway = ? FOR UPDATE', [$gatewayOrderId, $gateway]);
            if (!$order) { return ['status' => 'unknown', 'order_id' => null, 'already' => false, 'message' => 'Order not found']; }

            if ($order['status'] === 'paid') { return ['status' => 'paid', 'order_id' => (int) $order['id'], 'already' => true, 'message' => 'Already processed']; }
            if (in_array($order['status'], ['cancelled', 'refunded'], true)) {
                return ['status' => $order['status'], 'order_id' => (int) $order['id'], 'already' => false, 'message' => 'Order is closed'];
            }
            $dupe = DB::one("SELECT id, status FROM payments WHERE gateway_txn_id = ? AND gateway = ?", [$txnId, $gateway]);
            if ($dupe && $dupe['status'] === 'success') { return ['status' => 'paid', 'order_id' => (int) $order['id'], 'already' => true, 'message' => 'Already processed']; }

            if ($amountPaise !== null && $amountPaise !== TaxService::paise($order['amount'])) {
                Logger::error('payment amount mismatch', ['order' => $order['order_no'], 'expected' => TaxService::paise($order['amount']), 'got' => $amountPaise, 'txn' => $txnId]);
                return ['status' => 'mismatch', 'order_id' => (int) $order['id'], 'already' => false, 'message' => 'Amount mismatch'];
            }

            $json = json_encode($raw, JSON_UNESCAPED_UNICODE);
            if ($dupe) { DB::run("UPDATE payments SET status='success', raw_response=? WHERE id=?", [$json, $dupe['id']]); }
            else { DB::run("INSERT INTO payments (order_id, gateway, gateway_txn_id, amount, status, raw_response) VALUES (?,?,?,?,'success',?)", [$order['id'], $gateway, $txnId, $order['amount'], $json]); }

            $plan = Plan::find((int) $order['plan_id']);
            $today = new D('today');
            $grace = SettingsService::graceDays();
            $sub = $order['subscription_id'] ? DB::one('SELECT * FROM subscriptions WHERE id = ? FOR UPDATE', [$order['subscription_id']]) : null;
            if ($sub && $sub['status'] === 'cancelled') { $sub = null; }              // cancelled by admin meanwhile: start a fresh subscription

            $dates = SubscriptionService::computeDates($sub, (int) $plan['duration_value'], $plan['duration_unit'], $today, $grace);
            if ($sub) {
                DB::run("UPDATE subscriptions SET start_date=?, end_date=?, grace_end_date=?, status='active', cancel_note=NULL WHERE id=?",
                    [$dates['start_date'], $dates['end_date'], $dates['grace_end_date'], $sub['id']]);   // FR-REN-03/04/08
                $subId = (int) $sub['id'];
            } else {
                $subId = DB::insert("INSERT INTO subscriptions (user_id, plan_id, start_date, end_date, grace_end_date, status) VALUES (?,?,?,?,?,'active')",
                    [$order['user_id'], $order['plan_id'], $dates['start_date'], $dates['end_date'], $dates['grace_end_date']]);
            }
            DB::run("UPDATE orders SET status='paid', subscription_id=? WHERE id=?", [$subId, $order['id']]);
            $order['status'] = 'paid'; $order['subscription_id'] = $subId;
            $invoiceId = InvoiceService::createForOrder($order, $txnId);
            return ['status' => 'paid', 'order_id' => (int) $order['id'], 'already' => false, 'message' => 'Payment successful', 'invoice_id' => $invoiceId, 'user_id' => (int) $order['user_id'], 'order_no' => $order['order_no']];
        });

        // Side effects after the DB commit: a failure here must never undo a successful payment.
        if (!empty($result['invoice_id'])) {
            NotificationService::purchaseConfirmation((int) $result['order_id']);
            ActivityLog::log($result['user_id'], "payment success for order {$result['order_no']} (txn {$txnId})");
        }
        return $result;
    }

    /** Record a full refund already issued outside the application. */
    public static function recordRefund(int $orderId, int $adminId, string $refundReference): ?array
    {
        $result = DB::transaction(function () use ($orderId, $adminId, $refundReference): ?array {
            $order = DB::one('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId]);
            if (!$order || $order['status'] === 'refunded') { return null; }
            $payment = DB::one("SELECT * FROM payments WHERE order_id = ? AND status = 'success' ORDER BY id DESC LIMIT 1 FOR UPDATE", [$orderId]);
            if (!$payment) { throw new \RuntimeException('No successful payment record exists for this order.'); }

            DB::run("UPDATE payments SET status='refunded', refund_reference=?, refunded_at=NOW() WHERE id=? AND status='success'",
                [$refundReference, $payment['id']]);
            DB::run("UPDATE orders SET status='refunded' WHERE id=? AND status='paid'", [$orderId]);
            if ($order['subscription_id']) {
                DB::run("UPDATE subscriptions SET status='cancelled', cancel_note=? WHERE id=? AND status IN ('active','grace')",
                    ['Refund recorded: ' . $refundReference, $order['subscription_id']]);
            }
            ActivityLog::log($adminId, "order {$order['order_no']} refund recorded ({$refundReference})");
            ActivityLog::log((int) $order['user_id'], "order {$order['order_no']} refunded");
            return ['order_no' => $order['order_no']];
        });
        if ($result !== null) {
            $result['email_sent'] = NotificationService::refundRecorded($orderId);
        }
        return $result;
    }

    /** Change refunded orders to canceled once 12 hours have elapsed, preserving refund payment history. */
    public static function cancelMaturedRefundOrders(): int
    {
        $orders = DB::all(
            "SELECT o.id, o.order_no FROM orders o
             WHERE o.status='refunded'
               AND EXISTS (
                 SELECT 1 FROM payments p
                 WHERE p.order_id=o.id AND p.status='refunded'
                   AND p.refunded_at <= (NOW() - INTERVAL 12 HOUR)
               )"
        );
        $cancelled = 0;
        foreach ($orders as $order) {
            $changed = DB::run(
                "UPDATE orders SET status='cancelled'
                 WHERE id=? AND status='refunded'
                   AND EXISTS (
                     SELECT 1 FROM payments p
                     WHERE p.order_id=orders.id AND p.status='refunded'
                       AND p.refunded_at <= (NOW() - INTERVAL 12 HOUR)
                   )",
                [$order['id']]
            )->rowCount();
            if ($changed > 0) {
                $cancelled++;
                ActivityLog::log(null, "order {$order['order_no']} automatically canceled 12 hours after refund");
                NotificationService::orderStatusChanged((int) $order['id'], 'refunded', 'cancelled');
            }
        }
        return $cancelled;
    }

    /** Admin-confirmed payment; use only after funds have been received or recollected. */
    public static function confirmManualPayment(int $orderId, int $adminId): ?array
    {
        $result = DB::transaction(function () use ($orderId, $adminId): ?array {
            $order = DB::one('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId]);
            if (!$order || $order['status'] === 'paid') { return null; }

            $payment = DB::one("SELECT * FROM payments WHERE order_id = ? AND status = 'success' ORDER BY id DESC LIMIT 1 FOR UPDATE", [$orderId]);
            if ($payment) {
                $reference = (string) ($payment['gateway_txn_id'] ?: 'PAYMENT-' . $payment['id']);
            } else {
                $reference = 'MANUAL-' . $order['order_no'] . '-' . bin2hex(random_bytes(4));
                $raw = json_encode(['method' => 'admin_manual_confirmation', 'admin_id' => $adminId, 'confirmed_at' => date(DATE_ATOM)], JSON_UNESCAPED_UNICODE);
                DB::run("INSERT INTO payments (order_id, gateway, gateway_txn_id, amount, status, raw_response) VALUES (?, 'manual', ?, ?, 'success', ?)",
                    [$order['id'], $reference, $order['amount'], $raw]);
            }

            $plan = Plan::find((int) $order['plan_id']);
            if (!$plan) { throw new \UnexpectedValueException('The order plan no longer exists.'); }
            $sub = $order['subscription_id'] ? DB::one('SELECT * FROM subscriptions WHERE id = ? FOR UPDATE', [$order['subscription_id']]) : null;
            if ($sub && $sub['status'] === 'cancelled') { $sub = null; }
            $dates = SubscriptionService::computeDates($sub, (int) $plan['duration_value'], $plan['duration_unit'], new D('today'), SettingsService::graceDays());

            if ($sub) {
                DB::run("UPDATE subscriptions SET start_date=?, end_date=?, grace_end_date=?, status='active', cancel_note=NULL WHERE id=?",
                    [$dates['start_date'], $dates['end_date'], $dates['grace_end_date'], $sub['id']]);
                $subId = (int) $sub['id'];
            } else {
                $subId = DB::insert("INSERT INTO subscriptions (user_id, plan_id, start_date, end_date, grace_end_date, status) VALUES (?,?,?,?,?,'active')",
                    [$order['user_id'], $order['plan_id'], $dates['start_date'], $dates['end_date'], $dates['grace_end_date']]);
            }

            DB::run("UPDATE orders SET status='paid', subscription_id=? WHERE id=?", [$subId, $order['id']]);
            $order['status'] = 'paid';
            $order['subscription_id'] = $subId;
            $invoiceId = InvoiceService::createForOrder($order, $reference);
            return ['order_id' => (int) $order['id'], 'user_id' => (int) $order['user_id'], 'order_no' => $order['order_no'],
                'invoice_id' => $invoiceId, 'reference' => $reference];
        });

        if ($result === null) { return null; }
        NotificationService::purchaseConfirmation($result['order_id']);
        ActivityLog::log($adminId, "order {$result['order_no']} manually marked paid ({$result['reference']})");
        ActivityLog::log($result['user_id'], "manual payment confirmed for order {$result['order_no']}");
        return $result;
    }

    /** Set an order to pending or canceled and revoke any currently active subscription access. */
    public static function setAdminOrderStatus(int $orderId, int $adminId, string $status): ?array
    {
        if (!in_array($status, ['pending', 'cancelled'], true)) {
            throw new \InvalidArgumentException('Unsupported admin order status.');
        }
        $result = DB::transaction(function () use ($orderId, $adminId, $status): ?array {
            $order = DB::one('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId]);
            if (!$order || $order['status'] === $status) { return null; }
            DB::run('UPDATE orders SET status=? WHERE id=?', [$status, $orderId]);
            if ($order['subscription_id']) {
                DB::run("UPDATE subscriptions SET status='cancelled', cancel_note=? WHERE id=? AND status IN ('active','grace')",
                    ['Order status changed to ' . $status . ' by admin', $order['subscription_id']]);
            }
            ActivityLog::log($adminId, "order {$order['order_no']} status changed from {$order['status']} to {$status}");
            return ['order_id' => (int) $order['id'], 'order_no' => $order['order_no'], 'previous_status' => $order['status'], 'status' => $status];
        });
        if ($result !== null) {
            $result['email_sent'] = NotificationService::orderStatusChanged($orderId, $result['previous_status'], $result['status']);
        }
        return $result;
    }

    /** Record a failed attempt that was reported by a signed source (webhook). */
    public static function recordFailure(string $gatewayOrderId, ?string $txnId, array $raw, string $gateway = 'cashfree'): void
    {
        $notify = null;
        DB::transaction(function () use ($gatewayOrderId, $txnId, $raw, $gateway, &$notify) {
            $order = DB::one('SELECT * FROM orders WHERE gateway_order_id = ? AND gateway = ? FOR UPDATE', [$gatewayOrderId, $gateway]);
            if (!$order || $order['status'] === 'paid') { return; }
            if ($txnId !== null && !DB::value('SELECT id FROM payments WHERE gateway_txn_id = ?', [$txnId])) {
                DB::run("INSERT INTO payments (order_id, gateway, gateway_txn_id, amount, status, raw_response) VALUES (?,?,?,?,'failed',?)",
                    [$order['id'], $gateway, $txnId, $order['amount'], json_encode($raw, JSON_UNESCAPED_UNICODE)]);
            }
            if ($order['status'] === 'pending') { DB::run("UPDATE orders SET status='failed' WHERE id=?", [$order['id']]); }
            $notify = (int) $order['id'];
        });
        if ($notify) { NotificationService::paymentFailed($notify); }
    }
}
