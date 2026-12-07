<?php
declare(strict_types=1);
namespace App\Core;

/** Tiny .env loader (no Composer dependency needed). */
final class Env
{
    private static array $vars = [];

    public static function load(string $file): void
    {
        if (!is_file($file)) { return; }
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) { continue; }
            [$k, $v] = explode('=', $line, 2);
            $k = trim($k); $v = trim($v);
            if ($v !== '' && ($v[0] === '"' || $v[0] === "'")) {
                $q = $v[0]; $end = strrpos($v, $q);
                $v = $end > 0 ? substr($v, 1, $end - 1) : substr($v, 1);
            } else {
                $v = trim(preg_replace('/\s+#.*$/', '', $v) ?? $v); // strip inline comment
            }
            self::$vars[$k] = $v;
        }
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        if ($key !== 'APP_PROFILE' && ($profile = self::profile()) !== null) {
            $profileValue = self::raw($key . '_' . strtoupper($profile));
            if ($profileValue !== null) { return $profileValue; }
        }
        return self::raw($key) ?? $default;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $v = self::get($key);
        return $v === null ? $default : in_array(strtolower($v), ['1', 'true', 'yes', 'on'], true);
    }

    private static function profile(): ?string
    {
        $profile = self::raw('APP_PROFILE');
        if ($profile === null || $profile === '') { return null; }
        $profile = strtolower($profile);
        if (!in_array($profile, ['local', 'production'], true)) {
            throw new \InvalidArgumentException('APP_PROFILE must be either local or production.');
        }
        return $profile;
    }

    private static function raw(string $key): ?string
    {
        return self::$vars[$key] ?? ($_ENV[$key] ?? (($g = getenv($key)) !== false ? $g : null));
    }
}
