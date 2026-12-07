<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\{Auth, Controller, Database as DB, Paginator};
use App\Models\{Subscription, User};
use App\Services\{ActivityLog, InvoiceService, NotificationService};

final class CustomerController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $pg = new Paginator(User::adminCount($q), $this->page(), 15);
        $this->view('admin/customers/index', ['title' => 'Customers', 'nav' => 'customers', 'users' => User::adminSearch($q, $pg->perPage, $pg->offset), 'pg' => $pg, 'q' => $q], 'admin');
    }

    public function show(string $id): void
    {
        $u = User::find((int) $id);
        if (!$u || $u['role'] !== 'user') { abort(404); }
        $this->view('admin/customers/show', [
            'title' => $u['name'], 'nav' => 'customers', 'u' => $u, 'state' => User::state($u['state_code']),
            'subs' => Subscription::forAdminUser((int) $u['id']),
            'payments' => DB::all('SELECT p.*, o.order_no FROM payments p JOIN orders o ON o.id=p.order_id WHERE o.user_id=? ORDER BY p.id DESC LIMIT 50', [$u['id']]),
        ], 'admin');
    }

    public function setStatus(string $id): void
    {
        $u = User::find((int) $id);
        if (!$u || $u['role'] !== 'user') { abort(404); }
        $new = $this->post('status') === 'blocked' ? 'blocked' : 'active';
        User::setStatus((int) $u['id'], $new);
        ActivityLog::log(Auth::id(), "customer #{$u['id']} set to {$new}");
        flash('success', 'Customer ' . ($new === 'blocked' ? 'blocked' : 'unblocked') . '.');
        redirect('/admin/customers/' . $u['id']);
    }

    public function sendPasswordReset(string $id): void
    {
        $u = User::find((int) $id);
        if (!$u || $u['role'] !== 'user') { abort(404); }
        if ($u['status'] !== 'active') {
            flash('danger', 'Password reset links can only be sent to active customers.');
            redirect('/admin/customers/' . $u['id']);
        }

        $recent = (int) DB::value('SELECT COUNT(*) FROM password_resets WHERE user_id=? AND created_at > (NOW() - INTERVAL 1 HOUR)', [$u['id']]);
        if ($recent >= 3) {
            flash('danger', 'A password reset was already requested recently. Try again later.');
            redirect('/admin/customers/' . $u['id']);
        }

        $token = bin2hex(random_bytes(32));
        DB::transaction(function () use ($u, $token): void {
            DB::run('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$u['id']]);
            DB::run('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?,?,?)',
                [$u['id'], hash('sha256', $token), date('Y-m-d H:i:s', time() + 3600)]);
        });

        $sent = NotificationService::passwordReset($u, url('/reset-password/' . $token), 'php_mail');
        if (!$sent) {
            DB::run('UPDATE password_resets SET used_at = NOW() WHERE token_hash = ?', [hash('sha256', $token)]);
            ActivityLog::log(Auth::id(), "customer #{$u['id']} password reset email failed");
            flash('danger', 'The reset link could not be emailed. Check mail settings and try again.');
            redirect('/admin/customers/' . $u['id']);
        }
        ActivityLog::log(Auth::id(), "password reset link sent to customer #{$u['id']}");
        flash('success', 'A one-time password reset link was sent to the customer.');
        redirect('/admin/customers/' . $u['id']);
    }

    public function cancelSubscription(string $id): void
    {
        $sub = Subscription::find((int) $id) ?? abort(404);
        $note = $this->post('note');
        if ($note === '' || mb_strlen($note) > 255) { flash('danger', 'A cancellation note (max 255 characters) is required.'); redirect('/admin/customers/' . $sub['user_id']); }
        Subscription::cancel((int) $sub['id'], $note);
        ActivityLog::log(Auth::id(), "subscription #{$sub['id']} cancelled: {$note}");
        flash('success', 'Subscription cancelled.');
        redirect('/admin/customers/' . $sub['user_id']);
    }

    public function invoice(string $id): void
    {
        InvoiceService::stream(InvoiceService::find((int) $id) ?? abort(404));
    }
}
