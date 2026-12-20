<?php
declare(strict_types=1);
namespace App\Services;

use RuntimeException;

final class InsightsRepository
{
    private const FILE = BASE_PATH . '/content/insights.csv';
    private const HEADERS = ['slug', 'category', 'category_label', 'category_title', 'label', 'title', 'summary', 'featured', 'content'];

    private static ?array $cache = null;
    private static ?array $bySlug = null;

    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $file = fopen(self::FILE, 'rb');
        if ($file === false) {
            throw new RuntimeException('Unable to open the insights CSV file: ' . self::FILE);
        }

        try {
            $headers = fgetcsv($file, 0, ',', '"', '\\');
            if ($headers !== self::HEADERS) {
                throw new RuntimeException('The insights CSV has an invalid or unexpected header.');
            }

            $articles = [];
            $slugs = [];
            while (($row = fgetcsv($file, 0, ',', '"', '\\')) !== false) {
                if ($row === [null]) {
                    continue;
                }
                if (count($row) !== count(self::HEADERS)) {
                    throw new RuntimeException('The insights CSV contains a row with an invalid number of columns.');
                }
                foreach ($row as $value) {
                    if (!is_string($value)) {
                        throw new RuntimeException('The insights CSV contains a missing or invalid field value.');
                    }
                }

                $article = array_combine(self::HEADERS, $row);
                if ($article === false || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $article['slug'])) {
                    throw new RuntimeException('The insights CSV contains an invalid article slug.');
                }
                if (isset($slugs[$article['slug']])) {
                    throw new RuntimeException('The insights CSV contains a duplicate article slug: ' . $article['slug']);
                }
                foreach (['category', 'category_label', 'category_title', 'label', 'title', 'summary', 'content'] as $field) {
                    if (trim($article[$field]) === '') {
                        throw new RuntimeException('The insights CSV contains an empty ' . $field . ' value for ' . $article['slug'] . '.');
                    }
                }
                if (!in_array($article['featured'], ['0', '1'], true)) {
                    throw new RuntimeException('The insights CSV contains an invalid featured flag for ' . $article['slug'] . '.');
                }

                $article['featured'] = $article['featured'] === '1';
                $article['paragraphs'] = preg_split('/\R{2,}/', trim(str_replace(["\r\n", "\r"], "\n", $article['content']))) ?: [];
                if ($article['paragraphs'] === []) {
                    throw new RuntimeException('The insights CSV contains no article content for ' . $article['slug'] . '.');
                }
                $slugs[$article['slug']] = true;
                $articles[] = $article;
            }
        } finally {
            fclose($file);
        }

        if ($articles === []) {
            throw new RuntimeException('The insights CSV does not contain any articles.');
        }

        // Insights are appended to the CSV in publication order (oldest first).
        // Derive the featured flag from the latest row, not the legacy CSV flag.
        $latestIndex = count($articles) - 1;
        foreach ($articles as $index => &$article) {
            $article['featured'] = $index === $latestIndex;
        }
        unset($article);

        self::$cache = $articles;
        return self::$cache;
    }

    public static function featured(): array
    {
        $featured = array_values(array_filter(self::all(), static fn(array $article): bool => $article['featured']));
        if (count($featured) !== 1) {
            throw new RuntimeException('Exactly one insight must be featured.');
        }
        return $featured[0];
    }

    public static function grouped(): array
    {
        $groups = [];
        foreach (self::all() as $article) {
            if ($article['featured']) {
                continue;
            }
            $key = $article['category'];
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'number' => str_pad((string) (count($groups) + 1), 2, '0', STR_PAD_LEFT),
                    'label' => $article['category_label'],
                    'title' => $article['category_title'],
                    'articles' => [],
                ];
            }
            $groups[$key]['articles'][] = $article;
        }
        return array_values($groups);
    }

    public static function findBySlug(string $slug): ?array
    {
        self::$bySlug ??= array_column(self::all(), null, 'slug');
        return self::$bySlug[$slug] ?? null;
    }

    // Editorial clusters: canonical service paths and curated article relationships.
    private const CLUSTERS = [
        'rise-of-forward-deployed-engineer' => [['/ai-development', '/website-deployment', '/saas'], ['building-ai-applications-that-solve-problems', 'building-with-ai-engineering', 'ai-assisted-software-development']],
        'wordpress-plugin-update-checklist' => [['/web-hosting/wordpress-hosting', '/website-maintenance-support'], ['wordpress-backup-restore-guide', 'wordpress-automation-small-business']],
        'https-hsts-website-security' => [['/web-hosting', '/website-maintenance-support', '/website-deployment'], ['website-security-tips-small-businesses', 'dns-migration-checklist']],
        'dns-migration-checklist' => [['/web-hosting', '/website-deployment', '/website-maintenance-support'], ['shared-hosting-vs-cloud-hosting', 'wordpress-backup-restore-guide']],
        'microsoft-cloud-outages-december-2026' => [['/cloud', '/website-maintenance-support', '/website-deployment'], ['aws-azure-cloud-access-security', 'wordpress-backup-restore-guide']],
        'utm-tracking-small-business-guide' => [['/website-deployment', '/website-maintenance-support'], ['website-performance-why-slow', 'saas-onboarding-user-activation']],
        'improve-core-web-vitals' => [['/website-maintenance-support', '/web-hosting'], ['website-performance-why-slow', 'react-website-performance-optimization']],
        'wordpress-speed-optimization' => [['/web-hosting/wordpress-hosting', '/website-maintenance-support'], ['website-performance-why-slow', 'cdn-website-caching-guide']],
        'php-mysql-performance-optimization' => [['/web-hosting/php-hosting', '/website-deployment'], ['website-performance-why-slow', 'reduce-server-response-time-ttfb']],
        'react-website-performance-optimization' => [['/website-deployment', '/website-maintenance-support'], ['website-performance-why-slow', 'improve-core-web-vitals']],
        'reduce-server-response-time-ttfb' => [['/web-hosting', '/cloud'], ['website-performance-why-slow', 'php-mysql-performance-optimization']],
        'cdn-website-caching-guide' => [['/web-hosting', '/cloud'], ['website-performance-why-slow', 'wordpress-speed-optimization']],
        'building-with-ai-engineering' => [['/ai-development', '/website-deployment'], ['ai-assisted-software-development', 'building-ai-applications-that-solve-problems']],
        'building-ai-applications-that-solve-problems' => [['/ai-development', '/saas'], ['ai-agents-small-businesses', 'building-with-ai-engineering']],
        'react-for-a-website' => [['/saas', '/website-deployment'], ['javascript-async-await-dos-and-donts', 'website-performance-why-slow']],
        'website-performance-why-slow' => [['/website-maintenance-support', '/web-hosting'], ['improve-core-web-vitals', 'wordpress-speed-optimization', 'php-mysql-performance-optimization', 'react-website-performance-optimization', 'reduce-server-response-time-ttfb', 'cdn-website-caching-guide']],
        'shared-hosting-vs-cloud-hosting' => [['/web-hosting/starter-hosting', '/cloud'], ['cloud-cost-optimization-small-businesses', 'ai-powered-web-hosting']],
        'website-security-tips-small-businesses' => [['/website-maintenance-support', '/web-hosting/small-business-hosting'], ['website-cybersecurity-incident-response', 'wordpress-automation-small-business']],
        'javascript-async-await-dos-and-donts' => [['/saas', '/website-deployment'], ['ai-assisted-software-development']],
        'cloud-cost-optimization-small-businesses' => [['/cloud', '/web-hosting/startup-hosting'], ['shared-hosting-vs-cloud-hosting', 'ai-powered-web-hosting']],
        'ai-powered-web-hosting' => [['/web-hosting', '/cloud'], ['cloud-cost-optimization-small-businesses', 'website-security-tips-small-businesses']],
        'ai-agents-small-businesses' => [['/ai-development', '/saas'], ['ai-assisted-software-development']],
        'wordpress-automation-small-business' => [['/web-hosting/wordpress-hosting', '/website-maintenance-support'], ['website-security-tips-small-businesses', 'website-cybersecurity-incident-response']],
        'website-cybersecurity-incident-response' => [['/website-maintenance-support', '/web-hosting'], ['website-security-tips-small-businesses', 'wordpress-automation-small-business']],
        'ai-assisted-software-development' => [['/ai-development', '/website-deployment'], ['javascript-async-await-dos-and-donts', 'ai-agents-small-businesses']],
    ];
    private const SERVICES = [
        '/web-hosting' => 'Shared web hosting',
        '/cloud' => 'Cloud hosting and servers',
        '/website-maintenance-support' => 'Website maintenance and support',
        '/saas' => 'SaaS application development',
        '/website-deployment' => 'Website and application deployment',
        '/ai-development' => 'AI application development',
        '/paas' => 'Application platform hosting (PaaS)',
        '/web-hosting/wordpress-hosting' => 'WordPress hosting',
        '/web-hosting/starter-hosting' => 'Starter web hosting',
        '/web-hosting/small-business-hosting' => 'Small business hosting',
        '/web-hosting/php-hosting' => 'PHP and MySQL hosting',
        '/web-hosting/startup-hosting' => 'Startup hosting',
    ];
    private const CATEGORY_SERVICES = [
        'cloud' => ['/cloud', '/web-hosting'],
        'security' => ['/website-maintenance-support'],
        'development' => ['/saas', '/website-deployment'],
        'ai' => ['/ai-development'],
    ];

    public static function serviceLinks(array $article): array
    {
        $paths = self::CLUSTERS[$article['slug']][0] ?? self::CATEGORY_SERVICES[$article['category']] ?? [];
        $links = [];
        foreach ($paths as $path) {
            if (isset(self::SERVICES[$path])) {
                $links[$path] = self::SERVICES[$path];
            }
        }
        return $links;
    }

    public static function related(array $article): array
    {
        $related = [];
        foreach (self::CLUSTERS[$article['slug']][1] ?? [] as $slug) {
            if ($slug !== $article['slug'] && ($candidate = self::findBySlug($slug)) !== null) {
                $related[$slug] = $candidate;
            }
        }
        foreach (array_reverse(self::all()) as $candidate) {
            if (count($related) >= 2) {
                break;
            }
            if ($candidate['slug'] !== $article['slug'] && $candidate['category'] === $article['category']) {
                $related[$candidate['slug']] = $candidate;
            }
        }
        return array_values($related);
    }

    public static function forService(string $path): array
    {
        $matches = [];
        foreach (array_reverse(self::all()) as $article) {
            if (isset(self::serviceLinks($article)[$path])) {
                $matches[] = $article;
                if (count($matches) === 3) { break; }
            }
        }
        return array_slice($matches, 0, 3);
    }
}
