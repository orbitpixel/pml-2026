<?php
declare(strict_types=1);

// PHP built-in server: let it serve real static files itself.
if (PHP_SAPI === 'cli-server') {
    $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($f) && !str_ends_with($f, '.php')) { return false; }
}

require dirname(__DIR__) . '/app/bootstrap.php';

$r = new App\Core\Router();
require BASE_PATH . '/app/routes.php';
$r->dispatch();
