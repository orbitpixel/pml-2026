<?php
declare(strict_types=1);
namespace App\Middleware;

use App\Core\Auth;

final class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Auth::check()) {
            $_SESSION['intended'] = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' ? \App\Core\Request::path() . (isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '' ? '?' . $_SERVER['QUERY_STRING'] : '') : null;
            flash('warning', 'Please log in to continue.');
            redirect('/login');
        }
    }
}
