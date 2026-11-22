<?php
declare(strict_types=1);
namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function post(string $key, string $default = ''): string
    {
        $v = $_POST[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    protected function page(): int { return max(1, (int) ($_GET['page'] ?? 1)); }

    /** Remember submitted input (never passwords) so the form can be re-shown. */
    protected function remember(array $skip = ['password', 'password_confirmation', 'current_password', '_csrf']): void
    {
        $_SESSION['_old'] = array_diff_key($_POST, array_flip($skip));
    }

    protected function back(string $fallback): never
    {
        $to = $fallback;
        redirect($to);
    }

    protected function downloadCsv(string $filename, array $header, iterable $rows): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel reads UTF-8
        $safe = static fn($v) => is_string($v) && $v !== '' && strpbrk($v[0], "=+-@\t\r") !== false ? "'" . $v : $v; // CSV-injection guard
        fputcsv($out, $header);
        foreach ($rows as $r) { fputcsv($out, array_map($safe, $r)); }
        fclose($out);
        exit;
    }
}
