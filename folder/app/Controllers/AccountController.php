<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, Controller, Paginator, Validator};
use App\Models\{Order, Subscription, User};
use App\Services\{ActivityLog, InvoiceService, SubscriptionService};
use DateTimeImmutable as D;

final class AccountController extends Controller
{
    public function dashboard(): void
    {
        $today = new D('today');
        $subs = array_map(function ($s) use ($today) {
            $eff = SubscriptionService::effectiveStatus($s, $today);
            return $s + ['eff_status' => $eff, 'days_left' => SubscriptionService::daysLeft($s, $today), 'renew' => SubscriptionService::renewalState($s, $today),
                         'has_access' => in_array($eff, ['active', 'grace'], true)];
        }, Subscription::forUser(Auth::id()));
        $this->view('account/dashboard', ['title' => 'My subscriptions', 'subs' => $subs, 'nav' => 'dashboard']);
    }

    public function history(): void
    {
        $uid = Auth::id();
        $pg = new Paginator(Order::countForUser($uid), $this->page(), 10);
        $this->view('account/history', ['title' => 'Purchase history', 'orders' => Order::historyForUser($uid, $pg->perPage, $pg->offset), 'pg' => $pg, 'nav' => 'history']);
    }

    public function invoice(string $id): void
    {
        $inv = InvoiceService::findForUser((int) $id, Auth::id());   // ownership enforced in SQL
        if (!$inv) { abort(404); }
        InvoiceService::stream($inv);
    }

    public function profile(): void
    {
        $this->view('account/profile', ['title' => 'My profile', 'user' => Auth::user(), 'states' => User::states(), 'nav' => 'profile']);
    }

    public function updateProfile(): void
    {
        $d = [];
        foreach (['name', 'phone', 'address', 'city', 'state_code', 'postal_code'] as $k) { $d[$k] = $this->post($k); }
        $d['gst_no'] = strtoupper($this->post('gst_no'));
        $err = [];
        if ($d['name'] === '' || mb_strlen($d['name']) > 100) { $err['name'] = 'Enter your name (max 100 characters).'; }
        if (!Validator::phone($d['phone'])) { $err['phone'] = 'Phone must be 10 to 15 digits, numbers only.'; }
        if (mb_strlen($d['address']) > 255) { $err['address'] = 'Address is too long (max 255).'; }
        if (mb_strlen($d['city']) > 100) { $err['city'] = 'City is too long (max 100).'; }
        if ($d['state_code'] === '' || !User::state($d['state_code'])) { $err['state_code'] = 'Select your billing state.'; }
        if ($d['postal_code'] !== '' && !preg_match('/^[1-9][0-9]{5}$/', $d['postal_code'])) { $err['postal_code'] = 'Enter a valid 6-digit PIN code.'; }
        if ($d['gst_no'] !== '' && ($e = Validator::gstin($d['gst_no'], $d['state_code']))) { $err['gst_no'] = $e; }
        if ($err) { set_errors($err); $this->remember(); redirect('/account/profile'); }

        User::updateProfile(Auth::id(), $d);
        ActivityLog::log(Auth::id(), 'profile updated');
        flash('success', 'Profile updated.');
        redirect('/account/profile');
    }

    public function passwordForm(): void { $this->view('account/password', ['title' => 'Change password', 'nav' => 'password']); }

    public function updatePassword(): void
    {
        $cur = (string) ($_POST['current_password'] ?? ''); $new = (string) ($_POST['password'] ?? ''); $new2 = (string) ($_POST['password_confirmation'] ?? '');
        $err = [];
        if (!password_verify($cur, Auth::user()['password_hash'])) { $err['current_password'] = 'Current password is incorrect.'; }
        if ($e = Validator::password($new)) { $err['password'] = $e; }
        elseif ($new !== $new2) { $err['password_confirmation'] = 'Passwords do not match.'; }
        if ($err) { set_errors($err); redirect('/account/password'); }
        User::setPassword(Auth::id(), $new);
        session_regenerate_id(true);
        ActivityLog::log(Auth::id(), 'password changed');
        flash('success', 'Password changed.');
        redirect('/account/password');
    }
}
