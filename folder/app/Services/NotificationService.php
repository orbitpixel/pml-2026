<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\{Database as DB, Logger};

/** Builds customer and admin notifications without letting email failures break application actions. */
final class NotificationService
{
    private const ADMIN_EVENT_RECIPIENT = 'no-reply@papermuglab.com';

    private static function safe(callable $fn): void
    {
        try { $fn(); } catch (\Throwable $e) { Logger::error('notification failed: ' . $e->getMessage()); }
    }

    private static function sendAdminEvent(string $type, string $subject, string $heading, string $body, string $refKey): void
    {
        self::safe(fn() => EmailService::send(
            null,
            self::ADMIN_EVENT_RECIPIENT,
            $type,
            $subject,
            EmailService::compose($heading, $body),
            $refKey,
            driver: 'php_mail'
        ));
    }

    private static function subRow(int $id): ?array
    {
        return DB::one('SELECT s.*, u.name AS user_name, u.email AS user_email, p.name AS plan_name FROM subscriptions s JOIN users u ON u.id=s.user_id JOIN plans p ON p.id=s.plan_id WHERE s.id=?', [$id]);
    }

    public static function welcome(array $user): void
    {
        self::safe(fn() => EmailService::send((int) $user['id'], $user['email'], 'welcome', 'Welcome to ' . SettingsService::get('business_name', 'our store'),
            EmailService::compose('Welcome, ' . e($user['name']) . '!', '<p>Your account has been created. You can now browse our plans and subscribe in a few clicks.</p>', ['label' => 'Browse plans', 'url' => url('/')]),
            'welcome:user' . $user['id']));
        self::sendAdminEvent(
            'admin_registration',
            'New registration: ' . $user['name'],
            'New account registration',
            '<p><strong>Name:</strong> ' . e($user['name']) . '</p>'
                . '<p><strong>Email:</strong> ' . e($user['email']) . '</p>'
                . '<p><strong>Phone:</strong> ' . e($user['phone'] ?? '') . '</p>'
                . '<p><strong>User ID:</strong> ' . (int) $user['id'] . '</p>',
            'admin:registration:user' . (int) $user['id']
        );
    }

    public static function orderCreated(int $orderId): void
    {
        self::safe(function () use ($orderId) {
            $order = DB::one(
                'SELECT o.id, o.order_no, o.type, o.gateway, o.status, o.amount, u.name AS customer_name, u.email AS customer_email, p.name AS plan_name
                 FROM orders o JOIN users u ON u.id=o.user_id JOIN plans p ON p.id=o.plan_id WHERE o.id=?',
                [$orderId]
            );
            if (!$order) { throw new \RuntimeException('New order notification data could not be found.'); }
            self::sendAdminEvent(
                'admin_order',
                'New order: ' . $order['order_no'],
                'New order created',
                '<p><strong>Order:</strong> ' . e($order['order_no']) . '</p>'
                    . '<p><strong>Customer:</strong> ' . e($order['customer_name']) . ' (' . e($order['customer_email']) . ')</p>'
                    . '<p><strong>Plan:</strong> ' . e($order['plan_name']) . '</p>'
                    . '<p><strong>Type:</strong> ' . e(ucfirst((string) $order['type'])) . '</p>'
                    . '<p><strong>Amount:</strong> ' . e(money($order['amount'])) . '</p>'
                    . '<p><strong>Gateway / status:</strong> ' . e($order['gateway']) . ' / ' . e($order['status']) . '</p>',
                'admin:order-created:' . $orderId
            );
        });
    }

    public static function passwordReset(array $user, string $link, ?string $driver = null): bool
    {
        try {
            return EmailService::send((int) $user['id'], $user['email'], 'password_reset', 'Reset your password',
                EmailService::compose('Reset your password', '<p>A password reset was requested for your account. This link is valid for 1 hour and can only be used once.</p><p>If you did not expect this message, you can ignore it and contact support.</p>', ['label' => 'Choose a new password', 'url' => $link]),
                driver: $driver);
        } catch (\Throwable $e) {
            Logger::error('password reset email failed: ' . $e->getMessage());
            return false;
        }
    }

    public static function purchaseConfirmation(int $orderId): void
    {
        self::safe(function () use ($orderId) {
            $o = DB::one('SELECT o.*, u.name AS user_name, u.email AS user_email, p.name AS plan_name FROM orders o JOIN users u ON u.id=o.user_id JOIN plans p ON p.id=o.plan_id WHERE o.id=?', [$orderId]);
            if (!$o) { return; }
            $inv = DB::one('SELECT * FROM invoices WHERE order_id=?', [$orderId]);
            $sub = $o['subscription_id'] ? DB::one('SELECT * FROM subscriptions WHERE id=?', [$o['subscription_id']]) : null;
            $snapshot = json_decode((string) $o['snapshot'], true);
            $customerEmail = $snapshot['customer']['email'] ?? $o['user_email'];
            $customerDomain = $snapshot['customer']['domain_name'] ?? null;
            if (!$inv) { throw new \RuntimeException('The purchase invoice could not be found.'); }
            $invoiceAttachment = InvoiceService::createTemporaryHtmlAttachment($inv);
            try {
                $body = '<p>Thank you for your payment. Here are your order details:</p><table cellpadding="6" style="border-collapse:collapse">'
                    . '<tr><td>Order no.</td><td><strong>' . e($o['order_no']) . '</strong></td></tr>'
                    . '<tr><td>Plan</td><td>' . e($o['plan_name']) . '</td></tr>'
                    . ($customerDomain ? '<tr><td>Domain</td><td>' . e($customerDomain) . '</td></tr>' : '')
                    . '<tr><td>Amount paid</td><td>' . e(money($o['amount'])) . '</td></tr>'
                    . '<tr><td>Invoice</td><td>' . e($inv['invoice_no']) . '</td></tr>'
                    . ($sub ? '<tr><td>Valid until</td><td>' . e(fdate($sub['end_date'])) . '</td></tr>' : '')
                    . '</table><p>Your HTML invoice is attached. You can also download it any time from your account.</p>';
                EmailService::send((int) $o['user_id'], $customerEmail, 'purchase', 'Payment received: ' . $o['order_no'],
                    EmailService::compose($o['type'] === 'renewal' ? 'Renewal successful' : 'Purchase successful', $body, ['label' => 'Open my account', 'url' => url('/account')]),
                    'purchase:order' . $orderId, [$invoiceAttachment]);
            } finally {
                InvoiceService::removeTemporaryHtmlAttachment($invoiceAttachment);
            }
        });
        self::notifyAdminPaymentSuccess($orderId);
    }

    private static function notifyAdminPaymentSuccess(int $orderId): void
    {
        self::safe(function () use ($orderId) {
            $order = DB::one(
                "SELECT o.order_no, o.amount, o.status, p.name AS plan_name, u.name AS customer_name, u.email AS customer_email,
                        pay.gateway_txn_id, pay.gateway
                 FROM orders o
                 JOIN users u ON u.id=o.user_id
                 JOIN plans p ON p.id=o.plan_id
                 LEFT JOIN payments pay ON pay.order_id=o.id AND pay.status='success'
                 WHERE o.id=? ORDER BY pay.id DESC LIMIT 1",
                [$orderId]
            );
            if (!$order || $order['status'] !== 'paid') { return; }
            self::sendAdminEvent(
                'admin_payment',
                'Payment received: ' . $order['order_no'],
                'Payment successful',
                '<p><strong>Order:</strong> ' . e($order['order_no']) . '</p>'
                    . '<p><strong>Customer:</strong> ' . e($order['customer_name']) . ' (' . e($order['customer_email']) . ')</p>'
                    . '<p><strong>Plan:</strong> ' . e($order['plan_name']) . '</p>'
                    . '<p><strong>Amount:</strong> ' . e(money($order['amount'])) . '</p>'
                    . '<p><strong>Transaction:</strong> ' . e($order['gateway_txn_id'] ?? 'Not provided') . '</p>'
                    . '<p><strong>Payment status:</strong> ' . e($order['status']) . '</p>',
                'admin:payment-success:order' . $orderId
            );
        });
    }

    public static function paymentFailed(int $orderId): void
    {
        self::safe(function () use ($orderId) {
            $o = DB::one('SELECT o.*, u.name AS user_name, u.email AS user_email, p.name AS plan_name FROM orders o JOIN users u ON u.id=o.user_id JOIN plans p ON p.id=o.plan_id WHERE o.id=?', [$orderId]);
            if (!$o) { return; }
            $snapshot = json_decode((string) $o['snapshot'], true);
            $customerEmail = $snapshot['customer']['email'] ?? $o['user_email'];
            $retry = $o['type'] === 'renewal' && $o['subscription_id'] ? url('/account/renew/' . $o['subscription_id']) : url('/checkout/' . $o['plan_id']);
            EmailService::send((int) $o['user_id'], $customerEmail, 'payment_failed', 'Payment failed for ' . $o['plan_name'],
                EmailService::compose('Your payment did not go through', '<p>We could not complete your payment of <strong>' . e(money($o['amount'])) . '</strong> for <strong>' . e($o['plan_name']) . '</strong>. No subscription was created and you were not charged for this attempt (or the amount will be returned by your bank).</p>', ['label' => 'Try again', 'url' => $retry]),
                'payment_failed:order' . $orderId);
        });
        self::safe(function () use ($orderId) {
            $order = DB::one(
                'SELECT o.order_no, o.amount, o.status, p.name AS plan_name, u.name AS customer_name, u.email AS customer_email
                 FROM orders o JOIN users u ON u.id=o.user_id JOIN plans p ON p.id=o.plan_id WHERE o.id=?',
                [$orderId]
            );
            if (!$order) { throw new \RuntimeException('Failed payment notification data could not be found.'); }
            self::sendAdminEvent(
                'admin_payment',
                'Payment failed: ' . $order['order_no'],
                'Payment failed',
                '<p><strong>Order:</strong> ' . e($order['order_no']) . '</p>'
                    . '<p><strong>Customer:</strong> ' . e($order['customer_name']) . ' (' . e($order['customer_email']) . ')</p>'
                    . '<p><strong>Plan:</strong> ' . e($order['plan_name']) . '</p>'
                    . '<p><strong>Amount:</strong> ' . e(money($order['amount'])) . '</p>'
                    . '<p><strong>Order status:</strong> ' . e($order['status']) . '</p>',
                'admin:payment-failed:order' . $orderId
            );
        });
    }

    public static function refundRecorded(int $orderId): bool
    {
        try {
            $order = DB::one(
                "SELECT o.id, o.user_id, o.order_no, o.amount, u.email AS user_email,
                        pay.refund_reference, pay.refunded_at
                 FROM orders o
                 JOIN users u ON u.id=o.user_id
                 JOIN payments pay ON pay.order_id=o.id AND pay.status='refunded'
                 WHERE o.id=?
                 ORDER BY pay.id DESC LIMIT 1",
                [$orderId]
            );
            if (!$order) {
                throw new \RuntimeException('Refund email data could not be found.');
            }
            self::sendAdminEvent(
                'admin_payment',
                'Refund recorded: ' . $order['order_no'],
                'Refund recorded',
                '<p><strong>Order:</strong> ' . e($order['order_no']) . '</p>'
                    . '<p><strong>Customer email:</strong> ' . e($order['user_email']) . '</p>'
                    . '<p><strong>Refund amount:</strong> ' . e(money($order['amount'])) . '</p>'
                    . '<p><strong>Refund reference:</strong> ' . e($order['refund_reference']) . '</p>'
                    . '<p><strong>Order status:</strong> Refunded</p>',
                'admin:refund:order' . $orderId
            );
            $body = '<p>A refund has been recorded for order <strong>' . e($order['order_no']) . '</strong>.</p>'
                . '<p>Refund amount: <strong>' . e(money($order['amount'])) . '</strong><br>'
                . 'Refund reference: <strong>' . e($order['refund_reference']) . '</strong></p>'
                . '<p>Your subscription access has been canceled. The order status will automatically change to Canceled 12 hours after the refund was recorded.</p>';
            return EmailService::send(
                (int) $order['user_id'],
                $order['user_email'],
                'refund',
                'Refund recorded for order ' . $order['order_no'],
                EmailService::compose('Refund recorded', $body, ['label' => 'View my account', 'url' => url('/account')]),
                'refund:order' . $orderId
            );
        } catch (\Throwable $e) {
            Logger::error('refund email failed: ' . $e->getMessage(), ['order_id' => $orderId]);
            return false;
        }
    }

    public static function orderStatusChanged(int $orderId, string $previousStatus, string $status): bool
    {
        try {
            $order = DB::one(
                'SELECT o.id, o.user_id, o.order_no, o.amount, o.updated_at, u.email AS user_email
                 FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=?',
                [$orderId]
            );
            if (!$order) {
                throw new \RuntimeException('Order status email data could not be found.');
            }
            $previousLabel = ucfirst(str_replace('_', ' ', $previousStatus));
            $statusLabel = ucfirst(str_replace('_', ' ', $status));
            $body = '<p>The status of order <strong>' . e($order['order_no']) . '</strong> has changed.</p>'
                . '<p>Previous status: <strong>' . e($previousLabel) . '</strong><br>'
                . 'Current status: <strong>' . e($statusLabel) . '</strong><br>'
                . 'Order amount: <strong>' . e(money($order['amount'])) . '</strong></p>'
                . '<p>Contact support if you have questions about this update.</p>';
            $refKey = 'order_status:' . $orderId . ':' . $previousStatus . ':' . $status . ':' . $order['updated_at'];
            self::sendAdminEvent(
                'admin_order_status',
                'Order status: ' . $order['order_no'] . ' is now ' . $statusLabel,
                'Order status changed',
                '<p><strong>Order:</strong> ' . e($order['order_no']) . '</p>'
                    . '<p><strong>Previous status:</strong> ' . e($previousLabel) . '</p>'
                    . '<p><strong>Current status:</strong> ' . e($statusLabel) . '</p>'
                    . '<p><strong>Amount:</strong> ' . e(money($order['amount'])) . '</p>',
                'admin:order-status:' . $orderId . ':' . $previousStatus . ':' . $status . ':' . $order['updated_at']
            );
            return EmailService::send(
                (int) $order['user_id'],
                $order['user_email'],
                'order_status',
                'Order status update: ' . $order['order_no'],
                EmailService::compose('Order status updated', $body, ['label' => 'View my account', 'url' => url('/account')]),
                $refKey
            );
        } catch (\Throwable $e) {
            Logger::error('order status email failed: ' . $e->getMessage(), ['order_id' => $orderId]);
            return false;
        }
    }

    public static function reminder(int $subId, int $days): void
    {
        self::safe(function () use ($subId, $days) {
            $s = self::subRow($subId); if (!$s) { return; }
            $when = $days === 1 ? 'tomorrow' : "in {$days} days";
            EmailService::send((int) $s['user_id'], $s['user_email'], "reminder_{$days}d", "Your {$s['plan_name']} subscription expires {$when}",
                EmailService::compose('Your subscription expires ' . $when, '<p>Your <strong>' . e($s['plan_name']) . '</strong> subscription ends on <strong>' . e(fdate($s['end_date'])) . '</strong>. Renew now so you do not lose any days.</p>', ['label' => 'Renew now', 'url' => url('/account/renew/' . $subId)]),
                "reminder_{$days}d:sub{$subId}:{$s['end_date']}");
        });
    }

    public static function graceStarted(int $subId): void
    {
        self::safe(function () use ($subId) {
            $s = self::subRow($subId); if (!$s) { return; }
            EmailService::send((int) $s['user_id'], $s['user_email'], 'grace_started', "{$s['plan_name']} has entered the grace period",
                EmailService::compose('Your subscription is in its grace period', '<p>Your <strong>' . e($s['plan_name']) . '</strong> subscription ended on ' . e(fdate($s['end_date'])) . '. You still have access until <strong>' . e(fdate($s['grace_end_date'])) . '</strong>. Renew before then and you will not lose any days.</p>', ['label' => 'Renew now', 'url' => url('/account/renew/' . $subId)]),
                "grace_start:sub{$subId}:{$s['end_date']}");
        });
    }

    public static function graceEnding(int $subId): void
    {
        self::safe(function () use ($subId) {
            $s = self::subRow($subId); if (!$s) { return; }
            EmailService::send((int) $s['user_id'], $s['user_email'], 'grace_ending', "Last day tomorrow: {$s['plan_name']}",
                EmailService::compose('Your grace period ends tomorrow', '<p>Your access to <strong>' . e($s['plan_name']) . '</strong> ends after <strong>' . e(fdate($s['grace_end_date'])) . '</strong>. Renew today to keep your subscription continuous.</p>', ['label' => 'Renew now', 'url' => url('/account/renew/' . $subId)]),
                "grace_end:sub{$subId}:{$s['grace_end_date']}");
        });
    }

    public static function expired(int $subId): void
    {
        self::safe(function () use ($subId) {
            $s = self::subRow($subId); if (!$s) { return; }
            EmailService::send((int) $s['user_id'], $s['user_email'], 'expired', "{$s['plan_name']} has expired",
                EmailService::compose('Your subscription has expired', '<p>Your <strong>' . e($s['plan_name']) . '</strong> subscription has expired and access has been removed. You can renew any time and your new term will start from the day you pay.</p>', ['label' => 'Renew subscription', 'url' => url('/account/renew/' . $subId)]),
                "expired:sub{$subId}:{$s['grace_end_date']}");
        });
    }

    /** FR-CRON-02: 7-day and 1-day expiry reminders, and "grace ends tomorrow". */
    public static function runReminders(): array
    {
        $n = ['7d' => 0, '1d' => 0, 'grace_end' => 0];
        foreach ([7, 1] as $d) {
            foreach (DB::all("SELECT id FROM subscriptions WHERE status='active' AND end_date = DATE_ADD(CURDATE(), INTERVAL ? DAY)", [$d]) as $r) {
                self::reminder((int) $r['id'], $d); $n["{$d}d"]++;
            }
        }
        foreach (DB::all("SELECT id FROM subscriptions WHERE status IN ('active','grace') AND grace_end_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND end_date < CURDATE()") as $r) {
            self::graceEnding((int) $r['id']); $n['grace_end']++;
        }
        return $n;
    }
}
