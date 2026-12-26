<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Controller, Logger, Validator};
use App\Models\Plan;
use App\Services\{EmailService, HostingLandingPages, ProjectEnquiryRepository, Recaptcha, SettingsService};

final class SparkTrialController extends Controller
{
    private const PATH = '/web-hosting/spark-trial';
    private const TYPES = ['individual' => 'Individual / freelancer / student', 'business' => 'Business / proprietor'];
    private const PURPOSES = ['portfolio' => 'Personal portfolio / online resume', 'business' => 'Small business website', 'creative' => 'Creative work / artist / musician', 'blog' => 'Blog or personal profile', 'other' => 'Other small informational website'];
    private const SOURCES = ['' => 'Prefer not to say', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'x' => 'X (Twitter)', 'google' => 'Google Search', 'referral' => 'Recommendation / referral', 'other' => 'Other'];
    private const REGISTRATION = ['none' => 'Not registered / not applicable', 'gst' => 'GST registration', 'udyam' => 'Udyam registration', 'shop-act' => 'Shop Act registration', 'other' => 'Other registration'];

    private function available(): bool
    {
        try {
            return HostingLandingPages::starterOffer(Plan::active()) !== [];
        } catch (\PDOException $e) {
            Logger::warning('Spark trial plan availability could not be verified');
            return false;
        }
    }

    // Only these fixed platform values may survive form navigation. Never carry raw query text.
    private function campaignSource(): string
    {
        $queryKeys = array_map(
            static fn(string $part): string => urldecode(explode('=', $part, 2)[0]),
            explode('&', (string) ($_SERVER['QUERY_STRING'] ?? ''))
        );
        foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $key) {
            if (count(array_keys($queryKeys, $key, true)) !== 1) { return ''; }
        }
        $source = $_GET['utm_source'] ?? null;
        return (($_GET['utm_campaign'] ?? null) === 'spark_trial_2027'
            && ($_GET['utm_medium'] ?? null) === 'organic_social'
            && in_array($source, ['instagram', 'facebook', 'linkedin', 'x'], true)) ? $source : '';
    }

    private function campaignPath(): string
    {
        $source = $this->campaignSource();
        return self::PATH . ($source === '' ? '' : '?utm_source=' . $source . '&utm_medium=organic_social&utm_campaign=spark_trial_2027');
    }

    public function form(): void
    {
        header('Cache-Control: private, no-store');
        $available = $this->available();
        $savedAt = (int) ($_SESSION['pml_spark_trial_saved_at'] ?? 0);
        unset($_SESSION['pml_spark_trial_saved_at']);
        $trialSaved = $savedAt > 0 && $savedAt <= time() && time() - $savedAt <= 300;
        // Visible and editable self-reported source is separate from the fixed URL campaign.
        // No extra tracking cookie, raw URL, or submitted form data is sent to analytics.
        $suggestedSource = $this->campaignSource();
        if (isset($_SESSION['_old']['source']) && is_string($_SESSION['_old']['source']) && array_key_exists($_SESSION['_old']['source'], self::SOURCES)) {
            $suggestedSource = $_SESSION['_old']['source'];
        }
        $this->view('store/spark-trial', [
            'title' => '15-Day Free Web Hosting Trial in India',
            'nav' => 'web-hosting',
            'canonicalUrl' => self::PATH,
            'metaDescription' => 'Request a manually reviewed 15-day Spark website hosting trial in India. No upfront payment or automatic charge. Domain and website setup are separate.',
            'available' => $available,
            'trialSaved' => $trialSaved,
            'types' => self::TYPES,
            'purposes' => self::PURPOSES,
            'registrationTypes' => self::REGISTRATION,
            'sources' => self::SOURCES,
            'suggestedSource' => $suggestedSource,
            'trialAction' => $this->campaignPath(),
            'taxNote' => $available && SettingsService::taxEnabled() ? (SettingsService::taxMode() === 'inclusive' ? 'Prices include GST.' : 'GST is calculated at checkout.') : null,
        ]);
    }

    public function submit(): void
    {
        header('Cache-Control: private, no-store');
        if (!$this->available()) {
            flash('warning', 'The Spark annual offer is currently unavailable. Please check again later.');
            redirect(self::PATH);
        }
        $data = [
            'name' => $this->post('name'),
            'email' => strtolower($this->post('email')),
            'phone' => $this->post('phone'),
            'type' => $this->post('type'),
            'company' => $this->post('company'),
            'city' => $this->post('city'),
            'state' => $this->post('state'),
            'purpose' => $this->post('purpose'),
            'registration_type' => $this->post('registration_type', 'none'),
            'agreement' => $this->post('agreement'),
            'source' => $this->post('source'),
        ];
        $errors = [];
        if ($data['name'] === '' || mb_strlen($data['name']) > 100) { $errors['name'] = 'Enter your name (max 100 characters).'; }
        if (mb_strlen($data['email']) > 150 || !Validator::email($data['email'])) { $errors['email'] = 'Enter a valid email address.'; }
        if (!preg_match('/^\+?[0-9().\-\s]{7,24}$/D', $data['phone']) || preg_match_all('/[0-9]/', $data['phone']) < 7 || preg_match_all('/[0-9]/', $data['phone']) > 15) { $errors['phone'] = 'Enter a valid mobile number.'; }
        if (!isset(self::TYPES[$data['type']])) { $errors['type'] = 'Choose an applicant type.'; }
        if (mb_strlen($data['company']) > 150 || ($data['type'] === 'business' && $data['company'] === '')) { $errors['company'] = 'Enter your business name (max 150 characters).'; }
        if ($data['city'] === '' || mb_strlen($data['city']) > 100) { $errors['city'] = 'Enter your city (max 100 characters).'; }
        if ($data['state'] === '' || mb_strlen($data['state']) > 100) { $errors['state'] = 'Enter your state (max 100 characters).'; }
        if (!isset(self::PURPOSES[$data['purpose']])) { $errors['purpose'] = 'Choose your intended website purpose.'; }
        if (!isset(self::REGISTRATION[$data['registration_type']])) { $errors['registration_type'] = 'Choose an available registration type.'; }
        if (!array_key_exists($data['source'], self::SOURCES)) { $errors['source'] = 'Choose a listed source or prefer not to say.'; $data['source'] = ''; }
        if ($data['agreement'] !== '1') { $errors['agreement'] = 'Please confirm the trial conditions and policies.'; }
        if ($this->post('website') !== '') { $errors['form'] = 'We could not submit this application. Please try again.'; }
        if ((int) ($_SESSION['spark_trial_last_saved'] ?? 0) > time() - 300) { $errors['form'] = 'An application was recently saved from this session. Please wait for our review before submitting again.'; }
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) { $errors['captcha'] = Recaptcha::errorMessage(); }
        if ($errors) {
            set_errors($errors);
            // Keep only known, bounded text fields; never persist arbitrary POST or document numbers.
            unset($data['agreement']);
            $_SESSION['_old'] = array_map(static fn(string $v): string => mb_substr($v, 0, 150), $data);
            redirect($this->campaignPath() . '#trial-application');
        }
        $details = 'Status: Pending manual review (not activated)' . "\n"
            . 'Applicant: ' . self::TYPES[$data['type']] . "\n"
            . 'Location: ' . $data['city'] . ', ' . $data['state'] . ', India' . "\n"
            . 'Intended website: ' . self::PURPOSES[$data['purpose']] . "\n"
            . 'Registration type: ' . self::REGISTRATION[$data['registration_type']] . "\n"
            . 'How heard about us: ' . self::SOURCES[$data['source']] . "\n"
            . 'Accepted trial conditions and linked policies on submission.';
        try {
            ProjectEnquiryRepository::append([
                'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'],
                'company' => $data['company'], 'service' => 'spark-trial', 'budget' => '', 'details' => $details,
            ]);
        } catch (\Throwable $e) {
            Logger::error('Spark trial application could not be saved');
            set_errors(['form' => 'We could not save your application. Please try again or contact support.']);
            unset($data['agreement']);
            $_SESSION['_old'] = $data;
            redirect($this->campaignPath() . '#trial-application');
        }
        $_SESSION['spark_trial_last_saved'] = time();
        // One-time marker for the next trial GET; persistence succeeded regardless of notification transport.
        $_SESSION['pml_spark_trial_saved_at'] = time();
        unset($_SESSION['_old']);
        $body = '<p><strong>Pending manual review. Do not activate until eligibility and contact details are checked.</strong></p>'
            . '<p><strong>Name:</strong> ' . e($data['name']) . '</p>'
            . '<p><strong>Email:</strong> ' . e($data['email']) . '</p>'
            . '<p><strong>Mobile:</strong> ' . e($data['phone']) . '</p>'
            . '<p><strong>Business:</strong> ' . e($data['company'] ?: 'Not applicable') . '</p>'
            . '<p>' . nl2br(e($details), false) . '</p>';
        try {
            $sent = EmailService::sendToMany(null, ['info@papermuglab.com'], 'spark_trial_application', 'New Spark trial application — pending review', EmailService::compose('New Spark trial application', $body));
            $mailReady = EmailService::isTransportConfigured();
        } catch (\Throwable $e) {
            $sent = $mailReady = false;
            Logger::error('Spark trial application email notification failed');
        }
        if (!$sent || !$mailReady) {
            flash('warning', 'Your trial application was saved. Email notification could not be confirmed; please contact support if you need a response soon. No hosting has been activated.');
        } else {
            flash('success', 'Your trial application has been received and is pending manual review. No hosting has been activated.');
        }
        redirect($this->campaignPath() . '#trial-application');
    }
}
