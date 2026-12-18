<?php
declare(strict_types=1);
namespace App\Middleware;

use App\Core\Csrf;
use App\Core\Logger;

final class CsrfMiddleware
{
    public static function handle(): void
    {
        $token = $_POST['_csrf'] ?? null;
        if (!Csrf::verify(is_string($token) ? $token : null)) {
            Logger::warning('CSRF validation failed', [
                'host' => $_SERVER['HTTP_HOST'] ?? '',
                'proto' => $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '',
                'path' => $_SERVER['REQUEST_URI'] ?? '',
                'session_id_present' => isset($_COOKIE['sms_session']),
            ]);
            abort(419, 'Your session expired or the form token is invalid. Please go back, refresh the page and try again.');
        }
    }
}
