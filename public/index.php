<?php
declare(strict_types=1);

// PHP built-in server: let it serve real static files itself.
if (PHP_SAPI === 'cli-server') {
    $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($f) && !str_ends_with($f, '.php')) { return false; }
}

require dirname(__DIR__) . '/app/bootstrap.php';

$canonicalBase = parse_url((string) App\Core\Config::get('app.url'));
$requestHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$requestHost = preg_replace('/:\d+$/', '', $requestHost) ?? $requestHost;
$canonicalHost = strtolower((string) ($canonicalBase['host'] ?? ''));
$canonicalScheme = strtolower((string) ($canonicalBase['scheme'] ?? 'https'));
$isLocalHost = in_array($requestHost, ['localhost', '127.0.0.1', '::1'], true)
    || str_ends_with($requestHost, '.localhost');
$isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? '') === '443');
$requestedPath = App\Core\Request::path();
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$needsCanonicalRedirect = $requestHost !== $canonicalHost
    || (!$isLocalHost && $canonicalScheme === 'https' && !$isHttps)
    || ($requestedPath !== '/' && preg_match('#/+$#', $requestedPath))
    || preg_match('#/index\.php$#i', $requestedPath);

if ($needsCanonicalRedirect) {
    http_response_code(301);
    header('Location: ' . canonical_url($requestedPath));
    exit;
}

$r = new App\Core\Router();
require BASE_PATH . '/app/routes.php';
$r->dispatch();

