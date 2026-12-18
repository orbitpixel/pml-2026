<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\Config;
use App\Core\Database as DB;

final class InsightLikes
{
    private const COOKIE = 'pml_insight_reaction';
    private const SESSION = 'pml_insight_reaction';
    private const COOKIE_LIFETIME = 180 * 86400;

    /** No identifier is created on ordinary page views. */
    public static function browserToken(): ?string
    {
        foreach ([$_COOKIE[self::COOKIE] ?? null, $_SESSION[self::SESSION] ?? null] as $token) {
            if (is_string($token) && preg_match('/\A[a-f0-9]{64}\z/', $token)) {
                return $token;
            }
        }
        return null;
    }

    /** Article-scoped pseudonymous key; do not store the browser token or IP address. */
    private static function visitorHash(string $slug, string $token): string
    {
        return hash('sha256', $slug . ':' . $token);
    }

    private static function remember(string $token): void
    {
        $_SESSION[self::SESSION] = $token;
        $path = (string) (parse_url(url('/insights'), PHP_URL_PATH) ?: '/insights');
        setcookie(self::COOKIE, $token, [
            'expires' => time() + self::COOKIE_LIFETIME,
            'path' => $path,
            'secure' => session_get_cookie_params()['secure'] || parse_url((string) Config::get('app.url'), PHP_URL_SCHEME) === 'https',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /** One aggregate query for all cards, including the featured article. */
    public static function counts(): array
    {
        $counts = [];
        foreach (DB::all('SELECT article_slug, COUNT(*) AS total FROM insight_likes GROUP BY article_slug') as $row) {
            $counts[$row['article_slug']] = (int) $row['total'];
        }
        return $counts;
    }

    public static function state(string $slug, ?string $token): array
    {
        $hash = $token === null ? '' : self::visitorHash($slug, $token);
        $row = DB::one('SELECT COUNT(*) AS total, COALESCE(MAX(visitor_hash = ?), 0) AS liked FROM insight_likes WHERE article_slug = ?', [$hash, $slug]);
        return ['count' => (int) $row['total'], 'liked' => (bool) $row['liked']];
    }

    /** Set the desired state rather than toggling: retries never add a duplicate. */
    public static function set(string $slug, bool $liked): array
    {
        $token = self::browserToken();
        if ($liked) {
            $token ??= bin2hex(random_bytes(32));
            // Session locking keeps concurrent first reactions from generating different tokens.
            $_SESSION[self::SESSION] = $token;
            DB::run('INSERT INTO insight_likes (article_slug, visitor_hash) VALUES (?, ?) ON DUPLICATE KEY UPDATE visitor_hash = visitor_hash',
                [$slug, self::visitorHash($slug, $token)]);
            self::remember($token);
        } elseif ($token !== null) {
            DB::run('DELETE FROM insight_likes WHERE article_slug = ? AND visitor_hash = ?', [$slug, self::visitorHash($slug, $token)]);
        }
        return self::state($slug, $token);
    }
}
