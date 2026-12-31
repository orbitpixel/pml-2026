<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Core\Validator;
use App\Models\Plan;
use App\Services\EmailService;
use App\Services\HostingLandingPages;
use App\Services\InsightsRepository;
use App\Services\InsightLikes;
use App\Services\ProjectEnquiryRepository;
use App\Services\PartnershipEnquiryRepository;
use App\Services\Recaptcha;
use App\Services\SettingsService;

final class HomeController extends Controller
{
    public function index(): void
    {
        $hasStarterOffer = false;
        try {
            $hasStarterOffer = HostingLandingPages::starterOffer(Plan::active()) !== [];
        } catch (\PDOException $e) {
            Logger::warning('Homepage starter hosting price could not be verified');
        }

        $this->view('store/marketing-home', [
            'hasStarterOffer' => $hasStarterOffer,
            'title' => 'Web Hosting & Cloud for India and USA',
            'nav' => 'home',
            'metaDescription' => 'Compare affordable web hosting, WordPress-ready plans, cloud servers and application hosting options for small businesses in India and the USA.',
            'serviceSchema' => [
                'name' => 'Hosting, cloud servers and software development',
                'serviceType' => 'Shared web hosting, cloud servers and software development',
            ],
        ]);
    }

    public function legacyPrivacyPolicy(): never { $this->redirectPermanent('/privacy-policy'); }
    public function legacyAiStop(): never { $this->redirectPermanent('/ai-development'); }
    public function legacyGoLive(): never { $this->redirectPermanent('/website-deployment'); }
    public function legacyFixSupport(): never { $this->redirectPermanent('/website-maintenance-support'); }
    public function legacyDiscuss(): never { $this->redirectPermanent('/lets-discuss'); }
    public function legacyPlans(): never { $this->redirectPermanent('/web-hosting'); }
    public function legacyWorks(): never { $this->redirectPermanent('/clients'); }

    private function redirectPermanent(string $path): never
    {
        http_response_code(301);
        header('Location: ' . url($path));
        exit;
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: noindex');
        echo "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: " . url('/sitemap.xml') . "\n";
    }

    public function sitemap(): void
    {
        $paths = [
            '/', '/web-hosting', '/web-hosting/wordpress-hosting', '/web-hosting/starter-hosting', '/web-hosting/spark-trial', '/web-hosting/small-business-hosting', '/web-hosting/php-hosting', '/web-hosting/startup-hosting', '/cloud', '/paas', '/dedicated-server', '/ai-development', '/website-deployment', '/design', '/saas', '/mobility', '/business-communication', '/crm', '/ecommerce', '/blogs', '/partner', '/website-maintenance-support', '/clients', '/work',
            '/about', '/insights', '/lets-discuss', '/report-issue', '/support', '/terms-and-conditions',
            '/refund-policy', '/privacy-policy', '/cookie-policy',
        ];
        if (new \DateTimeImmutable() < new \DateTimeImmutable('2027-01-30T00:00:00+05:30')) { $paths[] = '/republic-day-offer'; }
        $paths[] = '/tools';
        foreach (\App\Services\FreeTools::PAGES as $slug => $tool) { $paths[] = '/tools/' . $slug; }
        foreach (InsightsRepository::all() as $article) {
            $paths[] = '/insights/' . rawurlencode($article['slug']);
        }

        header('Content-Type: application/xml; charset=utf-8');
        header('X-Robots-Tag: noindex');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($paths as $path) {
            echo '  <url><loc>' . htmlspecialchars(url($path), ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>' . "\n";
        }
        echo "</urlset>\n";
    }

    public function tools(): void
    {
        $this->view('store/tools', ['title' => 'Free Website and Developer Tools', 'nav' => 'tools', 'metaDescription' => 'Free DNS, SSL, SEO metadata and JSON utilities for website owners and developers.', 'toolSlug' => '']);
    }

    public function tool(string $slug): void
    {
        $page = \App\Services\FreeTools::PAGES[$slug] ?? null;
        if (!$page) { http_response_code(404); echo 'Tool not found'; return; }
        $this->view('store/tools', ['title' => $page[0], 'nav' => 'tools', 'metaDescription' => $page[1], 'toolSlug' => $slug]);
    }

    public function toolCertificate(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        $last = (int) ($_SESSION['pml_tls_check'] ?? 0);
        if (time() - $last < 10) { http_response_code(429); echo json_encode(['error' => 'Wait 10 seconds before checking again.']); return; }
        $_SESSION['pml_tls_check'] = time();
        $host = $_POST['domain'] ?? '';
        echo json_encode(\App\Services\FreeTools::certificate(is_string($host) ? $host : ''));
    }

    public function plans(): void
    {
        $plans = array_map(fn($p) => $p + ['feature_list' => Plan::featureList($p['features'])], Plan::active());
        $this->view('store/index', [
            'title' => 'Subscription Plans', 'nav' => 'plans',
            'metaDescription' => 'Explore Paper Mug Lab subscription plans for managed digital services, hosting, and ongoing product support.',
            'plans' => $plans,
            'taxNote' => SettingsService::taxEnabled() ? (SettingsService::taxMode() === 'inclusive' ? 'Prices include GST' : 'GST extra, shown at checkout') : null,
        ]);
    }

    private function hostingOffers(array $plans): array
    {
        return array_map(static fn(array $plan): array => [
            '@type' => 'Offer',
            'name' => $plan['name'],
            'description' => $plan['description'] ?: $plan['name'] . ' web hosting plan',
            'url' => url('/checkout/' . $plan['id']),
            'price' => (string) $plan['price'],
            'priceCurrency' => 'INR',
            'availability' => 'https://schema.org/InStock',
            'priceSpecification' => [
                '@type' => 'UnitPriceSpecification',
                'price' => (string) $plan['price'],
                'priceCurrency' => 'INR',
                'unitText' => duration_label($plan['duration_value'], $plan['duration_unit']),
            ],
        ], $plans);
    }

    public function webHosting(): void
    {
        $plans = array_map(fn($p) => $p + ['feature_list' => Plan::featureList($p['features'])], Plan::active());
        $offers = $this->hostingOffers($plans);
        $this->view('store/web-hosting', [
            'title' => 'Affordable Web Hosting India',
            'nav' => 'web-hosting',
            'metaDescription' => 'Compare affordable web hosting plans in India with INR pricing, billing periods and included features. Choose the right shared hosting for your website.',
            'plans' => $plans,
            'taxNote' => SettingsService::taxEnabled() ? (SettingsService::taxMode() === 'inclusive' ? 'Prices include GST.' : 'GST is calculated and shown at checkout.') : null,
            'serviceSchema' => [
                'name' => 'Web hosting in India',
                'serviceType' => 'Web hosting',
                'offers' => $offers,
            ],
        ]);
    }

    public function wordpressHosting(): void { $this->hostingLanding('wordpress-hosting'); }
    public function starterHosting(): void { $this->hostingLanding('starter-hosting'); }
    public function smallBusinessHosting(): void { $this->hostingLanding('small-business-hosting'); }
    public function phpHosting(): void { $this->hostingLanding('php-hosting'); }
    public function startupHosting(): void { $this->hostingLanding('startup-hosting'); }

    private function hostingLanding(string $slug): void
    {
        $page = \App\Services\HostingLandingPages::PAGES[$slug];
        $activePlans = Plan::active();
        $starter = $slug === 'starter-hosting' ? \App\Services\HostingLandingPages::starterOffer($activePlans) : [];
        $displayPlans = $slug === 'starter-hosting' ? $starter : $activePlans;
        $displayPlans = array_map(fn($p) => $p + ['feature_list' => Plan::featureList($p['features'])], $displayPlans);
        $this->view('store/hosting-landing', [
            'title' => $slug === 'starter-hosting' && $starter ? '₹500/Year Starter Hosting' : $page[0], 'nav' => 'web-hosting', 'canonicalUrl' => '/web-hosting/' . $slug,
            'metaDescription' => $page[2], 'landing' => $page, 'landingSlug' => $slug,
            'starterPlans' => $starter, 'landingPlans' => $displayPlans,
            'taxNote' => $displayPlans && SettingsService::taxEnabled() ? (SettingsService::taxMode() === 'inclusive' ? 'Prices include GST.' : 'GST is calculated at checkout.') : null,
            'serviceSchema' => ['name' => $page[0], 'serviceType' => 'Shared web hosting', 'offers' => $this->hostingOffers($displayPlans)],
        ]);
    }

    public function paas(): void
    {
        $this->view('store/paas', [
            'title' => 'PaaS Hosting & Application Deployment', 'nav' => 'paas',
            'metaDescription' => 'Explore PaaS application hosting for startups and developers in India and the USA. Discuss containers, Git deployment, runtimes and scaling.',
            'serviceSchema' => ['name' => 'Platform as a Service', 'serviceType' => 'Application platform and deployment enquiries', 'areaServed' => 'Worldwide'],
        ]);
    }

    public function cloud(): void
    {
        $this->view('store/cloud', [
            'title' => 'Cloud Hosting India', 'nav' => 'cloud',
            'metaDescription' => 'Explore cloud hosting in India for websites, APIs and SaaS. Request a tailored quote for compute, storage, networking and management.',
            'serviceSchema' => ['name' => 'Cloud hosting', 'serviceType' => 'Cloud hosting and virtual infrastructure enquiries', 'areaServed' => 'Worldwide'],
            'cloudPlans' => $this->cloudPlans(),
        ]);
    }

    private function cloudPlans(): array
    {
        return [
            'compute' => ['Cloud compute', 'Virtual machines', 'On request', 'On request', 'On request', 'On request'],
            'gpu' => ['Accelerated compute', 'GPU cloud enquiry', 'On request', 'On request', 'On request', 'On request'],
            'kubernetes' => ['Containers', 'Kubernetes enquiry', 'On request', 'On request', 'On request', 'On request'],
            'storage' => ['Storage', 'Object storage enquiry', 'On request', 'On request', 'On request', 'On request'],
            'network' => ['Networking', 'Private networking enquiry', 'On request', 'On request', 'On request', 'On request'],
            'balancer' => ['Networking', 'Load balancing enquiry', 'On request', 'On request', 'On request', 'On request'],
            'custom' => ['Custom', 'Custom cloud infrastructure', 'On request', 'On request', 'On request', 'On request'],
        ];
    }

    public function submitCloud(): void
    {
        $plans = $this->cloudPlans();
        $key = $this->post('plan');
        $name = $this->post('name');
        $email = $this->post('email');
        $phone = $this->post('phone');
        $company = $this->post('company');
        $location = $this->post('location');
        $management = $this->post('management');
        $details = $this->post('details');
        if (!isset($plans[$key]) || $name === '' || mb_strlen($name) > 100
            || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
            || !preg_match('/^[0-9+().\\-\\s]{7,25}$/', $phone) || preg_match_all('/[0-9]/', $phone) < 7
            || mb_strlen($company) > 150 || mb_strlen($details) > 5000
            || !in_array($location, ['India', 'USA', 'Europe'], true)
            || !in_array($management, ['Managed', 'Self-managed', 'Not sure'], true)
            || $this->post('website') !== '' || !Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) {
            flash('warning', 'Please check your enquiry details and verification, then try again.');
            redirect('/cloud');
        }
        if (time() - (int) ($_SESSION['cloud_last_enquiry'] ?? 0) < 60) {
            flash('warning', 'Please wait one minute before submitting another enquiry.');
            redirect('/cloud');
        }
        $id = bin2hex(random_bytes(8));
        $pricing = 'Usage-based quote required';
        $row = array_merge([$id, gmdate('c'), $name, $email, $phone, $company, $location, $management, $pricing], $plans[$key], [$details]);
        $dir = BASE_PATH . '/storage/enquiries';
        try {
            if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) { throw new \RuntimeException('Storage unavailable'); }
            $file = fopen($dir . '/cloud-enquiries.csv', 'c+b');
            if (!$file) { throw new \RuntimeException('CSV unavailable'); }
            try {
                if (!flock($file, LOCK_EX)) { throw new \RuntimeException('CSV lock failed'); }
                $headers = ['id','submitted_at_utc','name','email','phone','company','location','management','pricing','service_category','service','vcpu','ram','storage','transfer','details'];
                $stat = fstat($file);
                if ($stat === false) { throw new \RuntimeException('CSV stat failed'); }
                if ($stat['size'] === 0) {
                    if (fputcsv($file, $headers, ',', '"', '') === false) { throw new \RuntimeException('CSV header failed'); }
                } else {
                    rewind($file);
                    if (fgetcsv($file, 0, ',', '"', '') !== $headers) { throw new \RuntimeException('CSV header mismatch'); }
                }
                fseek($file, 0, SEEK_END);
                $safe = array_map(static fn(string $v): string => preg_match('/^(?:\\s*[=+@-]|[\\t\\r\\n])/', $v) ? "'" . $v : $v, $row);
                if (fputcsv($file, $safe, ',', '"', '') === false || !fflush($file)) { throw new \RuntimeException('CSV write failed'); }
            } finally { flock($file, LOCK_UN); fclose($file); }
        } catch (\Throwable $e) {
            Logger::error('Cloud enquiry storage failed', ['id' => $id]);
            flash('warning', 'Unable to save your enquiry. Please contact info@papermuglab.com.');
            redirect('/cloud');
        }
        $_SESSION['cloud_last_enquiry'] = time();
        $body = implode("\n", array_map(static fn($h, $v) => $h . ': ' . $v, $headers, $row));
        try {
            $sent = EmailService::sendToMany(
                null,
                ['orbit.pixel.official@gmail.com', 'info@papermuglab.com'],
                'cloud_enquiry',
                'Cloud hosting enquiry ' . $id,
                EmailService::compose('New cloud hosting enquiry', '<pre style="white-space:pre-wrap">' . e($body) . '</pre>'),
                'cloud-' . $id,
                [],
                'php_mail',
                $email,
                $body
            );
        } catch (\Throwable $e) {
            $sent = false;
            Logger::error('Cloud enquiry email exception', ['id' => $id, 'error' => $e->getMessage()]);
        }
        if (!$sent) { Logger::error('Cloud enquiry saved; mail failed', ['id' => $id]); }
        $_SESSION['pml_lead_event'] = 'cloud';
        flash($sent ? 'success' : 'warning', $sent ? 'Your enquiry has been saved and submitted. Reference: ' . $id : 'Your enquiry was saved, but email notification could not be confirmed. Reference: ' . $id);
        redirect('/cloud');
    }

    private function dedicatedPlans(): array
    {
        return [
            'epyc-9124-single' => ['AMD EPYC', 'Single EPYC 9124', '16c / 32t', '128 GB DDR5', '2 × 960 GB U.3 NVMe', '25 TB / 1 Gbps'],
            'epyc-9124-dual' => ['AMD EPYC', 'Dual EPYC 9124', '32c / 64t', '256 GB DDR5', '2 × 1.92 TB U.3 NVMe', '25 TB / 1 Gbps'],
            'epyc-9334-single' => ['AMD EPYC', 'Single EPYC 9334', '32c / 64t', '128 GB DDR5', '2 × 960 GB U.3 NVMe', '25 TB / 1 Gbps'],
            'epyc-9334-dual' => ['AMD EPYC', 'Dual EPYC 9334', '64c / 128t', '256 GB DDR5', '2 × 1.92 TB U.3 NVMe', '25 TB / 1 Gbps'],
            'epyc-9554-single' => ['AMD EPYC', 'Single EPYC 9554', '64c / 128t', '128 GB DDR5', '2 × 1.92 TB U.3 NVMe', '25 TB / 1 Gbps'],
            'epyc-9554-dual' => ['AMD EPYC', 'Dual EPYC 9554', '128c / 256t', '256 GB DDR5', '2 × 3.84 TB U.3 NVMe', '25 TB / 1 Gbps'],
            'epyc-7313-single' => ['AMD EPYC', 'Single EPYC 7313', '16c / 32t', '64 GB DDR4', '2 × 960 GB NVMe', '15 TB / 1 Gbps'],
            'epyc-7313-dual' => ['AMD EPYC', 'Dual EPYC 7313', '32c / 64t', '128 GB DDR4', '2 × 960 GB NVMe', '15 TB / 1 Gbps'],
            'epyc-7543-single' => ['AMD EPYC', 'Single EPYC 7543', '32c / 64t', '384 GB DDR4', '2 × 3.84 TB NVMe', '15 TB / 1 Gbps'],
            'epyc-7543-dual' => ['AMD EPYC', 'Dual EPYC 7543', '64c / 128t', '256 GB DDR4', '2 × 1.92 TB NVMe', '15 TB / 1 Gbps'],
            'epyc-7763-single' => ['AMD EPYC', 'Single EPYC 7763', '64c / 128t', '128 GB DDR4', '2 × 1.92 TB NVMe', '15 TB / 1 Gbps'],
            'epyc-7763-dual' => ['AMD EPYC', 'Dual EPYC 7763', '128c / 256t', '256 GB DDR4', '2 × 3.84 TB NVMe', '15 TB / 1 Gbps'],
            'xeon-custom' => ['Intel Xeon', 'Custom Intel Xeon', 'On request', 'On request', 'On request', 'On request'],
            'ryzen-custom' => ['AMD Ryzen', 'Custom AMD Ryzen', 'On request', 'On request', 'On request', 'On request'],
            'custom' => ['Custom', 'Custom dedicated server', 'On request', 'On request', 'On request', 'On request'],
        ];
    }

    private function dedicatedPrices(): array
    {
        return [
            'epyc-9124-single' => 52711.70,
            'epyc-9124-dual' => 76686.50,
            'epyc-9334-single' => 56936.70,
            'epyc-9334-dual' => 85136.50,
            'epyc-9554-single' => 61745.30,
            'epyc-9554-dual' => 93974.10,
            'epyc-7313-single' => 33986.60,
            'epyc-7313-dual' => 38877.60,
            'epyc-7543-single' => 59637.80,
            'epyc-7543-dual' => 53118.20,
            'epyc-7763-single' => 44536.20,
            'epyc-7763-dual' => 62055.80,
        ];
    }

    public function dedicatedServer(): void
    {
        $this->view('store/dedicated-server', [
            'title' => 'Dedicated Servers India', 'nav' => 'dedicated-server',
            'metaDescription' => 'Compare dedicated servers for India, including AMD EPYC, Intel Xeon and Ryzen configurations. Review monthly estimates and request a hardware quote.',
            'serviceSchema' => ['name' => 'Dedicated server hosting', 'serviceType' => 'Dedicated server configuration and hosting enquiries', 'areaServed' => 'Worldwide'],
            'dedicatedPlans' => $this->dedicatedPlans(),
            'dedicatedPrices' => $this->dedicatedPrices(),
        ]);
    }

    public function submitDedicatedServer(): void
    {
        $plans = $this->dedicatedPlans();
        $key = $this->post('plan');
        $name = $this->post('name');
        $email = $this->post('email');
        $phone = $this->post('phone');
        $company = $this->post('company');
        $location = $this->post('location');
        $management = $this->post('management');
        $details = $this->post('details');
        if (!isset($plans[$key]) || $name === '' || mb_strlen($name) > 100
            || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
            || !preg_match('/^[0-9+().\\-\\s]{7,25}$/', $phone) || preg_match_all('/[0-9]/', $phone) < 7
            || mb_strlen($company) > 150 || mb_strlen($details) > 5000
            || !in_array($location, ['India', 'USA', 'Europe'], true)
            || !in_array($management, ['Managed', 'Self-managed', 'Not sure'], true)
            || $this->post('website') !== '' || !Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) {
            flash('warning', 'Please check your enquiry details and verification, then try again.');
            redirect('/dedicated-server');
        }
        if (time() - (int) ($_SESSION['dedicated_last_enquiry'] ?? 0) < 60) {
            flash('warning', 'Please wait one minute before submitting another enquiry.');
            redirect('/dedicated-server');
        }
        $id = bin2hex(random_bytes(8));
        $price = $this->dedicatedPrices()[$key] ?? null;
        $pricing = $price === null ? 'Quote required' : 'INR ' . number_format($price, 2, '.', '') . ' / month';
        $row = array_merge([$id, gmdate('c'), $name, $email, $phone, $company, $location, $management, $pricing], $plans[$key], [$details]);
        $dir = BASE_PATH . '/storage/enquiries';
        try {
            if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) { throw new \RuntimeException('Storage unavailable'); }
            $file = fopen($dir . '/dedicated-server-enquiries.csv', 'c+b');
            if (!$file) { throw new \RuntimeException('CSV unavailable'); }
            try {
                if (!flock($file, LOCK_EX)) { throw new \RuntimeException('CSV lock failed'); }
                $headers = ['id','submitted_at_utc','name','email','phone','company','location','management','pricing','processor','plan','cores','ram','storage','transfer','details'];
                $stat = fstat($file);
                if ($stat === false) { throw new \RuntimeException('CSV stat failed'); }
                if ($stat['size'] === 0) {
                    if (fputcsv($file, $headers, ',', '"', '') === false) { throw new \RuntimeException('CSV header failed'); }
                } else {
                    rewind($file);
                    if (fgetcsv($file, 0, ',', '"', '') !== $headers) { throw new \RuntimeException('CSV header mismatch'); }
                }
                fseek($file, 0, SEEK_END);
                $safe = array_map(static fn(string $v): string => preg_match('/^(?:\\s*[=+@-]|[\\t\\r\\n])/', $v) ? "'" . $v : $v, $row);
                if (fputcsv($file, $safe, ',', '"', '') === false || !fflush($file)) { throw new \RuntimeException('CSV write failed'); }
            } finally { flock($file, LOCK_UN); fclose($file); }
        } catch (\Throwable $e) {
            Logger::error('Dedicated enquiry storage failed', ['id' => $id]);
            flash('warning', 'Unable to save your enquiry. Please contact info@papermuglab.com.');
            redirect('/dedicated-server');
        }
        $_SESSION['dedicated_last_enquiry'] = time();
        $body = implode("\n", array_map(static fn($h, $v) => $h . ': ' . $v, $headers, $row));
        try {
            $sent = EmailService::sendToMany(
                null,
                ['orbit.pixel.official@gmail.com', 'info@papermuglab.com'],
                'dedicated_server_enquiry',
                'Dedicated server enquiry ' . $id,
                EmailService::compose('New dedicated server enquiry', '<pre style="white-space:pre-wrap">' . e($body) . '</pre>'),
                'dedicated-server-' . $id,
                [],
                'php_mail',
                $email,
                $body
            );
        } catch (\Throwable $e) {
            $sent = false;
            Logger::error('Dedicated enquiry email exception', ['id' => $id, 'error' => $e->getMessage()]);
        }
        if (!$sent) { Logger::error('Dedicated enquiry saved; mail failed', ['id' => $id]); }
        $_SESSION['pml_lead_event'] = 'dedicated_server';
        flash($sent ? 'success' : 'warning', $sent ? 'Your enquiry has been saved and submitted. Reference: ' . $id : 'Your enquiry was saved, but email notification could not be confirmed. Reference: ' . $id);
        redirect('/dedicated-server');
    }

    public function about(): void
    {
        $this->view('store/about', [
            'title' => 'About Paper Mug Lab',
            'nav' => 'about',
            'metaDescription' => 'Learn about Paper Mug Lab, a digital product engineering studio working across web applications, AI, product design, deployment, and support.',
            'aboutDetails' => [
                'businessName' => setting('business_name', 'Paper Mug Lab'),
                'businessAddress' => setting('business_address', ''),
                'supportEmail' => setting('support_email') ?: 'info@papermuglab.com',
                'supportPhone' => setting('support_phone', ''),
            ],
        ]);
    }

    public function aiStop(): void
    {
        $this->view('store/ai-stop', [
            'title' => 'AI Application Development Company', 'nav' => 'ai-development',
            'metaDescription' => 'Build, improve, and support AI applications with Paper Mug Lab, from code review and integrations to production readiness.',
            'serviceSchema' => ['name' => 'AI application development', 'serviceType' => 'AI application development and engineering'],
        ]);
    }

    public function goLive(): void
    {
        $this->view('store/go-live', [
            'title' => 'Website Deployment Services',
            'nav' => 'website-deployment',
            'metaDescription' => 'Launch websites and web applications with deployment, production setup, server configuration, and technical support from Paper Mug Lab.',
            'serviceSchema' => ['name' => 'Website deployment', 'serviceType' => 'Website and web application deployment'],
        ]);
    }

    public function design(): void
    {
        $this->view('store/design', [
            'title' => 'Graphic, Web & Engineering Design', 'nav' => 'design',
            'metaDescription' => 'Explore graphic, web, application, CAD, CATIA, mechanical, civil, automotive, and industrial design services.',
            'serviceSchema' => ['name' => 'Digital and engineering design', 'serviceType' => 'Graphic, web, product, and engineering design'],
        ]);
    }

    public function saas(): void
    {
        $this->view('store/saas', [
            'title' => 'SaaS Product Development Services',
            'nav' => 'saas',
            'metaDescription' => 'Build, modernize, and scale SaaS products with custom web applications, subscriptions, dashboards, APIs, and secure cloud-ready platforms.',
            'serviceSchema' => [
                'name' => 'SaaS product development',
                'serviceType' => 'SaaS application design, development, integration, and scaling',
            ],
        ]);
    }

    public function mobility(): void
    {
        $this->view('store/mobility', [
            'title' => 'Mobility and Transportation App Development',
            'nav' => 'mobility',
            'metaDescription' => 'Build mobility platforms, ride applications, fleet systems, booking apps, delivery tracking, and transportation management software.',
            'serviceSchema' => [
                'name' => 'Mobility app development',
                'serviceType' => 'Transportation, logistics, ride, fleet, and mobility software development',
            ],
        ]);
    }

    public function businessCommunication(): void
    {
        $this->view('store/business-communication', [
            'title' => 'Business Communication Software Development',
            'nav' => 'business-communication',
            'metaDescription' => 'Build business communication platforms with team chat, VoIP, video meetings, notifications, collaboration tools, and secure integrations.',
            'serviceSchema' => [
                'name' => 'Business communication software development',
                'serviceType' => 'Team messaging, VoIP, video conferencing, collaboration, and communication platform development',
            ],
        ]);
    }

    public function crm(): void
    {
        $this->view('store/crm', [
            'title' => 'CRM Software Development Services',
            'nav' => 'crm',
            'metaDescription' => 'Build custom CRM software for sales, customer management, lead tracking, pipeline automation, support workflows, reporting, and integrations.',
            'serviceSchema' => [
                'name' => 'CRM software development',
                'serviceType' => 'Custom CRM, sales pipeline, customer management, automation, and integration development',
            ],
        ]);
    }

    public function ecommerce(): void
    {
        $this->view('store/ecommerce', [
            'title' => 'eCommerce Development Services',
            'nav' => 'ecommerce',
            'metaDescription' => 'Build custom eCommerce websites and applications with product catalogs, payments, shipping, inventory, orders, customer accounts, and integrations.',
            'serviceSchema' => [
                'name' => 'eCommerce development',
                'serviceType' => 'Custom eCommerce website, store, marketplace, payment, inventory, and order management development',
            ],
        ]);
    }

    public function blogs(): void
    {
        $this->view('store/blogs', [
            'title' => 'Blog and Content Platform Development',
            'nav' => 'blogs',
            'metaDescription' => 'Build custom blog and content platforms with publishing workflows, SEO, newsletters, subscriptions, analytics, and audience management.',
            'serviceSchema' => [
                'name' => 'Blog and content platform development',
                'serviceType' => 'Custom blogging, publishing, content management, newsletter, subscription, and SEO platform development',
            ],
        ]);
    }

    public function partner(): void
    {
        $this->view('store/partner', [
            'title' => 'Partner with Paper Mug Lab',
            'nav' => 'partner',
            'metaDescription' => 'Explore partnership and collaboration opportunities with Paper Mug Lab across technology, agencies, consulting, marketing, talent, and business growth.',
        ]);
    }

    public function submitPartner(): void
    {
        $data = [
            'name' => $this->post('name'),
            'email' => strtolower($this->post('email')),
            'phone' => $this->post('phone'),
            'company' => $this->post('company'),
            'website' => $this->post('website'),
            'partner_type' => $this->post('partner_type'),
            'company_size' => $this->post('company_size'),
            'proposal' => $this->post('proposal'),
        ];
        $partnerTypes = [
            'technology' => 'Technology Partner',
            'agency' => 'Agency or Consulting Partner',
            'marketing' => 'Marketing Partner',
            'referral' => 'Referral Partner',
            'talent' => 'Freelance or Talent Partner',
            'joint-venture' => 'Joint Venture',
            'other' => 'Other Collaboration',
        ];
        $companySizes = [
            '' => 'Not specified',
            'solo' => 'Solo / Individual',
            '2-10' => '2–10 people',
            '11-50' => '11–50 people',
            '51-200' => '51–200 people',
            '201-plus' => '201+ people',
        ];
        $errors = [];

        if ($data['name'] === '' || mb_strlen($data['name']) > 100) { $errors['name'] = 'Enter your name (max 100 characters).'; }
        if (!Validator::email($data['email'])) { $errors['email'] = 'Enter a valid email address.'; }
        if ($data['phone'] !== '' && (!preg_match('/^[0-9+().\-\s]{7,25}$/', $data['phone']) || preg_match_all('/[0-9]/', $data['phone']) < 7)) { $errors['phone'] = 'Enter a valid phone number.'; }
        if ($data['company'] === '' || mb_strlen($data['company']) > 150) { $errors['company'] = 'Enter the company or organisation name (max 150 characters).'; }
        if ($data['website'] !== '' && filter_var($data['website'], FILTER_VALIDATE_URL) === false) { $errors['website'] = 'Enter a complete website URL, including https://.'; }
        if (!isset($partnerTypes[$data['partner_type']])) { $errors['partner_type'] = 'Choose a partnership type.'; }
        if (!array_key_exists($data['company_size'], $companySizes)) { $errors['company_size'] = 'Choose a company size or leave it unspecified.'; }
        if (mb_strlen($data['proposal']) < 20 || mb_strlen($data['proposal']) > 5000) { $errors['proposal'] = 'Describe the collaboration (20 to 5,000 characters).'; }
        if ($this->post('company_address') !== '') { $errors['form'] = 'We could not submit this enquiry. Please try again.'; }
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) { $errors['captcha'] = Recaptcha::errorMessage(); }

        if ($errors) {
            set_errors($errors);
            $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'company_address', 'g-recaptcha-response']);
            redirect('/partner');
        }

        try {
            PartnershipEnquiryRepository::append($data);
        } catch (\Throwable $e) {
            Logger::error('partnership enquiry could not be saved', ['error' => $e->getMessage()]);
            set_errors(['form' => 'We could not save your partnership enquiry. Please try again.']);
            $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'company_address', 'g-recaptcha-response']);
            redirect('/partner');
        }

        $subjectName = str_replace(["\r", "\n"], ' ', $data['name']);
        $body = '<p><strong>Name:</strong> ' . e($data['name']) . '</p>'
            . '<p><strong>Email:</strong> ' . e($data['email']) . '</p>'
            . '<p><strong>Phone:</strong> ' . e($data['phone'] ?: 'Not provided') . '</p>'
            . '<p><strong>Company:</strong> ' . e($data['company']) . '</p>'
            . '<p><strong>Website:</strong> ' . e($data['website'] ?: 'Not provided') . '</p>'
            . '<p><strong>Partnership type:</strong> ' . e($partnerTypes[$data['partner_type']]) . '</p>'
            . '<p><strong>Company size:</strong> ' . e($companySizes[$data['company_size']]) . '</p>'
            . '<p><strong>Proposal:</strong><br>' . nl2br(e($data['proposal']), false) . '</p>';
        $recipients = ['atulyaaa.bhalerao@gmail.com', 'sales@papermuglab.com'];
        $sent = EmailService::sendToMany(null, $recipients, 'partnership_enquiry', 'New partnership enquiry from ' . mb_substr($subjectName, 0, 100), EmailService::compose('New partnership enquiry', $body));

        if (!$sent) {
            Logger::error('partnership enquiry saved but email notification failed', ['recipients' => $recipients]);
            flash('warning', 'Your partnership enquiry was saved, but email notification could not be confirmed.');
            redirect('/partner');
        }

        $_SESSION['pml_lead_event'] = 'partner';
        flash('success', 'Thank you. Your partnership enquiry has been saved and sent to our team.');
        redirect('/partner');
    }

    public function fixSupport(): void
    {
        $this->view('store/fix-support', [
            'title' => 'Website Maintenance and Technical Support',
            'nav' => 'website-maintenance-support',
            'metaDescription' => 'Diagnose and fix website or application issues, improve reliability, and get technical support from Paper Mug Lab.',
            'serviceSchema' => ['name' => 'Website maintenance and support', 'serviceType' => 'Website maintenance and application technical support'],
        ]);
    }

    public function work(): void
    {
        $this->view('store/work', [
            'title' => 'Our Work & Projects', 'nav' => 'work',
            'metaDescription' => 'Explore Paper Mug Lab products, including LaundryPro laundry management software, SupSub subscription management software and digital product concepts.',
        ]);
    }

    public function clients(): void
    {
        $clientLogos = [
            ['file' => 'Craftolite.png', 'name' => 'Craftolite'],
            ['file' => 'RV_Infra_Solutions.png', 'name' => 'RV Infra Solutions'],
            ['file' => 'ankuram-Logo.png', 'name' => 'Ankuram'],
            ['file' => 'bimbull.png', 'name' => 'Bimbull'],
            ['file' => 'digiprintkey.png', 'name' => 'DigiPrintKey'],
            ['file' => 'dmf-logo.png', 'name' => 'DMF'],
            ['file' => 'excello.png', 'name' => 'Excello'],
            ['file' => 'greenwavefoodingredients.svg', 'name' => 'Greenwave Food Ingredients'],
            ['file' => 'precisionfreewheels.png', 'name' => 'Precision Freewheels'],
            ['file' => 'sambright.png', 'name' => 'Sambright'],
        ];
        $digitalPartners = [
            ['name' => 'skephicdesigns.com', 'url' => 'https://skephicdesigns.com'],
            ['name' => 'raydhara.in', 'url' => 'https://raydhara.in'],
            ['name' => 'zearchdigital.com', 'url' => 'https://zearchdigital.com'],
        ];
        $this->view('store/clients', [
            'title' => 'Our Clients',
            'nav' => 'clients',
            'metaDescription' => 'Explore client collaborations and selected work from Paper Mug Lab.',
            'clientLogos' => $clientLogos,
            'digitalPartners' => $digitalPartners,
        ]);
    }

    public function insights(): void
    {
        header('Cache-Control: private, no-store');
        try {
            $likeCounts = InsightLikes::counts();
        } catch (\PDOException $e) {
            Logger::warning('Could not load insight like counts');
            $likeCounts = null;
        }
        $this->view('store/insights', [
            'title' => 'Insights',
            'nav' => 'insights',
            'metaDescription' => 'Read practical insights on software development, AI applications, product design, hosting, and digital services.',
            'featured' => InsightsRepository::featured(),
            'groups' => InsightsRepository::grouped(),
            'likeCounts' => $likeCounts,
        ]);
    }

    public function insight(string $slug): void
    {
        $insight = InsightsRepository::findBySlug($slug);
        if ($insight === null) {
            abort(404);
        }
        header('Cache-Control: private, no-store');
        try {
            $likeState = InsightLikes::state($slug, InsightLikes::browserToken());
        } catch (\PDOException $e) {
            Logger::warning('Could not load insight like state');
            $likeState = null;
        }
        $this->view('store/insight', [
            'title' => $insight['title'],
            'nav' => 'insights',
            'metaDescription' => $insight['summary'],
            'ogType' => 'article',
            'insightImage' => canonical_url('/insight-image/' . rawurlencode($insight['slug'])),
            'insightCover' => InsightsRepository::coverUrl($insight['slug']),
            'canonicalUrl' => '/insights/' . rawurlencode($insight['slug']),
            'insight' => $insight,
            'likeState' => $likeState,
        ]);
    }

    public function insightCover(string $slug): void
    {
        $article = InsightsRepository::findBySlug($slug);
        if ($article === null) { abort(404); return; }
        $file = BASE_PATH . '/content/insight-images/' . $article['slug'] . '.svg';
        if (!is_file($file)) { abort(404); return; }
        header('Content-Type: image/svg+xml');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: public, max-age=86400');
        readfile($file);
    }

    public function insightImage(string $slug): void
    {
        $article = InsightsRepository::findBySlug($slug);
        if ($article === null) { abort(404); return; }
        $svg = BASE_PATH . '/content/insight-images/' . $article['slug'] . '.svg';
        if (is_file($svg) && class_exists(\Imagick::class)) {
            try {
                $image = new \Imagick();
                $image->readImage($svg);
                $image->setImageFormat('png');
                $png = $image->getImageBlob();
                $image->clear();
                header('Content-Type: image/png');
                header('Cache-Control: public, max-age=86400');
                echo $png;
                return;
            } catch (\Throwable $e) {
                // Retain the existing PNG fallback when SVG conversion is unavailable.
            }
        }
        // Generate a deterministic, article-specific PNG without GD or external services.
        $seed = hash('sha256', $slug);
        $w = 1200; $h = 630;
        $r = 20 + hexdec(substr($seed, 0, 2)) % 55;
        $g = 35 + hexdec(substr($seed, 2, 2)) % 75;
        $b = 65 + hexdec(substr($seed, 4, 2)) % 90;
        $raw = '';
        for ($y = 0; $y < $h; $y++) {
            $row = '';
            for ($x = 0; $x < $w; $x++) {
                $grid = ($x % 80 < 2 || $y % 80 < 2) ? 12 : 0;
                $dx = $x - (820 + hexdec(substr($seed, 6, 2)));
                $dy = $y - 315;
                $ring = abs(sqrt($dx*$dx + $dy*$dy) - 200) < 5 ? 85 : 0;
                $glow = max(0, 45 - (int)(sqrt($dx*$dx + $dy*$dy) / 9));
                $row .= chr(min(255,$r+$grid+$ring+$glow)) . chr(min(255,$g+$grid+$ring+$glow)) . chr(min(255,$b+$grid+$ring+$glow));
            }
            $raw .= "\\0" . $row;
        }
        $chunk = static fn(string $type, string $data): string => pack('N', strlen($data)) . $type . $data . pack('N', crc32($type . $data));
        $png = "\\x89PNG\\r\\n\\x1a\\n" . $chunk('IHDR', pack('NNCCCCC', $w, $h, 8, 2, 0, 0, 0)) . $chunk('IDAT', gzcompress($raw, 6)) . $chunk('IEND', '');
        header('Content-Type: image/png');
        header('Cache-Control: public, max-age=86400');
        echo $png;
    }

    public function discuss(): void
    {
        $this->view('store/discuss', [
            'title' => "Let's Discuss", 'nav' => 'discuss',
            'metaDescription' => 'Tell Paper Mug Lab about your website, application, design, hosting, or support project and discuss the next steps.',
            'email' => setting('support_email'), 'phone' => setting('support_phone'),
            'hours' => setting('support_hours'),
        ]);
    }

    public function submitDiscuss(): void
    {
        // Carry only a known non-personal campaign tag through validation and the
        // confirmed project-enquiry redirect. Never include form values in analytics.
        $discussPath = '/lets-discuss' . \App\Services\HostingLandingPages::campaignQuery($_POST['pml_campaign'] ?? null);
        $data = [
            'name' => $this->post('name'),
            'email' => strtolower($this->post('email')),
            'phone' => $this->post('phone'),
            'company' => $this->post('company'),
            'service' => $this->post('service'),
            'budget' => $this->post('budget'),
            'details' => $this->post('details'),
        ];
        $services = [
            'ai-stop' => 'AI Stop',
            'go-live' => 'Go Live',
            'fix-support' => 'Fix Support',
            'website-development' => 'Website Development',
            'application-development' => 'Application Development',
            'ui-ux' => 'UI / UX',
            'technical-support' => 'Technical Support',
            'something-else' => 'Something Else',
        ];
        $budgets = [
            '' => 'Not specified',
            'under-25000' => 'Under ₹25,000',
            '25000-50000' => '₹25,000 - ₹50,000',
            '50000-100000' => '₹50,000 - ₹1,00,000',
            '100000-plus' => '₹1,00,000+',
            'not-sure' => 'Not sure yet',
        ];
        $errors = [];

        if ($data['name'] === '' || mb_strlen($data['name']) > 100) { $errors['name'] = 'Enter your name (max 100 characters).'; }
        if (!Validator::email($data['email'])) { $errors['email'] = 'Enter a valid email address.'; }
        if ($data['phone'] !== '' && (!preg_match('/^[0-9+().\-\s]{7,25}$/', $data['phone']) || preg_match_all('/[0-9]/', $data['phone']) < 7)) { $errors['phone'] = 'Enter a valid phone number.'; }
        if (mb_strlen($data['company']) > 150) { $errors['company'] = 'Company name must be 150 characters or fewer.'; }
        if (!isset($services[$data['service']])) { $errors['service'] = 'Choose what you need help with.'; }
        if (!array_key_exists($data['budget'], $budgets)) { $errors['budget'] = 'Choose a budget range or leave it unspecified.'; }
        if (mb_strlen($data['details']) < 20 || mb_strlen($data['details']) > 5000) { $errors['details'] = 'Tell us a little more (20 to 5,000 characters).'; }
        if ($this->post('website') !== '') { $errors['form'] = 'We could not submit this enquiry. Please try again.'; }
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) { $errors['captcha'] = Recaptcha::errorMessage(); }

        if ($errors) {
            set_errors($errors);
            $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'website', 'g-recaptcha-response']);
            redirect($discussPath);
        }

        try {
            ProjectEnquiryRepository::append($data);
        } catch (\Throwable $e) {
            Logger::error('project enquiry could not be saved', ['error' => $e->getMessage()]);
            set_errors(['form' => 'We could not save your enquiry. Please try again or contact us by phone.']);
            $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'website', 'g-recaptcha-response']);
            redirect($discussPath);
        }

        $subjectName = str_replace(["\r", "\n"], ' ', $data['name']);
        $body = '<p><strong>Name:</strong> ' . e($data['name']) . '</p>'
            . '<p><strong>Email:</strong> ' . e($data['email']) . '</p>'
            . '<p><strong>Phone:</strong> ' . e($data['phone'] ?: 'Not provided') . '</p>'
            . '<p><strong>Company:</strong> ' . e($data['company'] ?: 'Not provided') . '</p>'
            . '<p><strong>Service:</strong> ' . e($services[$data['service']]) . '</p>'
            . '<p><strong>Approximate budget:</strong> ' . e($budgets[$data['budget']]) . '</p>'
            . '<p><strong>What they need:</strong><br>' . nl2br(e($data['details']), false) . '</p>';
        $recipients = ['atulyaaa.bhalerao@gmail.com', 'sales@papermuglab.com'];
        $sent = EmailService::sendToMany(null, $recipients, 'project_enquiry', 'New project enquiry from ' . mb_substr($subjectName, 0, 100), EmailService::compose('New project enquiry', $body));
        $mailReady = EmailService::isTransportConfigured();

        if (!$sent || !$mailReady) {
            Logger::error('project enquiry saved but email notification failed', ['recipients' => $recipients]);
            flash('warning', $mailReady
                ? 'Your enquiry was saved, but email notification could not be confirmed. Please contact us by phone if you need a response soon.'
                : 'Your enquiry was saved, but email delivery is not configured on this server yet. Please contact us by phone if you need a response soon.');
            redirect($discussPath);
        }

        $_SESSION['pml_lead_event'] = 'project';
        flash('success', 'Thanks for getting in touch. Your enquiry has been saved and sent to our team.');
        redirect($discussPath);
    }

    public function support(): void
    {
        $this->view('store/support', [
            'title' => 'Customer Support', 'nav' => 'support',
            'metaDescription' => 'Contact Paper Mug Lab customer support for help with subscriptions, billing, hosting, and digital services.',
        ]);
    }

    public function reportIssue(): void
    {
        $this->view('store/report-issue', [
            'title' => 'Report an Issue', 'nav' => 'report-issue',
            'metaDescription' => 'Report a website or service issue to Paper Mug Lab and attach up to five screenshots or photos.',
        ]);
    }

    public function submitIssueReport(): void
    {
        $data = [
            'name' => $this->post('name'),
            'email' => strtolower($this->post('email')),
            'phone' => $this->post('phone'),
            'details' => $this->post('details'),
        ];
        $errors = [];

        if ($data['name'] === '' || mb_strlen($data['name']) > 100) { $errors['name'] = 'Enter your name (max 100 characters).'; }
        if (!Validator::email($data['email'])) { $errors['email'] = 'Enter a valid email address.'; }
        if (!preg_match('/^[0-9+().\-\s]{7,25}$/', $data['phone']) || preg_match_all('/[0-9]/', $data['phone']) < 7) { $errors['phone'] = 'Enter a valid phone number.'; }
        if (mb_strlen($data['details']) < 10 || mb_strlen($data['details']) > 5000) { $errors['details'] = 'Describe the issue in 10 to 5,000 characters.'; }
        if ($this->post('website') !== '') { $errors['form'] = 'We could not submit this report. Please try again.'; }

        $uploads = $this->validateIssueReportImages($errors);
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) { $errors['captcha'] = Recaptcha::errorMessage(); }
        if ($errors) {
            set_errors($errors);
            $this->remember(['_csrf', 'website', 'g-recaptcha-response']);
            redirect('/report-issue');
        }

        $attachments = [];
        $stageError = $this->stageIssueReportImages($uploads, $attachments);
        if ($stageError !== null) {
            $this->removeIssueReportAttachments($attachments);
            Logger::error('issue report images could not be staged');
            flash('warning', 'We could not prepare the attached images. Please try again or email info@papermuglab.com.');
            redirect('/report-issue');
        }

        $subjectName = str_replace(["\r", "\n"], ' ', $data['name']);
        $body = '<p><strong>Name:</strong> ' . e($data['name']) . '</p>'
            . '<p><strong>Email:</strong> ' . e($data['email']) . '</p>'
            . '<p><strong>Phone:</strong> ' . e($data['phone']) . '</p>'
            . '<p><strong>Issue description:</strong><br>' . nl2br(e($data['details']), false) . '</p>'
            . '<p><strong>Attached images:</strong> ' . count($attachments) . '</p>';
        $plainTextBody = "New website issue report\n\n"
            . 'Name: ' . $data['name'] . "\n"
            . 'Email: ' . $data['email'] . "\n"
            . 'Phone: ' . $data['phone'] . "\n\n"
            . "Issue description:\n" . $data['details'] . "\n\n"
            . 'Attached images: ' . count($attachments);
        $sent = false;
        try {
            $sent = EmailService::send(
                null,
                'info@papermuglab.com',
                'issue_report',
                'Website issue report from ' . mb_substr($subjectName, 0, 100),
                EmailService::compose('New website issue report', $body),
                null,
                $attachments,
                driver: 'php_mail',
                replyTo: $data['email'],
                plainTextBody: $plainTextBody
            );
        } finally {
            $this->removeIssueReportAttachments($attachments);
        }

        if (!$sent) {
            Logger::error('issue report email delivery failed', ['recipient' => 'info@papermuglab.com']);
            flash('warning', 'We could not email your report. Please try again or email info@papermuglab.com directly.');
            redirect('/report-issue');
        }

        flash('success', 'Your issue report has been sent to our team. Thank you.');
        redirect('/report-issue');
    }

    private function validateIssueReportImages(array &$errors): array
    {
        $files = $_FILES['images'] ?? null;
        if (!is_array($files)) {
            $errors['images'] = 'Attach at least one image and no more than five.';
            return [];
        }
        foreach (['name', 'tmp_name', 'error', 'size'] as $key) {
            if (!isset($files[$key]) || !is_array($files[$key])) {
                $errors['images'] = 'The image upload was not valid. Please select your images again.';
                return [];
            }
        }
        if (count($files['name']) > 5) {
            $errors['images'] = 'You can attach up to five images.';
            return [];
        }

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];
        $uploads = [];
        $totalBytes = 0;
        foreach ($files['name'] as $index => $_name) {
            $error = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;
            if ($error === UPLOAD_ERR_NO_FILE) { continue; }
            if ($error !== UPLOAD_ERR_OK) {
                $errors['images'] = in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                    ? 'An image exceeds the upload limit. Each image must be 1.5 MB or smaller.'
                    : 'An image could not be uploaded. Please select your images again.';
                return [];
            }

            $temporaryPath = $files['tmp_name'][$index] ?? '';
            $size = is_string($temporaryPath) && is_file($temporaryPath) ? filesize($temporaryPath) : false;
            if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath) || !is_int($size) || $size < 1 || $size > 1572864) {
                $errors['images'] = 'Each image must be 1.5 MB or smaller. Please select valid image files.';
                return [];
            }

            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
            $imageInfo = @getimagesize($temporaryPath);
            if (!is_string($mime) || !isset($extensions[$mime]) || !is_array($imageInfo) || ($imageInfo['mime'] ?? '') !== $mime
                || ($imageInfo[0] ?? 0) > 10000 || ($imageInfo[1] ?? 0) > 10000
                || ($imageInfo[0] ?? 0) * ($imageInfo[1] ?? 0) > 25000000) {
                $errors['images'] = 'Only valid JPEG, PNG, GIF, or WebP images can be attached.';
                return [];
            }

            $totalBytes += $size;
            if ($totalBytes > 6291456) {
                $errors['images'] = 'The combined image size must be 6 MB or less.';
                return [];
            }
            $uploads[] = ['tmp_name' => $temporaryPath, 'extension' => $extensions[$mime]];
        }

        if ($uploads === []) {
            $errors['images'] = 'Attach at least one image and no more than five.';
        }
        return $uploads;
    }

    private function stageIssueReportImages(array $uploads, array &$attachments): ?string
    {
        $directory = BASE_PATH . '/storage/tmp/issue-reports';
        if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
            return 'Could not create the private temporary directory.';
        }
        if (!is_writable($directory)) {
            return 'The private temporary directory is not writable.';
        }

        $realDirectory = realpath($directory);
        foreach ($uploads as $upload) {
            $temporaryPath = tempnam($directory, 'issue-');
            if ($temporaryPath === false || $realDirectory === false || realpath(dirname($temporaryPath)) !== $realDirectory) {
                if (is_string($temporaryPath) && is_file($temporaryPath)) { @unlink($temporaryPath); }
                return 'Could not create a private temporary attachment.';
            }
            $targetPath = $temporaryPath . '.' . $upload['extension'];
            if (!rename($temporaryPath, $targetPath)) {
                @unlink($temporaryPath);
                return 'Could not prepare an image attachment.';
            }
            if (!move_uploaded_file($upload['tmp_name'], $targetPath)) {
                @unlink($targetPath);
                return 'Could not prepare an image attachment.';
            }
            $attachments[] = $targetPath;
        }
        return null;
    }

    private function removeIssueReportAttachments(array $attachments): void
    {
        foreach ($attachments as $path) {
            if (is_file($path) && !@unlink($path)) {
                Logger::error('temporary issue report attachment could not be removed');
            }
        }
    }

    public function terms(): void
    {
        $this->legalPolicy('terms-and-conditions', 'Terms & Conditions', 'These terms apply to Paper Mug Lab’s hosting, subscription, design, development, and related services, together with any more specific written order or service agreement.', [
            ['title' => 'Business and scope', 'body' => 'Paper Mug Lab provides the services described on this website and in the applicable order or written service agreement. The business and grievance contact details are shown below. If a signed service agreement conflicts with these general terms, that agreement governs only to the extent of the conflict.'],
            ['title' => 'Accounts and customer responsibilities', 'body' => 'Provide accurate account, billing, and contact information; keep your login credentials secure; and ensure that people using your account are authorized. You are responsible for activity carried out through your account and for keeping copies of content and data you need. Do not submit content unless you have the rights and permissions needed to use it.'],
            ['title' => 'Hosted website content and customer responsibility', 'body' => 'The customer who owns or operates a hosted website is responsible for the content, files, applications, products, services, communications and activities they or their authorized users publish, store or carry out through their hosting account. The customer must ensure that these are lawful, accurate, and supported by the necessary rights, permissions and licences, and must meet their own obligations to visitors and customers, including applicable privacy, security and consumer protection requirements. When Paper Mug Lab supplies hosting infrastructure for customer-controlled content, it does not adopt, endorse or become the publisher of that content merely by hosting it. Customer responsibility does not remove any duties or liabilities that Paper Mug Lab has under applicable law or a separate written agreement.'],
            ['title' => 'Orders, pricing, GST, and payment', 'body' => 'The plan or order page shows the service, billing period, price, and included features. Applicable taxes, including GST where charged, are shown before payment. Payment is processed through the payment provider shown at checkout. An order requiring payment is confirmed after payment is verified. Paper Mug Lab does not automatically charge recurring subscription renewals; a customer must place and pay for a renewal order.'],
            ['title' => 'Acceptable use', 'body' => 'You may not use our services to break the law, infringe another person’s rights, distribute malicious code, interfere with other users or systems, or attempt unauthorized access. We may restrict or suspend services where reasonably necessary to investigate abuse, protect systems or users, comply with law, or address non-payment. Where practicable, we will provide notice and an opportunity to resolve the issue.'],
            ['title' => 'Abuse reports and lawful requests from authorities', 'body' => 'Report suspected unlawful content, phishing, malware, infringement or other abuse to the Grievance Officer using the contact details below. Include the affected website URL and a description; do not send passwords or unnecessary personal information. We may investigate abuse, restrict or suspend access, preserve relevant records, and comply with valid legal orders, directions and reporting obligations. We may provide relevant account information, hosted data, IP and security logs or other records to CERT-In, competent cybercrime or law enforcement authorities, courts, or other legally authorized bodies without separate customer consent or advance notice where disclosure is required or permitted by applicable law. We will assess the authority and legal basis of a request, limit disclosure to information necessary for that purpose, and handle it securely. We may notify affected customers where lawful and appropriate. Nothing in this section authorizes unrestricted disclosure or limits statutory rights.'],
            ['title' => 'Availability and service changes', 'body' => 'We work to operate and support our services, but uninterrupted or error-free availability is not guaranteed unless a separate written agreement says otherwise. Maintenance, third-party services, network conditions, security events, or circumstances beyond our reasonable control may affect availability. We will communicate material changes to a service where reasonably practicable and as required by law.'],
            ['title' => 'Cancellation and termination', 'body' => 'To request cancellation, contact support using the details below and include your order or account email. If you cancel without a refund, access generally continues through the period already paid for, unless a specific service agreement or applicable law provides otherwise. Once an approved refund is issued and recorded, access to the refunded subscription is canceled. We may suspend or end service for material breach, unlawful use, security risk, or non-payment, subject to applicable law and any required notice.'],
            ['title' => 'Intellectual property and customer content', 'body' => 'You retain rights in content and materials you provide. You authorize us to use them only as reasonably needed to provide and support the service. We retain rights in our own software, service materials, and branding.'],
            ['title' => 'Liability and statutory rights', 'body' => 'Nothing in these terms excludes or limits a right, remedy, or liability that cannot lawfully be excluded or limited. Any other limitation of liability must be read subject to applicable Indian law and the facts of the relevant service. These terms do not restrict consumer rights or remedies available under the Consumer Protection Act, 2019 or other applicable law.'],
            ['title' => 'Governing law and disputes', 'body' => 'These terms are governed by the laws of India. Subject to any mandatory law and the jurisdiction of consumer commissions or other forums available to a consumer, courts at Pune, Maharashtra will have jurisdiction over disputes. Please contact the Grievance Officer first if you have a complaint; this does not prevent you from using a statutory remedy.'],
            ['title' => 'Changes to these terms', 'body' => 'We may update these terms to reflect changes to our services or legal requirements. The revised terms and their update date will be published on this page. Changes apply prospectively and do not remove rights that have already accrued or rights that cannot be changed by notice.'],
        ]);
    }

    public function refundPolicy(): void
    {
        $this->legalPolicy('refund-policy', 'Refund Policy', 'This policy explains how to request cancellation or a refund for Paper Mug Lab services. It does not take away rights or remedies available under applicable law.', [
            ['title' => 'Cancellation and renewal', 'body' => 'Subscriptions do not renew through automatic recurring charges. To stop using a service or ask about cancellation, email support with your account email and order number. If you cancel without a refund, access generally continues until the end of the period already paid for, unless the service agreement or applicable law requires otherwise.'],
            ['title' => 'Refund requests and review', 'body' => 'Contact us promptly if you were charged more than once, believe a payment was unauthorized, the paid service was not provided as agreed, or another circumstance may entitle you to a refund under your order, written agreement, or law. Include your account email, order or invoice number, payment date, and a short explanation. Do not send full card numbers, security codes, passwords, or other payment credentials. We may request information reasonably needed to locate and verify the transaction.'],
            ['title' => 'Decision and response times', 'body' => 'We will acknowledge a consumer grievance within 48 hours and seek to redress it within one month of receipt, as required by applicable consumer e-commerce rules. We will review refund requests individually and tell you the decision and the reason. These response periods do not restrict any shorter period or remedy required by law.'],
            ['title' => 'Approved refunds', 'body' => 'If a refund is approved, we will submit it to the original payment method through the payment provider within five working days after approval. Your bank or payment provider may take additional time to credit the funds. We cannot promise their posting time. Once the refund is issued and recorded, access to the refunded subscription is canceled.'],
            ['title' => 'No waiver of legal rights', 'body' => 'A cancellation request does not automatically qualify for a refund, but no term in this policy excludes a refund, remedy, or consumer right required by law or agreed in writing.'],
            ['title' => 'How to contact us', 'body' => 'Send refund and cancellation requests to atul@papermuglab.com, attention Atul Bhalerao, Grievance Officer. Include your order number and do not include payment credentials.'],
        ]);
    }

    public function privacyPolicy(): void
    {
        $this->legalPolicy('privacy-policy', 'Privacy Policy', 'This notice describes the personal data Paper Mug Lab handles when you use the website, open an account, purchase or renew a service, or contact us.', [
            ['title' => 'Data we collect', 'body' => 'Depending on how you use the site, we collect account details (name, email, phone number, and password hash); billing and service details (address, state, GSTIN if provided, domain name, plan, subscription, order, coupon, and invoice records); payment status and transaction/reference identifiers returned by Cashfree (we do not receive or store full card credentials); enquiry details (name, email, phone, company, requested service, budget, and message); and issue-report details you submit (name, email, phone number, description, and uploaded images). We also process technical/security data such as IP address, session identifiers, and activity or error logs.'],
            ['title' => 'Purposes and lawful handling', 'body' => 'We use these data to create and secure accounts; provide, support, and administer services; process orders and payments; issue invoices and maintain tax/accounting records; answer enquiries and complaints; prevent fraud and abuse; maintain and troubleshoot the website; and meet legal obligations. Optional Google Analytics and Microsoft Clarity are used only after you accept analytics cookies. Clarity helps us understand how anonymous visitors interact with selected public content pages through heatmaps and session recordings. Where processing relies on consent, you may withdraw it; withdrawal does not affect processing that already lawfully occurred or processing needed for another lawful purpose.'],
            ['title' => 'Spark trial applications', 'body' => 'If you apply for a Spark trial, we collect basic contact details, applicant type, city and state, business name where applicable, intended website purpose, optional business registration type, optional self-reported source (such as Instagram, Facebook, LinkedIn or X), and acknowledgement of the trial terms. We use these details to assess eligibility, contact you about your application, prevent duplicate or abusive applications, and administer an approved trial. The application is stored with our service enquiries and may be notified to our business inbox. A recognized campaign link may suggest an editable source choice; we retain only the selected category with the application, not raw campaign URLs, and do not send application details to analytics providers. If you accept optional analytics, Google Analytics measures trial offer views, the first application interaction and successful saving of the application using fixed event names and non-identifying page/campaign categories. We do not send names, email addresses, phone numbers, submitted field values, application identifiers, or payment details in these events. Google Tag Manager and Microsoft Clarity session recordings are not loaded on this application page. No Aadhaar or PAN scans, government registration numbers, payment details or passwords are requested in this form. Any additional verification needed for approval will be discussed separately. The retention and security provisions of this notice also apply to trial records.'],
            ['title' => 'Customer-hosted websites and visitor data', 'body' => 'This notice describes Paper Mug Lab’s own handling of personal data. Customers operating websites on our hosting services are responsible for their own website content and their collection, use and disclosure of visitor or customer data, including any required privacy notice, permissions and responses to privacy requests. Visitors should normally contact the operator of the website about that website’s data practices. Paper Mug Lab may process hosted data as necessary to provide hosting, support, security and other agreed services, or to comply with applicable law. We remain responsible for our own processing and applicable legal obligations.'],
            ['title' => 'Service providers and disclosures', 'body' => 'Cashfree processes payments and returns transaction information to us. Google reCAPTCHA is used on login, registration, enquiry, and issue-report forms to prevent abuse and may receive technical and interaction data. Issue reports and their attached images are sent to info@papermuglab.com through the server’s PHP mail service; uploaded images are held temporarily for email processing and removed from temporary storage after the send attempt. Email and hosting providers may process information as needed to deliver their services. If you accept analytics cookies, Google Analytics receives public-page usage data. Microsoft Clarity may receive interaction and device information on selected public content pages to provide heatmaps and session recordings; advertising storage is denied. We may also disclose data where required by law or necessary to protect people, rights, or security. We do not sell personal data. Each provider may process data under its own terms and privacy notice.'],
            ['title' => 'Cybersecurity incidents and lawful disclosures', 'body' => 'We may disclose relevant account, contact, hosted-content, technical and security information to CERT-In, competent cybercrime or law enforcement authorities, courts or other legally authorized bodies in response to valid lawful requests or orders, or to meet applicable cyber incident reporting and other legal obligations. Where law requires or permits disclosure without consent, we may provide the necessary information without obtaining separate customer consent. Advance notice may not be given where prohibited by law or otherwise legally permitted. We assess the authority and legal basis of requests, limit disclosure to the necessary information and use secure handling. We do not disclose personal data solely because an unverified person or organization claims to be a cybersecurity team. This does not affect applicable privacy rights or our statutory duties.'],
            ['title' => 'Retention and security', 'body' => 'We retain account, order, payment, invoice, enquiry, and security information for as long as needed to provide services, handle support or disputes, protect the service, and meet legal, tax, and accounting requirements. Retention periods vary by record type; information is deleted or de-identified when it is no longer needed, unless law requires retention. We use reasonable safeguards, but no online service can guarantee absolute security.'],
            ['title' => 'Your privacy requests', 'body' => 'Subject to applicable law and its commencement, you may request information about your personal data, correction or completion of inaccurate data, erasure where retention is no longer required, and grievance redressal; you may also withdraw consent where consent is the basis for processing. You can submit a request to atul@papermuglab.com, attention Atul Bhalerao, Grievance Officer. We may verify your identity before acting and may retain records where legally required.'],
            ['title' => 'Cookies and third-party tools', 'body' => 'The site uses a session cookie for login and security. If you choose to like an Insight, a first-party reaction cookie remembers your choice and an article-specific hashed identifier is saved with the article slug and reaction time. This is used for the public count and to allow you to remove your reaction, not for analytics or advertising. Google reCAPTCHA is loaded on protected forms and may use its own technologies. Google Analytics and Microsoft Clarity are optional and load only after you accept; analytics is not loaded on account, checkout, payment, or admin pages. See the Cookie Policy for cookie names, choices, and configured lifetimes.'],
            ['title' => 'Children and changes', 'body' => 'The services are not designed to solicit personal data from children. If you believe a child’s personal data was submitted without required authorization, contact the Grievance Officer. We may update this notice when our data practices or legal requirements change; the current version and update date appear on this page.'],
        ]);
    }

    public function cookiePolicy(): void
    {
        $this->legalPolicy('cookie-policy', 'Cookie Policy', 'This policy explains the website’s cookies and similar technologies, including Google reCAPTCHA and optional Google Analytics and Microsoft Clarity.', [
            ['title' => 'Essential session cookie', 'body' => 'The first-party sms_session cookie maintains session, sign-in, and security state. It is HttpOnly, SameSite=Lax, and has a browser-session lifetime. It is necessary for account, checkout, and security functions and is not controlled by the optional analytics choice.'],
            ['title' => 'Insight reaction cookie', 'body' => 'When you choose to like an Insight, the first-party pml_insight_reaction cookie remembers that browser’s reaction for up to 180 days from its last like action. It is HttpOnly, SameSite=Lax and Secure on HTTPS. The database stores an article-specific hashed identifier, the article slug and reaction time, not your email, IP address or raw cookie value. You can remove a reaction with the Like button while the browser still recognises it. Clearing the cookie or ending its lifetime may prevent the site from recognising that previous reaction, but does not automatically remove the saved count. This requested website function is independent of optional Analytics consent.'],
            ['title' => 'Consent preference cookie', 'body' => 'When you select Accept all or Cancel, the site stores your choice in tab-scoped session storage for up to 24 hours. Closing the tab normally clears it; browser session restoration may restore it until the deadline. It is not used to identify you.'],
            ['title' => 'Google reCAPTCHA', 'body' => 'Login, registration, enquiry, and issue-report forms load Google reCAPTCHA v2 to help prevent automated abuse. It may process IP address, browser, and interaction data and may use cookies or similar technologies. It loads when the protected form is used, independently of the optional analytics choice. Google’s privacy notice and terms apply to its processing.'],
            ['title' => 'Optional Google Analytics', 'body' => 'Google Analytics loads only after you select Accept all. It may set first-party _ga and _ga_* cookies to distinguish visits and measure public-page use. The direct Google Analytics tag uses session cookies without rolling expiry. Consent expires after 24 hours and the site attempts to remove analytics cookies when consent expires or is withdrawn. Browser session restoration may retain session cookies. If configured, Google Tag Manager loads only after acceptance and must use equivalent analytics consent and cookie settings. Analytics is not loaded on account, checkout, payment, or admin pages, and the site sends page paths without query strings. We do not intentionally send form contents, account details, or payment information to Analytics. On the Spark trial page, direct Google Analytics only measures the consented offer view, first form interaction and successfully saved application using fixed event names without form field values, and never tracks a failed submission as a conversion. Google Tag Manager and Microsoft Clarity are disabled on this page. Google may process data under its own privacy terms.'],
            ['title' => 'Optional Microsoft Clarity', 'body' => 'Microsoft Clarity (project zwfpr5d7j5) loads only after you accept optional analytics on selected public content pages. It helps us understand page interaction through heatmaps and session recordings, and may set _clck and _clsk first-party cookies and Microsoft cookies as described in its cookie documentation. Advertising storage is denied. We exclude signed-in visitors, account and checkout pages, contact and enquiry pages, tools, and URLs containing query strings or fragments from the direct Clarity integration. We mask forms on eligible pages. Consent expires after 24 hours or when tab storage is cleared. When consent is rejected or expires, we attempt to remove accessible first-party Clarity cookies and stop loading the tag. Microsoft controls third-party cookies, and browsers may retain cookies between sessions. See Microsoft’s privacy statement at https://privacy.microsoft.com/privacystatement for further details.'],
            ['title' => 'Changing your choice', 'body' => 'Selecting Cancel keeps optional Analytics disabled; essential session and form-security functions remain. Use Cookie settings in the footer to change your choice. When you withdraw consent, the site records the new preference and attempts to remove accessible first-party analytics cookies, including Clarity cookies. A new choice is requested after 24 hours, in a new tab session, or if the notice version changes.'],
            ['title' => 'Questions', 'body' => 'For cookie or personal-data questions, email atul@papermuglab.com, attention Atul Bhalerao, Grievance Officer.'],
        ]);
    }

    private function legalPolicy(string $slug, string $title, string $intro, array $sections): void
    {
        $this->view('store/legal', [
            'title' => $title,
            'metaDescription' => [
                'terms-and-conditions' => 'Review Paper Mug Lab terms for hosting and subscriptions, ordering, payment, acceptable use, cancellation, availability, and support.',
                'refund-policy' => 'Understand subscription cancellations, refund eligibility, request steps, and processing under the Paper Mug Lab refund policy.',
                'privacy-policy' => 'Learn what personal information Paper Mug Lab collects, how it is used, and how to make a privacy request.',
                'cookie-policy' => 'Learn how Paper Mug Lab uses essential cookies and optional analytics cookies, how long they last, and how to manage consent.',
            ][$slug] ?? $intro,
            'nav' => $slug,
            'policy' => ['slug' => $slug, 'title' => $title, 'intro' => $intro, 'sections' => $sections],
            'legalDetails' => [
                'businessName' => setting('business_name', 'Paper Mug Lab'),
                'businessAddress' => setting('business_address', ''),
                'supportEmail' => setting('support_email', ''),
                'supportPhone' => setting('support_phone', ''),
                'supportHours' => setting('support_hours', ''),
                'grievanceOfficer' => 'Atul Bhalerao',
                'grievanceEmail' => 'atul@papermuglab.com',
                'updatedAt' => match ($slug) {
                    'terms-and-conditions', 'privacy-policy', 'cookie-policy' => '25 December 2026',
                    default => '14 November 2026',
                },
            ],
        ]);
    }
}

