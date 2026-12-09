<?php
declare(strict_types=1);
namespace App\Services;

use RuntimeException;

final class InsightsRepository
{
    private const FILE = BASE_PATH . '/content/insights.csv';
    private const HEADERS = ['slug', 'category', 'category_label', 'category_title', 'label', 'title', 'summary', 'featured', 'content'];

    private static ?array $cache = null;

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
        foreach (self::all() as $article) {
            if ($article['slug'] === $slug) {
                return $article;
            }
        }
        return null;
    }
}
