<?php
declare(strict_types=1);
namespace App\Core;

use App\Models\User;

final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = $_SESSION['uid'] ?? null;
            if ($id) {
                $u = User::find((int) $id);
                if ($u && $u['status'] === 'active') { self::$user = $u; }
                else { unset($_SESSION['uid']); } // deleted or blocked: drop the session login
            }
        }
        return self::$user;
    }

    public static function id(): ?int
    {
        $id = self::user()['id'] ?? null;
        return $id === null ? null : (int) $id;
    }
    public static function check(): bool { return self::user() !== null; }
    public static function isAdmin(): bool { return (self::user()['role'] ?? '') === 'admin'; }

    public static function login(array $user): void
    {
        session_regenerate_id(true);          // prevent session fixation
        $_SESSION['uid'] = (int) $user['id'];
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        self::$user = $user; self::$loaded = true;
    }

    public static function logout(): void
    {
        self::$user = null; self::$loaded = false;
        Session::destroy();
    }

    public static function homeFor(?array $user): string
    {
        return ($user['role'] ?? '') === 'admin' ? '/admin' : '/account';
    }
}
