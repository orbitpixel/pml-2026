<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\{Auth, Controller, Database as DB, Paginator};
use App\Models\{Order, Plan};
use App\Services\{ActivityLog, PaymentService, SettingsService};

final class OrderController extends Controller
{
    public function orders(): void
    {
        $f = ['status' => (string) ($_GET['status'] ?? ''), 'plan_id' => (string) ($_GET['plan_id'] ?? ''), 'from' => (string) ($_GET['from'] ?? ''), 'to' => (string) ($_GET['to'] ?? '')];
        $pg = new Paginator(Order::adminCount($f), $this->page(), 20);
        $this->view('admin/orders', ['title' => 'Orders', 'nav' => 'orders', 'orders' => Order::adminList($f, $pg->perPage, $pg->offset), 'pg' => $pg, 'f' => $f, 'plans' => Plan::search('', '', 200, 0)], 'admin');
    }

    public function details(string $orderNo): void
    {
        $order = Order::adminFindByNo($orderNo);
        if (!$order) { abort(404, 'Order not found.'); }
        $snapshot = json_decode((string) $order['snapshot'], true);
        $customer = is_array($snapshot) && is_array($snapshot['customer'] ?? null) ? $snapshot['customer'] : [];
        $this->view('admin/order-details', [
            'title' => 'Order ' . $order['order_no'],
            'nav' => 'orders',
            'order' => $order,
            'snapshot' => is_array($snapshot) ? $snapshot : [],
            'customer' => $customer,
            'payments' => Order::paymentsForOrder((int) $order['id']),
        ], 'admin');
    }

    public function updateStatus(string $orderNo): void
    {
        $order = Order::adminFindByNo($orderNo);
        if (!$order) { abort(404, 'Order not found.'); }

        $status = $this->post('status');
        if ($status === 'on_hold') {
            $result = PaymentService::setAdminOrderStatus((int) $order['id'], (int) (Auth::id() ?? 0), 'pending');
            ActivityLog::log(Auth::id(), "order {$orderNo} set to On Hold (stored as pending)");
            if ($result !== null) {
                $this->statusEmailFlash($result, 'Order set to On Hold (stored as Pending). Active subscription access, if any, was canceled.');
            } elseif ($order['status'] === 'pending') {
                flash('success', 'Order remains Pending (On Hold).');
            } else {
                flash('danger', 'The order status changed; refresh and try again.');
            }
        } elseif (in_array($status, ['pending', 'cancelled'], true)) {
            $result = PaymentService::setAdminOrderStatus((int) $order['id'], (int) (Auth::id() ?? 0), $status);
            if ($result !== null) {
                $this->statusEmailFlash($result, $status === 'pending'
                    ? 'Order set to Pending. Active subscription access, if any, was canceled.'
                    : 'Order canceled. Active subscription access, if any, was canceled.');
            } elseif ($order['status'] === $status) {
                flash('success', $status === 'pending'
                    ? 'Order set to Pending. Active subscription access, if any, was canceled.'
                    : 'Order canceled. Active subscription access, if any, was canceled.');
            } else {
                flash('danger', 'The order status changed; refresh and try again.');
            }
        } elseif ($status === 'paid') {
            $result = PaymentService::confirmManualPayment((int) $order['id'], (int) (Auth::id() ?? 0));
            if ($result !== null) {
                flash('success', 'Payment confirmed. Subscription and invoice created or restored.');
            } elseif ($order['status'] === 'paid') {
                flash('success', 'Order is already Paid.');
            } else {
                flash('danger', 'The order status changed; refresh and try again.');
            }
        } elseif ($status === 'refunded') {
            $reference = $this->post('refund_reference');
            if (!preg_match('/^[A-Za-z0-9._-]{1,100}$/', $reference)) {
                flash('danger', 'Enter the refund reference from the payment provider (1–100 letters, numbers, dots, underscores, or hyphens).');
                redirect('/admin/orders/' . rawurlencode($orderNo));
            }
            $result = PaymentService::recordRefund((int) $order['id'], (int) (Auth::id() ?? 0), $reference);
            if ($result === null) {
                flash('danger', 'The order is already Refunded or its status changed.');
            } elseif (!$result['email_sent']) {
                flash('warning', 'Refund recorded, but the customer email could not be sent. Check the email logs/settings. The order will still be marked Canceled after 12 hours.');
            } elseif (SettingsService::get('mail_driver', 'log') === 'log') {
                flash('warning', 'Refund recorded. The customer email was written to the log because email delivery is set to Log only. The order will be marked Canceled after 12 hours.');
            } elseif ($result['email_sent']) {
                flash('success', 'Refund recorded and customer email sent. The order will automatically be marked Canceled 12 hours after the refund was recorded.');
            }
        } else {
            flash('danger', 'Choose Pending, On Hold, Paid, Canceled, or Refunded.');
        }
        redirect('/admin/orders/' . rawurlencode($orderNo));
    }

    private function statusEmailFlash(array $result, string $successMessage): void
    {
        if (!$result['email_sent']) {
            flash('warning', 'Order status was updated, but the customer email could not be sent. Check the email logs/settings.');
        } elseif (SettingsService::get('mail_driver', 'log') === 'log') {
            flash('warning', 'Order status was updated. The customer email was written to the log because email delivery is set to Log only.');
        } else {
            flash('success', $successMessage . ' The customer was emailed.');
        }
    }

    public function payments(): void
    {
        $status = in_array($_GET['status'] ?? '', ['success', 'failed', 'pending', 'refunded'], true) ? $_GET['status'] : '';
        $w = $status ? 'WHERE p.status = ?' : ''; $p = $status ? [$status] : [];
        $pg = new Paginator((int) DB::value("SELECT COUNT(*) FROM payments p $w", $p), $this->page(), 20);
        $rows = DB::all("SELECT p.*, o.order_no, u.name AS user_name FROM payments p JOIN orders o ON o.id=p.order_id JOIN users u ON u.id=o.user_id $w ORDER BY p.id DESC LIMIT ? OFFSET ?", [...$p, $pg->perPage, $pg->offset]);
        $this->view('admin/payments', ['title' => 'Payments', 'nav' => 'payments', 'payments' => $rows, 'pg' => $pg, 'status' => $status], 'admin');
    }
}
