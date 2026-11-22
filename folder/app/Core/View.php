<?php
declare(strict_types=1);
namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $content = self::capture($view, $data);
        echo self::capture("layouts/{$layout}", $data + ['content' => $content]);
    }

    public static function capture(string $view, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require BASE_PATH . '/app/Views/' . $view . '.php';
        return (string) ob_get_clean();
    }

    public static function partial(string $name, array $data = []): void
    {
        echo self::capture("partials/{$name}", $data);
    }
}
