<?php
declare(strict_types=1);
namespace App\Services;

final class HostingLandingPages
{
    public const PAGES = [
        'wordpress-hosting' => ['Affordable WordPress Hosting', 'Affordable WordPress Hosting in India', 'Compare WordPress-ready hosting, one-click installation, backups and staging options for blogs and business sites.', 'Launch a blog, portfolio or company website without managing a separate server. Compare the actual plan resources and WordPress tools before installing your theme and plugins.', [['WordPress setup', 'One-click WordPress installation is listed on our hosting page. Check the selected plan before ordering.'], ['Updates and recovery', 'Compare backup frequency and retention; test restoration and use staging where included.'], ['Performance', 'Choose resources for your theme, plugins and expected traffic. Cache public pages and measure response times.']], [['Is this managed WordPress hosting?', 'These are shared hosting options with WordPress tools; confirm the scope of maintenance and support before purchase.'], ['Can I migrate an existing site?', 'Migration assistance is available on eligible plans. Confirm the scope and backup requirements.']], ['wordpress-automation-small-business', 'website-security-tips-small-businesses']],
        'starter-hosting' => ['Starter Hosting India', 'Starter Hosting for Your First Website', 'Looking for ₹500/year web hosting in India? Check current starter plan availability, features, billing period and taxes.', 'For a first portfolio, personal blog or small informational site, start with the resources you actually need. Check the annual price, renewal terms and domain costs before ordering.', [['Budget', 'Compare the full annual cost, including applicable taxes and domain registration.'], ['Essentials', 'Review disk space, bandwidth, email accounts and SSL availability in the current plan.'], ['Room to grow', 'Monitor resource usage and compare higher tiers when your site needs more capacity.']], [['Is ₹500 per year available?', 'The current offer is shown below only when an active Spark plan matches ₹500 for a full year. Otherwise compare current plans.'], ['Is a domain included?', 'Check the selected plan and checkout details; domain registration is not assumed to be included.']], ['shared-hosting-vs-cloud-hosting', 'website-security-tips-small-businesses']],
        'small-business-hosting' => ['Small Business Hosting India', 'Web Hosting for Small Businesses in India', 'Compare hosting for company websites, local businesses and service providers, with email, security and backup considerations.', 'A business website needs dependable enquiry forms, clear contact information and a recovery plan. Choose hosting based on your site and operational needs, not just the lowest advertised price.', [['Business email', 'Review mailbox limits and configure authenticated email for enquiries.'], ['Customer trust', 'Use HTTPS, keep software updated and restrict administrator access.'], ['Continuity', 'Check backup retention and test form delivery and restoration after changes.']], [['Can I host a company website?', 'Shared hosting can suit informational business sites; compare resources for your workload.'], ['Can you help maintain my site?', 'Discuss maintenance separately to confirm the scope of ongoing support.']], ['website-security-tips-small-businesses', 'website-cybersecurity-incident-response']],
        'php-hosting' => ['PHP and MySQL Hosting India', 'PHP and MySQL Hosting for Indian Developers', 'Compare PHP and MySQL hosting with developer tools, Composer, cron jobs and plan-specific deployment options.', 'Deploy a PHP website or database-backed application with a suitable runtime and database configuration. Confirm framework requirements, extensions and resource limits before selecting a plan.', [['Runtime compatibility', 'Check PHP versions, extensions and database compatibility against your application requirements.'], ['Developer workflow', 'The hosting comparison lists Composer and cron support; Git deployment varies by tier.'], ['Secure configuration', 'Keep secrets outside public directories, use prepared statements and test database backups.']], [['Can I deploy Laravel?', 'Confirm PHP extensions, document root, queue workers and scheduler requirements before ordering; compatibility is not guaranteed for every plan.'], ['Is SSH available?', 'SSH access is listed for supported plans. Verify access and permissions for your chosen tier.']], ['javascript-async-await-dos-and-donts', 'ai-assisted-software-development']],
        'startup-hosting' => ['Startup Hosting India', 'Startup Hosting for Your Next Launch', 'Choose hosting for startup landing pages, MVPs and early products. Compare shared hosting, cloud and application platform options.', 'Launch a marketing site on a suitable shared plan, then evaluate cloud or application platform hosting when your product needs custom runtimes, background workers or independent scaling.', [['Validate the idea', 'Start with a landing page and enquiry workflow; measure demand before buying extra capacity.'], ['Plan the MVP', 'List runtime, database, storage and deployment requirements before selecting infrastructure.'], ['Scale with evidence', 'Monitor latency, errors and costs. Move to cloud or PaaS when the workload requires it.']], [['Is shared hosting suitable for an MVP?', 'It may suit a simple PHP website; custom services and workers may need cloud or PaaS.'], ['Can I upgrade later?', 'Discuss migration and compatibility before changing environments; test cutover and rollback.']], ['cloud-cost-optimization-small-businesses', 'shared-hosting-vs-cloud-hosting']],
    ];

    public const JOURNEYS = [
        'wordpress-hosting' => [['Choose a plan', 'Check storage, PHP compatibility and plugin requirements.'], ['Install or migrate', 'Prepare a backup, configure your domain and install WordPress.'], ['Publish and optimise', 'Test updates, caching and mobile performance before launch.']],
        'starter-hosting' => [['Set an annual budget', 'Include domain renewal and applicable tax.'], ['Pick your starter plan', 'Select an active offer with enough space for your first site.'], ['Connect and publish', 'Point your domain, enable HTTPS and publish a small site.']],
        'small-business-hosting' => [['Map business needs', 'List pages, contact forms and business mailboxes.'], ['Select and configure', 'Compare storage, email limits and recovery options.'], ['Test customer journeys', 'Check enquiries, phone links and email delivery on mobile.']],
        'php-hosting' => [['Audit your application', 'List PHP version, extensions, database and scheduled tasks.'], ['Prepare deployment', 'Confirm the document root, database access and supported tools.'], ['Launch safely', 'Set production secrets, run migrations and verify backups.']],
        'startup-hosting' => [['Define the launch', 'Choose between a marketing site and an application workload.'], ['Deploy a lean first version', 'Use confirmed resources and a repeatable release process.'], ['Measure before scaling', 'Review actual traffic, errors and costs before upgrading.']],
    ];


    // Seasonal creative only: these dates never alter the active hosting plan or price.
    public const SEASONAL_CAMPAIGNS = [
        'spark_christmas_2026' => [
            'date' => '2026-12-25', 'label' => 'Christmas · Give an idea a home',
            'headline' => 'Give a dream its own website this Christmas.',
            'description' => 'A thoughtful digital gift for someone with a talent, a passion or a small business idea. Take the first step towards putting their story online.',
            'examples' => [
                ['portfolio', 'Gift a personal portfolio', 'Help a student, artist or freelancer showcase their work.'],
                ['cafe', 'Give a small business a head start', 'Share the story, menu or services of a local business.'],
                ['event', 'Celebrate your community', 'Create a home for church news, events or community stories.'],
                ['jewel', 'Celebrate a creator’s talent', 'Show handmade gifts, jewellery or creative projects.'],
            ],
        ],
        'spark_newyear_2027' => [
            'date' => '2027-01-01', 'label' => 'New Year · New beginnings',
            'headline' => 'Make 2027 the year your idea goes online.',
            'description' => 'The first step towards your next chapter: a small business site, a portfolio, or a new home for your passion.',
            'examples' => [
                ['cafe', 'Start your café journey', 'Share your menu, story and location.'],
                ['jewel', 'Launch your jewellery brand', 'Introduce your designs and invite enquiries.'],
                ['event', 'Start an event company', 'Show your services and past work.'],
                ['portfolio', 'Create your own portfolio', 'Give your projects, skills and story a home.'],
            ],
        ],
        'spark_republic_day_2027' => [
            'date' => '2027-01-26', 'label' => 'Republic Day · Build your presence',
            'headline' => 'Build your next chapter online.',
            'description' => 'Make room online for your work, your community and your small business.',
            'examples' => [
                ['cafe', 'Local businesses', 'Share your opening hours and where to find you.'],
                ['portfolio', 'Independent professionals', 'Show your work and expertise.'],
                ['event', 'Community groups', 'Share your activities and upcoming events.'],
                ['jewel', 'Small brands', 'Introduce your products and story.'],
            ],
        ],
        'spark_valentines_2027' => [
            'date' => '2027-02-14', 'label' => 'Valentine’s Day · A story worth sharing',
            'headline' => 'Make a little corner of the internet yours.',
            'description' => 'Celebrate your journey with a personal site, a shared creative project or a digital gift.',
            'examples' => [
                ['event', 'Share your engagement story', 'Create a simple celebration site.'],
                ['portfolio', 'Start creating together', 'Give your couple content its own home.'],
                ['jewel', 'A thoughtful digital gift', 'Make space for the moments you cherish.'],
                ['cafe', 'Your shared passion', 'Introduce a project you are building together.'],
            ],
        ],
        'spark_womens_day_2027' => [
            'date' => '2027-03-08', 'label' => 'Women’s Day · Make your idea seen',
            'headline' => 'Big ideas begin with small steps.',
            'description' => 'Turn your talent, craft or professional experience into a visible, independent online presence.',
            'examples' => [
                ['cafe', 'Meet the chef in town', 'Present your cooking, menu or services.'],
                ['jewel', 'Create your own brand', 'Tell the story behind your craft.'],
                ['portfolio', 'Be who you are', 'Build a portfolio for your skills and work.'],
                ['event', 'Grow your business', 'Introduce your services and invite enquiries.'],
            ],
        ],
        'spark_financial_year_2027' => [
            'date' => '2027-04-01', 'label' => 'New financial year · A fresh start',
            'headline' => 'Start the financial year with a professional presence.',
            'description' => 'Give customers a clear place to discover your business and get in touch.',
            'examples' => [
                ['portfolio', 'Freelancers', 'Show your services and selected projects.'],
                ['event', 'Professional practices', 'Publish public-facing services and contact details.'],
                ['cafe', 'Local businesses', 'Share your location and opening hours.'],
                ['jewel', 'New startups', 'Introduce your idea and invite enquiries.'],
            ],
        ],
    ];

    /** Select only configured campaigns, and never echo arbitrary query parameters. */
    public static function campaignTag(array $query): ?string
    {
        $id = $query['utm_campaign'] ?? null;
        return is_string($id) && isset(self::SEASONAL_CAMPAIGNS[$id])
            && ($query['utm_source'] ?? null) === 'instagram'
            && ($query['utm_medium'] ?? null) === 'organic_social' ? $id : null;
    }

    /** A non-personal, allowlisted tag; used to continue the enquiry journey. */
    public static function campaignQuery(mixed $id): string
    {
        return is_string($id) && isset(self::SEASONAL_CAMPAIGNS[$id])
            ? '?utm_source=instagram&utm_medium=organic_social&utm_campaign=' . rawurlencode($id) : '';
    }

    /**
     * Inclusive 20-day lead-in and 3-day follow-through, in India time.
     * A matching active tagged link wins during overlaps; otherwise prioritise
     * the nearest upcoming event, or the most recent event in its tail window.
     */
    public static function seasonalCampaign(?string $requested = null, ?\DateTimeImmutable $now = null): ?array
    {
        $zone = new \DateTimeZone('Asia/Kolkata');
        $today = ($now ?? new \DateTimeImmutable('now', $zone))->setTimezone($zone)->setTime(0, 0);
        $upcoming = null;
        $past = null;
        foreach (self::SEASONAL_CAMPAIGNS as $id => $campaign) {
            $date = new \DateTimeImmutable($campaign['date'], $zone);
            if ($today < $date->modify('-20 days') || $today > $date->modify('+3 days')) {
                continue;
            }
            $campaign['id'] = $id;
            if ($id === $requested) {
                return $campaign;
            }
            if ($date >= $today) {
                if ($upcoming === null || $campaign['date'] < $upcoming['date']) $upcoming = $campaign;
            } elseif ($past === null || $campaign['date'] > $past['date']) {
                $past = $campaign;
            }
        }
        return $upcoming ?? $past;
    }

    public static function starterOffer(array $plans): array
    {
        return array_values(array_filter($plans, static fn(array $p): bool =>
            strtolower(trim((string) $p['name'])) === 'spark'
            && (float) $p['price'] === 500.0
            && (((int) $p['duration_value'] === 1 && $p['duration_unit'] === 'year')
                || ((int) $p['duration_value'] === 12 && $p['duration_unit'] === 'month'))
        ));
    }
}
