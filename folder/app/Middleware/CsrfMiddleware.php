<?php
declare(strict_types=1);
namespace App\Middleware;

use App\Core\Csrf;

final class CsrfMiddleware
{
    public static function handle(): void
    {
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            abort(419, 'Your session expired or the form token is invalid. Please go back, refresh the page and try again.');
        }
    }
}
