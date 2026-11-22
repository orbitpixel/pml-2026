<?php
declare(strict_types=1);
namespace App\Core;

use InvalidArgumentException;

final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE || PHP_SAPI === 'cli') { return; }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
              || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $domain = trim((string) Config::get('app.session_cookie_domain', ''));
        $cookie = [
            'lifetime' => 0, 'path' => '/', 'secure' => $https,
            'httponly' => true, 'samesite' => 'Lax',
        ];
        if ($domain !== '') {
            $cookie['domain'] = self::validatedCookieDomain($domain);
        }
        session_name('sms_session');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_set_cookie_params($cookie);
        session_start();
    }

    private static function validatedCookieDomain(string $domain): string
    {
        $normalized = ltrim($domain, '.');
        $appHost = strtolower((string) parse_url((string) Config::get('app.url'), PHP_URL_HOST));
        if (filter_var($normalized, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false
            || ($appHost !== $normalized && !str_ends_with($appHost, '.' . $normalized))) {
            throw new InvalidArgumentException('SESSION_COOKIE_DOMAIN must be the application host or one of its parent domains.');
        }
        return '.' . strtolower($normalized);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'domain' => $p['domain'],
                'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
        }
        if (session_status() === PHP_SESSION_ACTIVE) { session_destroy(); }
    }
}
