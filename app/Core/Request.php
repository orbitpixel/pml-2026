<?php
declare(strict_types=1);
namespace App\Core;

final class Request
{
    public static function method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }

    /** Request path relative to the app base path (handles sub-folder installs). */
    public static function path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = rtrim((string) parse_url((string) Config::get('app.url'), PHP_URL_PATH), '/');
        if ($base !== '' && str_starts_with($path, $base)) { $path = substr($path, strlen($base)) ?: '/'; }
        // Hosting with docroot = project folder: strip a leading /public
        if (str_starts_with($path, '/public/')) { $path = substr($path, 7); }
        return '/' . trim($path, '/');
    }

    public static function ip(): string { return substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45); }

    public static function input(string $key, string $default = ''): string
    {
        $v = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }
}
