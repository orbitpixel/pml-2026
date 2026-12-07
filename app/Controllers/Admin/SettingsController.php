<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\{Auth, Controller, Validator};
use App\Models\User;
use App\Services\{ActivityLog, SettingsService};

final class SettingsController extends Controller
{
    public function index(): void
    {
        $settings = SettingsService::all();
        $this->view('admin/settings', [
            'title' => 'Settings', 'nav' => 'settings', 's' => $settings, 'states' => User::states(),
        ], 'admin');
    }

    public function update(): void
    {
        $p = fn(string $k) => $this->post($k);
        $v = [
            'business_name' => $p('business_name'), 'business_address' => $p('business_address'), 'business_state_code' => $p('business_state_code'),
            'business_gst_no' => strtoupper($p('business_gst_no')), 'sac_code' => $p('sac_code'),
            'tax_enabled' => isset($_POST['tax_enabled']) ? '1' : '0', 'tax_rate' => $p('tax_rate'), 'tax_mode' => $p('tax_mode'),
            'grace_days' => $p('grace_days'), 'support_email' => $p('support_email'), 'support_phone' => $p('support_phone'), 'support_hours' => $p('support_hours'),
            'recaptcha_enabled' => isset($_POST['recaptcha_enabled']) ? '1' : '0',
            'cashfree_enabled' => isset($_POST['cashfree_enabled']) ? '1' : '0',
            'paypal_enabled' => '0',   // on hold in Phase 1
            'mail_driver' => $p('mail_driver', SettingsService::get('mail_driver', 'log')),
            'mail_from' => strtolower($p('mail_from', SettingsService::get('mail_from', 'no-reply@example.com'))),
            'mail_from_name' => $p('mail_from_name', SettingsService::get('mail_from_name', 'Subscription Store')),
        ];
        $err = [];
        if ($v['business_name'] === '' || mb_strlen($v['business_name']) > 150) { $err['business_name'] = 'Business name is required (max 150).'; }
        if (mb_strlen($v['business_address']) > 255) { $err['business_address'] = 'Address is too long (max 255).'; }
        if ($v['business_state_code'] !== '' && !User::state($v['business_state_code'])) { $err['business_state_code'] = 'Choose a valid state.'; }
        if ($v['tax_enabled'] === '1' && $v['business_state_code'] === '') { $err['business_state_code'] = 'Business state is required when GST is enabled.'; }
        if ($v['business_gst_no'] !== '' && ($e = Validator::gstin($v['business_gst_no'], $v['business_state_code']))) { $err['business_gst_no'] = $e; }
        if ($v['sac_code'] !== '' && !preg_match('/^[0-9]{4,8}$/', $v['sac_code'])) { $err['sac_code'] = 'SAC code must be 4 to 8 digits.'; }
        if (!preg_match('/^\d{1,2}(\.\d{1,2})?$/', $v['tax_rate']) || (float) $v['tax_rate'] > 100) { $err['tax_rate'] = 'Enter a GST rate between 0 and 100.'; }
        if (!in_array($v['tax_mode'], ['exclusive', 'inclusive'], true)) { $err['tax_mode'] = 'Invalid tax mode.'; }
        if (!ctype_digit($v['grace_days']) || (int) $v['grace_days'] > 365) { $err['grace_days'] = 'Grace days must be a whole number from 0 to 365.'; }
        if ($v['support_email'] !== '' && !Validator::email($v['support_email'])) { $err['support_email'] = 'Enter a valid email.'; }
        if (mb_strlen($v['support_phone']) > 20) { $err['support_phone'] = 'Phone is too long.'; }
        if (mb_strlen($v['support_hours']) > 100) { $err['support_hours'] = 'Support hours text is too long.'; }
        if (!in_array($v['mail_driver'], ['log', 'php_mail'], true)) { $err['mail_driver'] = 'Choose a valid email delivery method.'; }
        if (!Validator::email($v['mail_from'])) { $err['mail_from'] = 'Enter a valid sender email address.'; }
        if ($v['mail_from_name'] === '' || mb_strlen($v['mail_from_name']) > 150) { $err['mail_from_name'] = 'Enter a sender name (max 150 characters).'; }

        $logo = null;
        if (!empty($_FILES['logo']['name']) && ($_FILES['logo']['error'] ?? 0) !== UPLOAD_ERR_NO_FILE) { [$logo, $le] = $this->handleLogo(); if ($le) { $err['logo'] = $le; } }

        if ($err) { set_errors($err); $this->remember(); redirect('/admin/settings'); }
        if ($logo) {
            $old = SettingsService::get('business_logo');
            if ($old && is_file(BASE_PATH . '/public/uploads/' . basename($old))) { @unlink(BASE_PATH . '/public/uploads/' . basename($old)); }
            $v['business_logo'] = $logo;
        }
        SettingsService::setMany($v);
        ActivityLog::log(Auth::id(), 'settings updated');
        flash('success', 'Settings saved. New values apply to future orders; existing invoices are unchanged.');
        redirect('/admin/settings');
    }

    /** @return array{0:?string,1:?string} [stored filename, error] */
    private function handleLogo(): array
    {
        $f = $_FILES['logo'];
        if ($f['error'] !== UPLOAD_ERR_OK) { return [null, 'Upload failed. Try a smaller image.']; }
        if ($f['size'] > 1024 * 1024) { return [null, 'Logo must be 1 MB or smaller.']; }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = ['image/png' => 'png', 'image/jpeg' => 'jpg'][$mime] ?? null;
        if ($ext === null || @getimagesize($f['tmp_name']) === false) { return [null, 'Logo must be a PNG or JPG image.']; }
        $name = 'logo_' . bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], BASE_PATH . '/public/uploads/' . $name)) { return [null, 'Could not save the logo.']; }
        return [$name, null];
    }
}
