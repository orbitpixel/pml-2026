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

    /**
     * Use after a cross-site gateway return. A plain 302 may be treated as
     * cross-site by browsers and the SameSite=Lax session cookie would be withheld, logging the user out.
     * This page loads, then navigates from OUR site, so the session cookie is sent.
     */
    protected function clientRedirect(string $path): never
    {
        $to = url($path);
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store');
        echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
           . '<meta http-equiv="refresh" content="0;url=' . e($to) . '"><title>Confirming payment</title>'
           . '<style>body{font-family:Arial,sans-serif;text-align:center;padding:15vh 1rem;color:#333}</style></head><body>'
           . '<p>Confirming your payment&hellip; please wait.</p><p><a href="' . e($to) . '">Click here if you are not redirected</a></p>'
           . '<script>location.replace(' . json_encode($to, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ');</script>'
           . '</body></html>';
        exit;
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
