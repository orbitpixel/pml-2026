<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Controller, Database as DB, Logger, Validator};
use App\Models\Plan;
use App\Services\{EmailService, HostingLandingPages, Recaptcha, SettingsService};

final class RepublicDayController extends Controller
{
    private const PATH = '/republic-day-offer';
    private const CAMPAIGN = 'spark_republic_day_2027';
    private const START = '2027-01-02T00:00:00+05:30';
    private const END = '2027-01-30T00:00:00+05:30';
    private const SERVICES = ['hosting'=>'₹500/year Spark web hosting', 'wordpress'=>'WordPress hosting', 'development'=>'Website design & development', 'ecommerce'=>'e-commerce website', 'cloud'=>'Cloud hosting', 'other'=>'Other services'];

    public static function campaignPhase(?\DateTimeImmutable $now = null): string
    {
        $now ??= new \DateTimeImmutable();
        return $now < new \DateTimeImmutable(self::START) ? 'upcoming' : ($now >= new \DateTimeImmutable(self::END) ? 'ended' : 'active');
    }

    private function state(): array
    {
        $phase = self::campaignPhase();
        try {
            $offer = HostingLandingPages::starterOffer(Plan::active()) !== [];
            $tax = $offer && SettingsService::taxEnabled() ? (SettingsService::taxMode() === 'inclusive' ? 'Prices include GST.' : 'GST is calculated at checkout.') : '';
        } catch (\Throwable $e) {
            Logger::warning('Republic Day offer availability could not be verified');
            $offer = false;
            $tax = '';
        }
        return [$phase, $offer, $tax];
    }

    private function attribution(): array
    {
        $source = $_GET['utm_source'] ?? '';
        $medium = $_GET['utm_medium'] ?? '';
        $campaign = $_GET['utm_campaign'] ?? '';
        $keys = array_map(static fn($part) => urldecode(explode('=', $part, 2)[0]), explode('&', (string) ($_SERVER['QUERY_STRING'] ?? '')));
        foreach (['utm_source','utm_medium','utm_campaign'] as $key) {
            if (count(array_keys($keys, $key, true)) !== 1) return ['', ''];
        }
        return $campaign === self::CAMPAIGN && $medium === 'organic_social' && in_array($source, ['instagram','facebook','linkedin','x'], true) ? [$source, $medium] : ['', ''];
    }

    private function path(): string
    {
        [$source, $medium] = $this->attribution();
        return self::PATH . ($source ? '?utm_source=' . $source . '&utm_medium=' . $medium . '&utm_campaign=' . self::CAMPAIGN : '');
    }

    public function form(): void
    {
        header('Cache-Control: private, no-store');
        header('Referrer-Policy: no-referrer');
        [$phase,$offer,$tax] = $this->state();
        $savedAt = (int) ($_SESSION['pml_republic_saved'] ?? 0);
        unset($_SESSION['pml_republic_saved']);
        $saved = $savedAt > 0 && $savedAt <= time() && time() - $savedAt <= 300;
        $this->view('store/republic-day', [
            'title' => 'Republic Day 2027 Web Hosting Offer',
            'metaDescription' => 'Celebrate Republic Day with Paper Mug Lab. Explore a 15-day Spark hosting trial and an annual hosting plan, subject to availability and approval.',
            'phase' => $phase, 'offer' => $offer, 'available' => $phase === 'active' && $offer,
            'taxNote' => $tax, 'trialSaved' => $saved, 'services' => self::SERVICES,
            'action' => $this->path(), 'start' => self::START, 'end' => self::END,
        ], 'republic-day');
    }

    public function submit(): void
    {
        header('Cache-Control: private, no-store');
        [$phase, $offer] = $this->state();
        if ($phase !== 'active' || !$offer) {
            flash('warning', 'The Republic Day campaign is not accepting applications at this time.');
            redirect(self::PATH . '#claim');
        }
        $data = ['name'=>$this->post('name'), 'email'=>strtolower($this->post('email')), 'phone'=>$this->post('phone'), 'company'=>$this->post('company'), 'service'=>$this->post('service'), 'details'=>$this->post('details')];
        $errors = [];
        if ($data['name'] === '' || mb_strlen($data['name']) > 100) $errors['name'] = 'Enter a name of up to 100 characters.';
        if (mb_strlen($data['email']) > 150 || !Validator::email($data['email'])) $errors['email'] = 'Enter a valid email address.';
        if (!preg_match('/^\+?[0-9().\-\s]{7,24}$/D', $data['phone']) || preg_match_all('/[0-9]/', $data['phone']) < 7 || preg_match_all('/[0-9]/', $data['phone']) > 15) $errors['phone'] = 'Enter a valid phone number.';
        if (mb_strlen($data['company']) > 150) $errors['company'] = 'Use at most 150 characters.';
        if (!isset(self::SERVICES[$data['service']])) $errors['service'] = 'Choose a service.';
        if (mb_strlen($data['details']) > 1500) $errors['details'] = 'Use at most 1,500 characters.';
        if ($this->post('agreement') !== '1') $errors['agreement'] = 'Please confirm the terms and privacy policy.';
        if ($this->post('website') !== '') $errors['form'] = 'Unable to submit. Please try again.';
        if (time() - (int) ($_SESSION['republic_last_submit'] ?? 0) < 60) $errors['form'] = 'Please wait before making another request.';
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) $errors['captcha'] = Recaptcha::errorMessage();
        if ($errors) {
            set_errors($errors);
            $_SESSION['_old'] = array_map(static fn($v) => mb_substr($v, 0, 1500), $data);
            redirect($this->path() . '#claim');
        }

        [$source, $medium] = $this->attribution();
        try {
            $id = DB::insert('INSERT INTO republic_day_leads (campaign, name, email, phone, company, service, details, utm_source, utm_medium, consent_at) VALUES (?,?,?,?,?,?,?,?,?,CURRENT_TIMESTAMP)', [self::CAMPAIGN, $data['name'], $data['email'], $data['phone'], $data['company'], $data['service'], $data['details'], $source, $medium]);
        } catch (\PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                flash('warning', 'If this email has already been used for a request, our team will review the existing request. Contact support for updates.');
            } else {
                Logger::error('Republic Day lead could not be saved');
                flash('warning', 'Unable to save your request. Please try again or contact support.');
            }
            redirect($this->path() . '#claim');
        }
        $_SESSION['republic_last_submit'] = time();
        $_SESSION['pml_republic_saved'] = time();
        $body = '';
        foreach ($data as $key => $value) $body .= '<p><strong>' . e(ucfirst($key)) . ':</strong> ' . nl2br(e($value), false) . '</p>';
        $body .= '<p>Campaign: Republic Day 2027. Source: ' . e($source ?: 'Not supplied') . '. Pending manual review; no hosting activated.</p>';
        try {
            $sent = EmailService::send(null, 'info@papermuglab.com', 'republic_day_lead', 'Republic Day enquiry #' . $id, EmailService::compose('New Republic Day enquiry', $body), 'republic-lead-' . $id);
            if (!$sent) Logger::warning('Republic Day lead stored; admin notification failed', ['id'=>$id]);
            // Confirm receipt, not purchase or activation. No customer data in the email body.
            $confirmed = EmailService::send(null, $data['email'], 'republic_day_confirmation', 'We received your Republic Day enquiry', EmailService::compose('Your request is in review', '<p>Thank you for contacting Paper Mug Lab. Our team will review your request and confirm eligibility, pricing and next steps. No payment has been taken and hosting has not been activated.</p>'), 'republic-confirm-' . $id);
            if (!$confirmed) Logger::warning('Republic Day lead stored; confirmation failed', ['id'=>$id]);
        } catch (\Throwable $e) {
            Logger::warning('Republic Day lead stored; email notification exception', ['id'=>$id]);
        }
        redirect($this->path() . '#claim');
    }
}
