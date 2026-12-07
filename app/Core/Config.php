<?php
declare(strict_types=1);
namespace App\Core;

final class Config
{
    private static array $cache = [];

    /** Config::get('app.url') reads config/app.php => ['url'] */
    public static function get(string $path, mixed $default = null): mixed
    {
        [$file, $key] = array_pad(explode('.', $path, 2), 2, null);
        self::$cache[$file] ??= require BASE_PATH . "/config/{$file}.php";
        $val = self::$cache[$file];
        foreach (explode('.', (string) $key) as $part) {
            if ($key === null) { break; }
            if (!is_array($val) || !array_key_exists($part, $val)) { return $default; }
            $val = $val[$part];
        }
        return $val;
    }
}
