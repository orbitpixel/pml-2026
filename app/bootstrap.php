<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) { require $file; }
    }
});
if (is_file(BASE_PATH . '/vendor/autoload.php')) { require BASE_PATH . '/vendor/autoload.php'; }

App\Core\Env::load(BASE_PATH . '/.env');
require __DIR__ . '/helpers.php';

date_default_timezone_set((string) App\Core\Config::get('app.timezone', 'Asia/Kolkata'));

$debug = (bool) App\Core\Config::get('app.debug') && App\Core\Config::get('app.env') !== 'production';
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

set_error_handler(static function (int $no, string $str, string $file, int $line): bool {
    if (!(error_reporting() & $no)) { return false; }
    throw new ErrorException($str, 0, $no, $file, $line);
});

set_exception_handler(static function (Throwable $e) use ($debug): void {
    App\Core\Logger::error(get_class($e) . ': ' . $e->getMessage(), ['file' => $e->getFile(), 'line' => $e->getLine(), 'trace' => $e->getTraceAsString()]);
    if (PHP_SAPI === 'cli') { fwrite(STDERR, 'Error: ' . $e->getMessage() . PHP_EOL); exit(1); }
    if (!headers_sent()) { http_response_code(500); }
    if ($debug) { echo '<pre>' . e((string) $e) . '</pre>'; exit; }
    try { abort(500); } catch (Throwable) { echo 'Something went wrong. Please try again later.'; }
    exit;
});

if (PHP_SAPI !== 'cli') {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $host = preg_replace('/:\d+$/', '', $host) ?? $host;
    $isLocalHost = in_array($host, ['localhost', '127.0.0.1', '::1'], true)
        || str_ends_with($host, '.localhost');
    if (App\Core\Config::get('app.force_https') && !$https && !$isLocalHost) {
        header('Location: https://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
        exit;
    }
    App\Core\Session::start();
}
