<?php
declare(strict_types=1);
namespace App\Core;

use App\Middleware\{AdminMiddleware, AuthMiddleware, CsrfMiddleware};

final class Router
{
    private array $routes = [];

    public function get(string $p, array $h, array $mw = []): void  { $this->add('GET', $p, $h, $mw); }
    public function post(string $p, array $h, array $mw = [], bool $csrf = true): void { $this->add('POST', $p, $h, $mw, $csrf); }

    private function add(string $m, string $p, array $h, array $mw, bool $csrf = true): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $p) . '$#';
        $this->routes[] = compact('m', 'regex', 'h', 'mw', 'csrf');
    }

    public function dispatch(): void
    {
        $method = Request::method();
        $path = Request::path();
        $pathMatched = false;
        foreach ($this->routes as $r) {
            if (!preg_match($r['regex'], $path, $mt)) { continue; }
            $pathMatched = true;
            if ($r['m'] !== $method) { continue; }
            foreach ($r['mw'] as $mw) {
                match ($mw) {
                    'auth'  => AuthMiddleware::handle(),
                    'admin' => AdminMiddleware::handle(),
                    'guest' => Auth::check() ? redirect(Auth::homeFor(Auth::user())) : null,
                    default => null,
                };
            }
            if ($method === 'POST' && $r['csrf']) { CsrfMiddleware::handle(); }
            $params = array_filter($mt, 'is_string', ARRAY_FILTER_USE_KEY);
            [$class, $action] = $r['h'];
            (new $class())->$action(...array_values($params));
            return;
        }
        abort($pathMatched ? 405 : 404);
    }
}
